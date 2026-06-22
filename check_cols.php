<?php
include 'includes/koneksi.php';
$res = mysqli_query($koneksi, "DESCRIBE tb_pengumuman");
while($row = mysqli_fetch_assoc($res)) {
    echo $row['Field'] . " - " . $row['Type'] . "\n";
}
?>
