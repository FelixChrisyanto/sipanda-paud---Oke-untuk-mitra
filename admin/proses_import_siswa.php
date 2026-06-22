<?php
include '../includes/cek_login.php';
include '../includes/koneksi.php';
include '../includes/validasi_tanggal.php';

if (isset($_POST['import'])) {
    $file = $_FILES['file_csv']['tmp_name'];
    
    // Check if file is selected
    if (empty($file)) {
        header("Location: data-siswa.php?msg=Pilih file CSV terlebih dahulu&type=danger");
        exit;
    }

    $handle = fopen($file, "r");
    
    // Check if file could be opened
    if ($handle === FALSE) {
        header("Location: data-siswa.php?msg=Gagal membuka file&type=danger");
        exit;
    }

    $firstLine = fgets($handle);
    $bom = pack('H*','EFBBBF');
    $firstLine = preg_replace("/^$bom/", '', $firstLine);
    
    $delimiters = [',', ';', "\t", '|'];
    $delimiter = ',';
    $maxCount = -1;
    foreach ($delimiters as $d) {
        $count = substr_count($firstLine, $d);
        if ($count > $maxCount) {
            $maxCount = $count;
            $delimiter = $d;
        }
    }
    // --- Find the real header row (Skip titles/metadata at the top) ---
    $headerRow = null;
    $header_line_idx = 0;
    $max_search = 10;
    
    // Scan ahead to find the row that looks like a header
    $scan_handle = fopen($file, "r");
    for ($i = 0; $i < $max_search; $i++) {
        $row = fgetcsv($scan_handle, 1000, $delimiter);
        if (!$row || count($row) < 3) continue;
        
        $cleanRow = array_map(function($v) { 
            return strtolower(trim(str_replace("\xEF\xBB\xBF", '', $v))); 
        }, $row);
        
        // Header must contain something like NIS and Nama
        $has_nis = false;
        foreach (['nis', 'no induk', 'no_induk', 'induk'] as $kw) {
            foreach ($cleanRow as $rv) if (strpos($rv, $kw) !== false) { $has_nis = true; break; }
        }
        
        $has_nama = false;
        foreach (['nama siswa', 'nama_siswa', 'nama lengkap', 'nama'] as $kw) {
            foreach ($cleanRow as $rv) if ($rv == $kw || strpos($rv, 'nama') !== false) { $has_nama = true; break; }
        }
        
        if ($has_nis && $has_nama) {
            $headerRow = $cleanRow;
            $header_line_idx = $i;
            break;
        }
    }
    fclose($scan_handle);

    // If no header found, fallback to first row
    if (!$headerRow) {
        rewind($handle);
        $headerRow = fgetcsv($handle, 1000, $delimiter);
        foreach ($headerRow as $key => $val) {
            $val = str_replace("\xEF\xBB\xBF", '', $val);
            $headerRow[$key] = strtolower(trim($val));
        }
    } else {
        // Skip to the data rows (past the header we found)
        rewind($handle);
        for ($i = 0; $i <= $header_line_idx; $i++) {
            fgetcsv($handle, 1000, $delimiter);
        }
    }

    // Mapping definition (Keywords to database fields)
    $fieldMap = [
        'nis'            => ['nis', 'no induk', 'no_induk', 'induk', 'id_siswa'],
        'nama_siswa'     => ['nama siswa', 'nama_siswa', 'nama lengkap', 'nama'], // Removed generic 'siswa' and 'murid'
        'nama_panggilan' => ['panggilan', 'alias', 'julukan', 'panggil'],
        'jenis_kelamin'  => ['jenis kelamin', 'kelamin', 'gender', 'l/p', 'jk'],
        'tempat_lahir'   => ['tempat lahir', 'tempat_lahir', 't_lahir', 'tempat'],
        'tanggal_lahir'  => ['tanggal lahir', 'tanggal_lahir', 'tgl_lahir', 'tgl', 'lahir', 'tanggal'],
        'nama_kelas'     => ['nama kelas', 'nama_kelas', 'id_kelas', 'kelas'],
        'nama_ayah'      => ['nama ayah', 'nama_ayah', 'ayah', 'bapak', 'papa'],
        'strata_ayah'    => ['strata ayah', 'pendidikan ayah', 'lulusan ayah', 'strata', 'pendidikan', 'lulusan'],
        'pekerjaan_ayah' => ['pekerjaan ayah', 'kerja ayah', 'pekerjaan', 'kerja'],
        'no_telp_ayah'   => ['telp ayah', 'hp ayah', 'wa ayah', 'no ayah', 'telp', 'hp', 'telepon'],
        'nama_ibu'       => ['nama ibu', 'nama_ibu', 'ibu', 'mama'],
        'strata_ibu'     => ['strata ibu', 'pendidikan ibu', 'lulusan ibu', 'strata', 'pendidikan', 'lulusan'],
        'pekerjaan_ibu'  => ['pekerjaan ibu', 'kerja ibu', 'pekerjaan', 'kerja'],
        'no_telp_ibu'    => ['telp ibu', 'hp ibu', 'wa ibu', 'no ibu', 'telp', 'hp', 'telepon'],
        'alamat'         => ['alamat', 'rumah', 'domisili', 'jalan'],
        'status'         => ['status', 'aktif'],
        'tahun_ajaran'   => ['tahun ajaran', 'tahun_ajaran', 'ta', 'periode']
    ];

    $indices = [];
    $usedIndices = []; 
    
    // Step 1: Exact Match Priority
    foreach ($fieldMap as $dbField => $keywords) {
        $indices[$dbField] = null;
        foreach ($headerRow as $idx => $headerVal) {
            if (in_array($headerVal, $keywords)) {
                $indices[$dbField] = $idx;
                $usedIndices[] = $idx;
                break;
            }
        }
    }

    // Step 2: Partial Match for remaining
    foreach ($fieldMap as $dbField => $keywords) {
        if ($indices[$dbField] !== null) continue;
        
        foreach ($keywords as $kw) {
            foreach ($headerRow as $idx => $headerVal) {
                // For partial match, we skip if already used, EXCEPT for specific combinable fields
                $is_combinable = in_array($dbField, ['tempat_lahir', 'tanggal_lahir', 'strata_ayah', 'pekerjaan_ayah', 'strata_ibu', 'pekerjaan_ibu']);
                if (in_array($idx, $usedIndices) && !$is_combinable) continue;
                
                if (strpos($headerVal, $kw) !== false) {
                    // Specific logic for "lahir" to avoid collision with "tempat_lahir"
                    if ($kw == 'lahir' && strpos($headerVal, 'tempat') !== false && $dbField == 'tanggal_lahir') {
                        $indices[$dbField] = $idx;
                        $usedIndices[] = $idx;
                        break 2;
                    }
                    
                    $indices[$dbField] = $idx;
                    $usedIndices[] = $idx;
                    break 2; 
                }
            }
        }
    }

    // Validation: Required fields check
    $missing = [];
    if ($indices['nis'] === null) $missing[] = "NIS/No Induk";
    if ($indices['nama_siswa'] === null) $missing[] = "Nama Siswa";
    if ($indices['tanggal_lahir'] === null) $missing[] = "Tanggal Lahir";

    if (!empty($missing)) {
        fclose($handle);
        $missing_str = implode(", ", $missing);
        header("Location: data-siswa.php?msg=Gagal: Kolom ($missing_str) tidak ditemukan. Periksa judul kolom Anda.&type=danger");
        exit;
    }


    function transformDate($dateStr) {
        $dateStr = trim($dateStr);
        if (empty($dateStr)) return null;
        
        $months = [
            'januari' => '01', 'februari' => '02', 'maret' => '03', 'april' => '04', 'mei' => '05', 'juni' => '06',
            'juli' => '07', 'agustus' => '08', 'september' => '09', 'oktober' => '10', 'november' => '11', 'desember' => '12',
            'jan' => '01', 'feb' => '02', 'mar' => '03', 'apr' => '04', 'jun' => '06', 'jul' => '07', 'agu' => '08', 'sep' => '09', 'okt' => '10', 'nov' => '11', 'des' => '12'
        ];
        
        $cleanDate = str_replace(['/', '.'], '-', strtolower($dateStr));
        
        if (preg_match('/^\d{4}-\d{1,2}-\d{1,2}$/', $cleanDate)) return $cleanDate;
        
        if (preg_match('/^(\d{1,2})-(\d{1,2})-(\d{4})$/', $cleanDate, $m)) {
            return $m[3] . '-' . str_pad($m[2], 2, '0', STR_PAD_LEFT) . '-' . str_pad($m[1], 2, '0', STR_PAD_LEFT);
        }

        foreach ($months as $name => $num) {
            if (strpos($cleanDate, $name) !== false) {
                $cleanDate = str_replace($name, $num, $cleanDate);
                if (preg_match('/(\d{1,2})[ \-](\d{1,2})[ \-](\d{4})/', $cleanDate, $m)) {
                    return $m[3] . '-' . str_pad($m[2], 2, '0', STR_PAD_LEFT) . '-' . str_pad($m[1], 2, '0', STR_PAD_LEFT);
                }
            }
        }
        
        return $cleanDate;
    }

    $success = 0;
    $updates = 0;
    $invalid = 0;

    // Pre-cache classes
    $classes = [];
    $q_kelas = mysqli_query($koneksi, "SELECT id_kelas, nama_kelas FROM tb_kelas");
    while($rk = mysqli_fetch_assoc($q_kelas)) {
        $classes[strtolower(trim($rk['nama_kelas']))] = $rk['id_kelas'];
    }

    // Pre-cache Tahun Ajaran
    function getOrCreateTA($koneksi, $ta_str) {
        $ta_str = trim($ta_str);
        if (empty($ta_str)) return null;
        
        $esc_ta = mysqli_real_escape_string($koneksi, $ta_str);
        $res = mysqli_query($koneksi, "SELECT id_tahun_ajaran FROM tb_tahun_ajaran WHERE tahun_ajaran = '$esc_ta'");
        if ($row = mysqli_fetch_assoc($res)) {
            return $row['id_tahun_ajaran'];
        } else {
            mysqli_query($koneksi, "INSERT INTO tb_tahun_ajaran (tahun_ajaran, status) VALUES ('$esc_ta', 'Aktif')");
            return mysqli_insert_id($koneksi);
        }
    }

    // 2. Process rows
    while (($data = fgetcsv($handle, 4096, $delimiter)) !== FALSE) {
        // Skip empty lines
        if (count($data) < 2) continue;
        
        $raw_nis = trim($data[$indices['nis']] ?? '');
        $raw_nama = trim($data[$indices['nama_siswa']] ?? '');
        
        // --- CRITICAL: Skip if this is the header row or invalid data ---
        // If NIS or Nama is empty, or if NIS is literally the word "nis" or "no induk"
        if (empty($raw_nis) || empty($raw_nama)) continue;
        if (strtolower($raw_nis) == 'nis' || strtolower($raw_nis) == 'no induk' || strpos(strtolower($raw_nis), 'induk') !== false) continue;

        $nis            = $raw_nis;
        $nama_siswa     = $raw_nama;
        
        // Handle potentially shared columns
        $idx_tempat = $indices['tempat_lahir'];
        $idx_tanggal = $indices['tanggal_lahir'];
        
        if ($idx_tempat === $idx_tanggal && $idx_tempat !== null) {
            // Combined "Tempat, Tanggal Lahir"
            $val = trim($data[$idx_tempat] ?? '');
            $parts = explode(',', $val);
            if (count($parts) >= 2) {
                $tempat_lahir = trim($parts[0]);
                $raw_tgl = trim($parts[1]);
            } else {
                // Try split by space if no comma
                $parts = explode(' ', $val);
                if (count($parts) >= 3) {
                    $tempat_lahir = $parts[0];
                    $raw_tgl = implode(' ', array_slice($parts, 1));
                } else {
                    $tempat_lahir = $val;
                    $raw_tgl = $val;
                }
            }
        } else {
            $tempat_lahir = ($idx_tempat !== null) ? trim($data[$idx_tempat] ?? '') : '';
            $raw_tgl = ($idx_tanggal !== null) ? trim($data[$idx_tanggal] ?? '') : '';
        }

        $tanggal_lahir  = transformDate($raw_tgl);
        
        // Handle Strata/Pekerjaan Ayah (if same column)
        $idx_sa = $indices['strata_ayah'];
        $idx_pa = $indices['pekerjaan_ayah'];
        if ($idx_sa === $idx_pa && $idx_sa !== null) {
            $val = trim($data[$idx_sa] ?? '');
            $parts = explode(' ', $val, 2);
            $strata_a = $parts[0] ?? '';
            $pek_a = $parts[1] ?? '';
        } else {
            $strata_a = ($idx_sa !== null) ? trim($data[$idx_sa] ?? '') : '';
            $pek_a = ($idx_pa !== null) ? trim($data[$idx_pa] ?? '') : '';
        }

        // Handle Strata/Pekerjaan Ibu (if same column)
        $idx_si = $indices['strata_ibu'];
        $idx_pi = $indices['pekerjaan_ibu'];
        if ($idx_si === $idx_pi && $idx_si !== null) {
            $val = trim($data[$idx_si] ?? '');
            $parts = explode(' ', $val, 2);
            $strata_i = $parts[0] ?? '';
            $pek_i = $parts[1] ?? '';
        } else {
            $strata_i = ($idx_si !== null) ? trim($data[$idx_si] ?? '') : '';
            $pek_i = ($idx_pi !== null) ? trim($data[$idx_pi] ?? '') : '';
        }

        $nama_panggilan = ($indices['nama_panggilan'] !== null) ? trim($data[$indices['nama_panggilan']] ?? '') : '';
        $jk             = ($indices['jenis_kelamin'] !== null) ? trim($data[$indices['jenis_kelamin']] ?? '') : '';
        $nama_kelas_in  = ($indices['nama_kelas'] !== null) ? trim($data[$indices['nama_kelas']] ?? '') : '';
        $ayah           = ($indices['nama_ayah'] !== null) ? trim($data[$indices['nama_ayah']] ?? '') : '';
        $telp_a         = ($indices['no_telp_ayah'] !== null) ? trim($data[$indices['no_telp_ayah']] ?? '') : '';
        $ibu            = ($indices['nama_ibu'] !== null) ? trim($data[$indices['nama_ibu']] ?? '') : '';
        $telp_i         = ($indices['no_telp_ibu'] !== null) ? trim($data[$indices['no_telp_ibu']] ?? '') : '';
        $alamat         = ($indices['alamat'] !== null) ? trim($data[$indices['alamat']] ?? '') : '';
        $status         = ($indices['status'] !== null) ? trim($data[$indices['status']] ?? 'Aktif') : 'Aktif';
        $tahun_ajaran   = ($indices['tahun_ajaran'] !== null) ? trim($data[$indices['tahun_ajaran']] ?? '') : '';

        $id_kelas = $classes[strtolower($nama_kelas_in)] ?? null;
        if (!$id_kelas && !empty($nama_kelas_in)) {
            foreach ($classes as $name => $id) {
                if (strpos($name, strtolower($nama_kelas_in)) !== false || strpos(strtolower($nama_kelas_in), $name) !== false) {
                    $id_kelas = $id;
                    break;
                }
            }
        }
        
        if (!$id_kelas) $id_kelas = !empty($classes) ? reset($classes) : null;

        $esc_nama = mysqli_real_escape_string($koneksi, $nama_siswa);
        $esc_panggilan = mysqli_real_escape_string($koneksi, $nama_panggilan);
        $esc_nis = mysqli_real_escape_string($koneksi, $nis);
        $esc_jk = mysqli_real_escape_string($koneksi, $jk);
        $esc_tempat = mysqli_real_escape_string($koneksi, $tempat_lahir);
        $esc_ayah = mysqli_real_escape_string($koneksi, $ayah);
        $esc_strata_a = mysqli_real_escape_string($koneksi, $strata_a);
        $esc_pek_a = mysqli_real_escape_string($koneksi, $pek_a);
        $esc_telp_a = mysqli_real_escape_string($koneksi, $telp_a);
        $esc_ibu = mysqli_real_escape_string($koneksi, $ibu);
        $esc_strata_i = mysqli_real_escape_string($koneksi, $strata_i);
        $esc_pek_i = mysqli_real_escape_string($koneksi, $pek_i);
        $esc_telp_i = mysqli_real_escape_string($koneksi, $telp_i);
        $esc_alamat = mysqli_real_escape_string($koneksi, $alamat);
        $esc_status = mysqli_real_escape_string($koneksi, $status);
        $esc_ta     = mysqli_real_escape_string($koneksi, $tahun_ajaran);
        $id_ta      = getOrCreateTA($koneksi, $tahun_ajaran);

        // Map gender values robustly
        $jk_lower = strtolower($esc_jk);
        if (str_starts_with($jk_lower, 'l') || str_contains($jk_lower, 'pria') || str_contains($jk_lower, 'male')) {
            $esc_jk = 'Laki-laki';
        } elseif (str_starts_with($jk_lower, 'p') || str_contains($jk_lower, 'wanita') || str_contains($jk_lower, 'female')) {
            $esc_jk = 'Perempuan';
        } else {
            $esc_jk = null; // Use NULL if not recognized to avoid DB error
        }

        // Smart Check: Update if NIS exists, Insert if new
        $cek_nis = mysqli_query($koneksi, "SELECT id FROM tb_siswa WHERE nis = '$esc_nis'");
        
        $id_kelas_val = ($id_kelas ? $id_kelas : "NULL");
        $id_ta_val = ($id_ta ? $id_ta : "NULL");
        $tgl_lahir_val = ($tanggal_lahir ? "'$tanggal_lahir'" : "NULL");
        $jk_val = ($esc_jk ? "'$esc_jk'" : "NULL");

        if ($existing = mysqli_fetch_assoc($cek_nis)) {
            $id_update = $existing['id'];
            // Update existing record
            $q = "UPDATE tb_siswa SET 
                    nama_siswa = '$esc_nama', 
                    nama_panggilan = '$esc_panggilan', 
                    jenis_kelamin = $jk_val, 
                    tempat_lahir = '$esc_tempat', 
                    tanggal_lahir = $tgl_lahir_val, 
                    id_kelas = $id_kelas_val, 
                    id_tahun_ajaran = $id_ta_val,
                    tahun_ajaran = '$esc_ta',
                    nama_ayah = '$esc_ayah', 
                    strata_ayah = '$esc_strata_a', 
                    pekerjaan_ayah = '$esc_pek_a', 
                    no_telp_ayah = '$esc_telp_a', 
                    nama_ibu = '$esc_ibu', 
                    strata_ibu = '$esc_strata_i', 
                    pekerjaan_ibu = '$esc_pek_i', 
                    no_telp_ibu = '$esc_telp_i', 
                    alamat = '$esc_alamat',
                    status = '$esc_status'
                  WHERE id = $id_update";
            
            if (mysqli_query($koneksi, $q)) $updates++;
            else $invalid++;
        } else {
            // Insert new record
            $q = "INSERT INTO tb_siswa (
                    nama_siswa, nama_panggilan, nis, jenis_kelamin, tempat_lahir, 
                    tanggal_lahir, id_kelas, id_tahun_ajaran, tahun_ajaran, nama_ayah, strata_ayah, pekerjaan_ayah, 
                    no_telp_ayah, nama_ibu, strata_ibu, pekerjaan_ibu, no_telp_ibu, alamat, status
                ) VALUES (
                    '$esc_nama', '$esc_panggilan', '$esc_nis', $jk_val, '$esc_tempat', 
                    $tgl_lahir_val, $id_kelas_val, $id_ta_val, '$esc_ta',
                    '$esc_ayah', '$esc_strata_a', '$esc_pek_a', '$esc_telp_a', 
                    '$esc_ibu', '$esc_strata_i', '$esc_pek_i', '$esc_telp_i', 
                    '$esc_alamat', '$esc_status'
                )";
            
            if (mysqli_query($koneksi, $q)) $success++;
            else $invalid++;
        }
    }

    fclose($handle);

    $res_msg = "Berhasil diproses: ";
    if ($success > 0) $res_msg .= "$success data baru ditambahkan. ";
    if ($updates > 0) $res_msg .= "$updates data diperbarui. ";
    
    $type = "success";
    if ($invalid > 0) {
        $res_msg .= "($invalid gagal/format salah)";
        $type = "warning";
    }
    if ($success == 0 && $updates == 0 && $invalid > 0) $type = "danger";

    header("Location: data-siswa.php?msg=" . urlencode($res_msg) . "&type=$type");
    exit;
}
?>
