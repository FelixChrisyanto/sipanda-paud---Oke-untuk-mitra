<?php
include 'includes/koneksi.php';
$res = mysqli_query($koneksi, "ALTER TABLE tb_siswa ADD COLUMN foto VARCHAR(255) DEFAULT 'default.jpg' AFTER status");
if ($res) echo "Success"; else echo "Error: " . mysqli_error($koneksi);
?>
