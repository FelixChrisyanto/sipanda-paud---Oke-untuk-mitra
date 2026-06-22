<?php
include 'includes/koneksi.php';
$res = mysqli_query($koneksi, "SELECT email, password, nama_lengkap FROM tb_pengguna WHERE role='ortu' LIMIT 1");
$row = mysqli_fetch_assoc($res);
if ($row) echo "User: " . $row['email'] . " | Pass: " . $row['password'] . " | Name: " . $row['nama_lengkap'];
else echo "No Ortu found";
?>
