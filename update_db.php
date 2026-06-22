<?php
include 'includes/koneksi.php';
$q1 = mysqli_query($koneksi, "ALTER TABLE tb_pengumuman MODIFY COLUMN target_tipe ENUM('semua', 'kelas', 'siswa') DEFAULT 'semua'");
$q2 = mysqli_query($koneksi, "ALTER TABLE tb_pengumuman ADD COLUMN id_siswa INT NULL AFTER id_kelas");
if($q1 && $q2) echo "Success";
else echo "Error: " . mysqli_error($koneksi);
?>
