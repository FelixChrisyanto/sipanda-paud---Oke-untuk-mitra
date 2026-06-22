<?php
include '../includes/koneksi.php';
include '../includes/validasi_tanggal.php';

// Validasi tanggal/bulan tidak boleh di masa depan
if (isset($_POST['tanggal'])) {
    if (is_array($_POST['tanggal'])) {
        foreach ($_POST['tanggal'] as $tgl) {
            stopIfFutureDate($tgl, 'Tanggal Agenda');
        }
    } else {
        stopIfFutureDate($_POST['tanggal'], 'Tanggal Agenda');
    }
}
if (isset($_POST['bulan'])) {
    stopIfFutureDate($_POST['bulan'], 'Bulan Agenda');
}
if (isset($_POST['bulan_raw'])) {
    stopIfFutureDate($_POST['bulan_raw'], 'Bulan Agenda');
}


// Helper: convert Y-m to Indonesian month name
function bulanToIndName($ym) {
    $names = ['01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April','05'=>'Mei','06'=>'Juni',
              '07'=>'Juli','08'=>'Agustus','09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'];
    if (preg_match('/^\d{4}-(\d{2})$/', $ym, $m)) {
        return $names[$m[1]] ?? $ym;
    }
    return $ym; // already a name
}

$aksi = $_GET['aksi'] ?? '';

if ($aksi == 'tambah') {
    $bulan_raw = mysqli_real_escape_string($koneksi, $_POST['bulan']);
    $bulan_ind = bulanToIndName($bulan_raw);        // "Februari"
    $minggu    = (int)$_POST['minggu'];
    $tema      = mysqli_real_escape_string($koneksi, $_POST['tema']);
    $tanggal   = mysqli_real_escape_string($koneksi, $_POST['tanggal']);
    $nama      = mysqli_real_escape_string($koneksi, $_POST['nama_kegiatan']);
    $bahan     = mysqli_real_escape_string($koneksi, $_POST['bahan_alat'] ?? '');
    $kalimat   = mysqli_real_escape_string($koneksi, $_POST['kalimat_pemantik'] ?? '');
    $kelas     = (int)($_POST['id_kelas'] ?? 0);
    $guru      = (int)($_POST['id_guru'] ?? 0);

    // 1. Find or create RPPM using Indonesian month name
    $cek_rppm = mysqli_query($koneksi, "SELECT id_rppm FROM tb_rppm WHERE bulan='$bulan_ind' AND minggu='$minggu' AND id_kelas='$kelas'");
    if (mysqli_num_rows($cek_rppm) > 0) {
        $r        = mysqli_fetch_assoc($cek_rppm);
        $id_rppm  = $r['id_rppm'];
        if ($tema) {
            mysqli_query($koneksi, "UPDATE tb_rppm SET tema='$tema', status='menunggu' WHERE id_rppm='$id_rppm'");
        }
    } else {
        mysqli_query($koneksi, "INSERT INTO tb_rppm (bulan, minggu, id_kelas, tema) VALUES ('$bulan_ind', $minggu, $kelas, '$tema')");
        $id_rppm = mysqli_insert_id($koneksi);
    }

    // 2. Insert Agenda
    $q = "INSERT INTO tb_agenda (id_rppm, tanggal, nama_kegiatan, bahan_alat, kalimat_pemantik, id_kelas, id_guru)
          VALUES ($id_rppm, '$tanggal', '$nama', '$bahan', '$kalimat', $kelas, $guru)";

    if (mysqli_query($koneksi, $q)) {
        header("Location: agenda.php?bulan=$bulan_raw&minggu=$minggu&status=sukses");
        exit;
    } else {
        die("Error simpan agenda: " . mysqli_error($koneksi));
    }
}

