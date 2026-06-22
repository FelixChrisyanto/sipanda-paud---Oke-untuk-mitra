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
    $id_kelas = $_POST['id_kelas'] ?? $_GET['id_kelas'] ?? '';
    $esc_siswa = mysqli_real_escape_string($koneksi, $id_siswa);
    $esc_bulan = mysqli_real_escape_string($koneksi, $bulan);
    $esc_catatan = mysqli_real_escape_string($koneksi, $catatan);
    $esc_tanggal = $tanggal ? "'".mysqli_real_escape_string($koneksi, $tanggal)."'" : "NULL";
    
    $m_val = ($minggu === '' || $minggu === null) ? "NULL" : "'".mysqli_real_escape_string($koneksi, $minggu)."'";
    $m_cond = ($minggu === '' || $minggu === null) ? "IS NULL" : "= $m_val";

    $foto_sql = "";
    $foto_val = "NULL";
    
    // Check if delete requested
    if (isset($_POST['hapus_foto']) && $_POST['hapus_foto'] == '1') {
        $q_old = mysqli_query($koneksi, "SELECT foto_dokumentasi FROM tb_perkembangan WHERE id_siswa = '$esc_siswa' AND bulan = '$esc_bulan' AND minggu $m_cond");
        $old_data = mysqli_fetch_assoc($q_old);
        if ($old_data && !empty($old_data['foto_dokumentasi']) && file_exists("../uploads/dokumentasi/" . $old_data['foto_dokumentasi'])) {
            unlink("../uploads/dokumentasi/" . $old_data['foto_dokumentasi']);
        }
        $foto_sql = ", foto_dokumentasi = NULL";
    }

    if (isset($_FILES['foto_dokumentasi']) && $_FILES['foto_dokumentasi']['error'] == 0) {
        $q_old = mysqli_query($koneksi, "SELECT foto_dokumentasi FROM tb_perkembangan WHERE id_siswa = '$esc_siswa' AND bulan = '$esc_bulan' AND minggu $m_cond");
        $old_data = mysqli_fetch_assoc($q_old);
        if ($old_data && !empty($old_data['foto_dokumentasi']) && file_exists("../uploads/dokumentasi/" . $old_data['foto_dokumentasi'])) {
            unlink("../uploads/dokumentasi/" . $old_data['foto_dokumentasi']);
        }
        
        $ext = pathinfo($_FILES['foto_dokumentasi']['name'], PATHINFO_EXTENSION);
        $file_name = time() . '_' . rand(100,999) . '.' . $ext;
        if(move_uploaded_file($_FILES['foto_dokumentasi']['tmp_name'], "../uploads/dokumentasi/" . $file_name)) {
            $foto_val = "'$file_name'";
            $foto_sql = ", foto_dokumentasi = '$file_name'";
        }
    } elseif (isset($_FILES['foto_dokumentasi']) && $_FILES['foto_dokumentasi']['error'] != 4) {
        // There is an upload error other than NO FILE (4)
        $err_msg = "Maaf, terjadi kesalahan saat mengupload. Kemungkinan ukuran file terlalu besar.";
        echo "<script>alert('$err_msg'); window.history.back();</script>";
        exit;
    }

    // Use INSERT ... ON DUPLICATE KEY UPDATE
    // The unique key is (id_siswa, bulan, minggu)
    $q = "INSERT INTO tb_perkembangan (id_siswa, bulan, minggu, tanggal, catatan_umum, foto_dokumentasi)
          VALUES ('$esc_siswa', '$esc_bulan', $m_val, $esc_tanggal, '$esc_catatan', $foto_val)
          ON DUPLICATE KEY UPDATE catatan_umum = VALUES(catatan_umum), tanggal = VALUES(tanggal) $foto_sql";

    if (mysqli_query($koneksi, $q)) {
        header("Location: perkembangan.php?id_siswa=$id_siswa&id_kelas=$id_kelas&bulan=$bulan_raw&minggu=$minggu&status=success");
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>
