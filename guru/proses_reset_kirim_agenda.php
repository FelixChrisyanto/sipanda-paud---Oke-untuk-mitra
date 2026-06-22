<?php
include '../includes/cek_login.php';
include '../includes/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_rppm = $_POST['id_rppm'] ?? 0;
    $bulan   = $_POST['bulan'] ?? '';
    $minggu  = $_POST['minggu'] ?? '';

    if ($id_rppm) {
        $id_rppm_esc = mysqli_real_escape_string($koneksi, $id_rppm);
        mysqli_query($koneksi, "DELETE FROM tb_rppm_kirim WHERE id_rppm = '$id_rppm_esc'");
        
        header("Location: agenda.php?bulan=$bulan&minggu=$minggu&status=success&action=reset");
        exit();
    }
}

header("Location: agenda.php");
exit();
?>
