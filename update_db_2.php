<?php
include 'includes/koneksi.php';
$q = mysqli_query($koneksi, "ALTER TABLE tb_pengumuman MODIFY COLUMN target_tipe ENUM('semua', 'guru', 'kelas', 'siswa') DEFAULT 'semua'");
if($q) echo "Success";
else echo "Error: " . mysqli_error($koneksi);
?>
