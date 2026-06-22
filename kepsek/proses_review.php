<?php
include '../includes/cek_login.php';
include '../includes/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_rppm = mysqli_real_escape_string($koneksi, $_POST['id_rppm']);
    $status  = mysqli_real_escape_string($koneksi, $_POST['status']);
    $catatan = mysqli_real_escape_string($koneksi, $_POST['catatan']);

    // Map status from button values to database ENUM
    // status can be 'disetujui' or 'revisi'
    $q = "UPDATE tb_rppm SET 
          status = '$status', 
          catatan_kepsek = '$catatan' 
          WHERE id_rppm = '$id_rppm'";

    if (mysqli_query($koneksi, $q)) {
        header("Location: laporan.php?tab=agenda&status=update_sukses");
        exit;
    } else {
        die("Error updating review: " . mysqli_error($koneksi));
    }
} else {
    header("Location: laporan.php?tab=agenda");
    exit;
}
?>
