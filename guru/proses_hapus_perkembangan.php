<?php
include '../includes/cek_login.php';
include '../includes/koneksi.php';

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['id']);
    
    // Fetch files to delete from storage
    $q_file = mysqli_query($koneksi, "SELECT foto_dokumentasi FROM tb_perkembangan WHERE id_perkembangan = '$id'");
    $data = mysqli_fetch_assoc($q_file);
    if ($data && !empty($data['foto_dokumentasi'])) {
        $files = explode(',', $data['foto_dokumentasi']);
        foreach ($files as $f) {
            $f = trim($f);
            if ($f && file_exists("../uploads/dokumentasi/" . $f)) {
                unlink("../uploads/dokumentasi/" . $f);
            }
        }
    }
    
    $q = "DELETE FROM tb_perkembangan WHERE id_perkembangan = '$id'";
    if (mysqli_query($koneksi, $q)) {
        $id_siswa = $_GET['id_siswa'] ?? '';
        $id_kelas = $_GET['id_kelas'] ?? '';
        $bulan = $_GET['bulan'] ?? '';
        $minggu = $_GET['minggu'] ?? '';
        header("Location: perkembangan.php?id_siswa=$id_siswa&id_kelas=$id_kelas&bulan=$bulan&minggu=$minggu&status=deleted");
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>
