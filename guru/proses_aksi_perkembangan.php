<?php
include '../includes/cek_login.php';
include '../includes/koneksi.php';
include '../includes/validasi_tanggal.php';

if (isset($_POST['bulan_raw'])) {
    stopIfFutureDate($_POST['bulan_raw'], 'Bulan / Tahun');
}


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_siswa = $_POST['id_siswa'];
    $bulan    = $_POST['bulan'];
    $bulan_raw = $_POST['bulan_raw'];
    $minggu   = $_POST['minggu'];
    $tanggal  = $_POST['tanggal'] ?? null;
    $catatan  = $_POST['catatan'];

    $esc_siswa = mysqli_real_escape_string($koneksi, $id_siswa);
    $esc_bulan = mysqli_real_escape_string($koneksi, $bulan);
    $esc_catatan = mysqli_real_escape_string($koneksi, $catatan);
    
    $m_val = ($minggu === '' || $minggu === null) ? "NULL" : "'".mysqli_real_escape_string($koneksi, $minggu)."'";
    $m_cond = ($minggu === '' || $minggu === null) ? "IS NULL" : "= $m_val";

    $foto_sql = "";
    $foto_val = "NULL";
    
    $id_perkembangan = $_POST['id_perkembangan'] ?? '';
    
    // 1. Fetch current documentation (only for UPDATES)
    $current_files = '';
    if (!empty($id_perkembangan)) {
        $esc_id = mysqli_real_escape_string($koneksi, $id_perkembangan);
        $q_old = mysqli_query($koneksi, "SELECT foto_dokumentasi FROM tb_perkembangan WHERE id_perkembangan = '$esc_id'");
        $old_data = mysqli_fetch_assoc($q_old);
        $current_files = $old_data ? ($old_data['foto_dokumentasi'] ?? '') : '';
    }

    // 2. Handle Deletion Request
    if (isset($_POST['hapus_foto']) && $_POST['hapus_foto'] == '1') {
        if (!empty($current_files)) {
            $files_to_delete = explode(',', $current_files);
            foreach ($files_to_delete as $f) {
                $f = trim($f);
                if ($f && file_exists("../uploads/dokumentasi/" . $f)) {
                    unlink("../uploads/dokumentasi/" . $f);
                }
            }
        }
        $foto_sql = ", foto_dokumentasi = NULL";
        $current_files = ''; // reset for next steps
    }

    // 3. Handle New Multi-Upload
    if (isset($_FILES['foto_dokumentasi']) && !empty($_FILES['foto_dokumentasi']['name'][0])) {
        // If we upload new ones, we usually replace the old set (to avoid confusion)
        // Delete old physical files first if not already deleted by hapus_foto
        if (!empty($current_files)) {
            $files_to_delete = explode(',', $current_files);
            foreach ($files_to_delete as $f) {
                $f = trim($f);
                if ($f && file_exists("../uploads/dokumentasi/" . $f)) {
                    unlink("../uploads/dokumentasi/" . $f);
                }
            }
        }

        $uploaded_names = [];
        $files = $_FILES['foto_dokumentasi'];
        $count = count($files['name']);
        
        for ($i = 0; $i < $count; $i++) {
            if ($files['error'][$i] == 0) {
                $ext = pathinfo($files['name'][$i], PATHINFO_EXTENSION);
                $file_name = time() . '_' . rand(100,999) . '_' . $i . '.' . $ext;
                if (move_uploaded_file($files['tmp_name'][$i], "../uploads/dokumentasi/" . $file_name)) {
                    $uploaded_names[] = $file_name;
                }
            }
        }

        if (!empty($uploaded_names)) {
            $all_names_str = implode(',', $uploaded_names);
            $foto_val = "'$all_names_str'";
            $foto_sql = ", foto_dokumentasi = '$all_names_str'";
        }
    } else {
        // No new files uploaded. 
        // If they didn't ask to delete, keep the old ones.
        if (!empty($current_files) && (!isset($_POST['hapus_foto']) || $_POST['hapus_foto'] != '1')) {
            $foto_val = "'$current_files'";
            $foto_sql = ", foto_dokumentasi = '$current_files'";
        }
    }

    $id_perkembangan = $_POST['id_perkembangan'] ?? '';

    // Use UPDATE if id_perkembangan exists, otherwise INSERT
    if (!empty($id_perkembangan)) {
        $esc_id = mysqli_real_escape_string($koneksi, $id_perkembangan);
        $q = "UPDATE tb_perkembangan SET 
                catatan_umum = '$esc_catatan',
                tanggal = " . ($tanggal ? "'".mysqli_real_escape_string($koneksi, $tanggal)."'" : "NULL") . "
                $foto_sql
              WHERE id_perkembangan = '$esc_id'";
    } else {
        $q = "INSERT INTO tb_perkembangan (id_siswa, bulan, minggu, tanggal, catatan_umum, foto_dokumentasi)
              VALUES ('$esc_siswa', '$esc_bulan', $m_val, " . ($tanggal ? "'".mysqli_real_escape_string($koneksi, $tanggal)."'" : "NULL") . ", '$esc_catatan', $foto_val)";
    }

    if (mysqli_query($koneksi, $q)) {
        $id_kelas = $_POST['id_kelas'] ?? '';
        header("Location: perkembangan.php?id_siswa=$id_siswa&id_kelas=$id_kelas&bulan=$bulan_raw&minggu=$minggu&status=success");
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>
