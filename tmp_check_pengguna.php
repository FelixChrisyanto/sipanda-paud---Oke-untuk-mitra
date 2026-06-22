<?php
include 'includes/koneksi.php';
$res = mysqli_query($koneksi, "DESCRIBE tb_pengguna");
$cols = [];
while($row = mysqli_fetch_assoc($res)) $cols[] = $row['Field'];
echo implode(", ", $cols);
?>