// ============================================================
// TAMBAH MINGGUAN — save full RPP + weekly schedule at once
// ============================================================
elseif ($aksi == 'tambah_mingguan') {
    $bulan_raw = $_POST['bulan_raw'] ?? $_POST['bulan'] ?? date('Y-m');
    $bulan_ind = $_POST['bulan_ind'] ?? '';
    $minggu    = (int)($_POST['minggu'] ?? 1);

    // Normalise bulan_ind if missing
    if (!$bulan_ind && preg_match('/^\d{4}-(\d{2})$/', $bulan_raw, $m)) {
        $nm = ['01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April','05'=>'Mei','06'=>'Juni',
               '07'=>'Juli','08'=>'Agustus','09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'];
        $bulan_ind = $nm[$m[1]] ?? $bulan_raw;
    }

    $esc = function($s) use ($koneksi) { return mysqli_real_escape_string($koneksi, $s); };

    $instansi      = $esc($_POST['instansi']           ?? '');
    $fase_kelompok = $esc($_POST['fase_kelompok']       ?? '');
    $sentra        = $esc($_POST['sentra']              ?? '');
    $estimasi      = $esc($_POST['estimasi_waktu']      ?? '');
    $topik         = $esc($_POST['topik']               ?? '');
    $sub_topik     = $esc($_POST['sub_topik']           ?? '');
    $profil        = $esc($_POST['profil_lulusan']      ?? '');
    $nilai_cinta   = $esc($_POST['nilai_cinta']         ?? '');
    $materi        = $esc($_POST['materi_insersi']      ?? '');
    $tujuan        = $esc($_POST['tujuan_pembelajaran'] ?? '');
    $iktp          = $esc($_POST['iktp']                ?? '');
    $tema          = $topik; // use topik as tema for legacy compat
    $esc_ind       = $esc($bulan_ind);

    // Ensure DB columns exist
    $check_cols = mysqli_query($koneksi, "SHOW COLUMNS FROM tb_agenda LIKE 'bahan_alat'");
    if(mysqli_num_rows($check_cols) == 0) {
        mysqli_query($koneksi, "ALTER TABLE tb_agenda ADD COLUMN bahan_alat TEXT NULL AFTER nama_kegiatan, ADD COLUMN kalimat_pemantik TEXT NULL AFTER bahan_alat");
    }

    // --- 2. Save each day's agenda data first to use for RPPM lookup ---
    $tanggals    = $_POST['tanggal']       ?? [];
    $kegiatans   = $_POST['nama_kegiatan'] ?? [];
    $bahans      = $_POST['bahan_alat']    ?? [];
    $kalimats    = $_POST['kalimat_pemantik'] ?? [];

    // --- 1. Upsert tb_rppm ---
    // In this new per-class system, we need a specific class. 
    // If the form provides a list of classes, we use the first one or a default if not specified.
    // For "tambah_mingguan", usually it's one class at a time or the user's primary class.
    
    // As we removed class fields from rows, we find primary class from the teacher:
    session_start();
    $id_user = $_SESSION['user_id'] ?? 0;
    $q_kelas = mysqli_query($koneksi, "SELECT id_kelas, id_guru FROM tb_kelas WHERE id_guru='$id_user' LIMIT 1");
    $dt_kelas = mysqli_fetch_assoc($q_kelas);
    $id_kelas_prime = $dt_kelas['id_kelas'] ?? 0;
    $id_guru_prime = $dt_kelas['id_guru'] ?? 0;

    $id_rppm = 0;
    $cek = mysqli_query($koneksi, "SELECT id_rppm FROM tb_rppm WHERE bulan='$esc_ind' AND minggu='$minggu' AND id_kelas='$id_kelas_prime'");
    if (mysqli_num_rows($cek) > 0) {
        $row_rppm = mysqli_fetch_assoc($cek);
        $id_rppm  = $row_rppm['id_rppm'];
        mysqli_query($koneksi, "UPDATE tb_rppm SET
            tema='$tema', topik='$topik', sub_topik='$sub_topik',
            instansi='$instansi', fase_kelompok='$fase_kelompok', sentra='$sentra',
            estimasi_waktu='$estimasi', profil_lulusan='$profil', nilai_cinta='$nilai_cinta',
            materi_insersi='$materi', tujuan_pembelajaran='$tujuan', iktp='$iktp',
            status='menunggu'
            WHERE id_rppm='$id_rppm'");
    } else {
        mysqli_query($koneksi, "INSERT INTO tb_rppm
            (bulan, minggu, id_kelas, tema, topik, sub_topik, instansi, fase_kelompok, sentra,
             estimasi_waktu, profil_lulusan, nilai_cinta, materi_insersi, tujuan_pembelajaran, iktp)
            VALUES ('$esc_ind', $minggu, $id_kelas_prime, '$tema', '$topik', '$sub_topik', '$instansi', '$fase_kelompok',
                    '$sentra', '$estimasi', '$profil', '$nilai_cinta', '$materi', '$tujuan', '$iktp')");
        $id_rppm = mysqli_insert_id($koneksi);
    }

    // --- 3. Process the save for each day ---
    $saved = 0;
    for ($i = 0; $i < count($tanggals); $i++) {
        $tgl   = $esc($tanggals[$i] ?? '');
        $nama  = $esc($kegiatans[$i] ?? '');
        $bahan = $esc($bahans[$i] ?? '');
        $kalimat = $esc($kalimats[$i] ?? '');
        $kelas = $id_kelas_prime;
        $guru  = $id_guru_prime;

        // Skip rows with no kegiatan name
        if (!trim($nama)) continue;

        // Check if an existing record exists for this date + rppm
        $cek_ag = mysqli_query($koneksi, "SELECT id_agenda FROM tb_agenda WHERE id_rppm='$id_rppm' AND tanggal='$tgl'");
        if (mysqli_num_rows($cek_ag) > 0) {
            $ag = mysqli_fetch_assoc($cek_ag);
            mysqli_query($koneksi, "UPDATE tb_agenda SET
                nama_kegiatan='$nama', bahan_alat='$bahan', kalimat_pemantik='$kalimat', id_kelas=$kelas, id_guru=$guru
                WHERE id_agenda='{$ag['id_agenda']}'");
        } else {
            mysqli_query($koneksi, "INSERT INTO tb_agenda (id_rppm, tanggal, nama_kegiatan, bahan_alat, kalimat_pemantik, id_kelas, id_guru)
                VALUES ($id_rppm, '$tgl', '$nama', '$bahan', '$kalimat', $kelas, $guru)");
        }
        $saved++;
    }

    header("Location: agenda.php?bulan=$bulan_raw&minggu=$minggu&status=sukses");
    exit;
}

elseif ($aksi == 'edit') {
    $id_agenda = (int)$_POST['id_agenda'];
    $id_rppm   = (int)$_POST['id_rppm'];
    $tema      = mysqli_real_escape_string($koneksi, $_POST['tema']);
    $tanggal   = mysqli_real_escape_string($koneksi, $_POST['tanggal']);
    $nama      = mysqli_real_escape_string($koneksi, $_POST['nama_kegiatan']);
    $bahan     = mysqli_real_escape_string($koneksi, $_POST['bahan_alat'] ?? '');
    $kalimat   = mysqli_real_escape_string($koneksi, $_POST['kalimat_pemantik'] ?? '');
    $bulan     = $_POST['bulan'];

    mysqli_query($koneksi, "UPDATE tb_rppm SET tema = '$tema', status = 'menunggu' WHERE id_rppm = '$id_rppm'");

    $query = "UPDATE tb_agenda SET
              tanggal = '$tanggal',
              nama_kegiatan = '$nama',
              bahan_alat = '$bahan',
              kalimat_pemantik = '$kalimat'
              WHERE id_agenda = $id_agenda";

    if (mysqli_query($koneksi, $query)) {
        header("Location: agenda.php?bulan=$bulan&status=edit_sukses");
        exit;
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}

elseif ($aksi == 'hapus') {
    $id    = (int)$_GET['id'];
    $bulan = $_GET['bulan'] ?? '';

    if (mysqli_query($koneksi, "DELETE FROM tb_agenda WHERE id_agenda = $id")) {
        header("Location: agenda.php?bulan=$bulan&status=hapus_sukses");
        exit;
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>
