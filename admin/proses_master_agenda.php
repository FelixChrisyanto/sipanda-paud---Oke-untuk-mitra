<?php
include '../includes/cek_login.php';
include '../includes/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $type = $_POST['type']; // 'profil' or 'nilai'
    $action = $_POST['action'];
    $konten = mysqli_real_escape_string($koneksi, $_POST['konten']);
    
    $table = ($type == 'profil') ? 'tb_master_profil' : 'tb_master_nilai_cinta';
    
    if ($action == 'add') {
        mysqli_query($koneksi, "INSERT INTO $table (konten) VALUES ('$konten')");
    }
} 

if ($_GET['action'] == 'delete') {
    $type = $_GET['type'];
    $id = (int)$_GET['id'];
    $table = ($type == 'profil') ? 'tb_master_profil' : 'tb_master_nilai_cinta';
    mysqli_query($koneksi, "DELETE FROM $table WHERE id = $id");
}

header("Location: master-agenda.php?msg=success");
exit;
