<?php
include 'includes/koneksi.php';
$res = mysqli_query($koneksi, "SELECT id, nama_siswa FROM tb_siswa LIMIT 1");
$row = mysqli_fetch_assoc($res);
if ($row) echo "ID: " . $row['id'] . " | Name: " . $row['nama_siswa'];
else echo "No Siswa found";
?>
