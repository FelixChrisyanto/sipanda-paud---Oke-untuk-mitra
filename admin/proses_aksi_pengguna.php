<?php
include '../includes/koneksi.php';

if (isset($_GET['aksi']) && isset($_GET['id'])) {
    $aksi = $_GET['aksi'];
    $id = mysqli_real_escape_string($koneksi, $_GET['id']);
    
    if ($aksi == 'delete') {
        $query = "DELETE FROM tb_pengguna WHERE id = '$id'";
    } else if ($aksi == 'approve') {
        $query = "UPDATE tb_pengguna SET status_akun = 'active' WHERE id = '$id'";
    } else if ($aksi == 'suspend') {
        $query = "UPDATE tb_pengguna SET status_akun = 'inactive' WHERE id = '$id'";
    } else if ($aksi == 'activate') {
        $query = "UPDATE tb_pengguna SET status_akun = 'active' WHERE id = '$id'";
    } else {
        echo "<script>alert('Aksi tidak dikenali!'); window.location.href='manajemen-pengguna.php';</script>";
        exit;
    }
    
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Aksi berhasil dilakukan!'); window.location.href='manajemen-pengguna.php';</script>";
    } else {
        echo "<script>alert('Gagal mengeksekusi aksi: " . mysqli_error($koneksi) . "'); window.location.href='manajemen-pengguna.php';</script>";
    }
} else {
    header("Location: manajemen-pengguna.php");
}
?>
