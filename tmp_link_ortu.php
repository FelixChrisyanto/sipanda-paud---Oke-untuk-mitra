<?php
include 'includes/koneksi.php';
$res = mysqli_query($koneksi, "UPDATE tb_pengguna SET id_siswa = 6 WHERE email = 'gantengskuyy123@gmail.com'");
if ($res) echo "Linked successfully"; else echo "Error: " . mysqli_error($koneksi);
?>
