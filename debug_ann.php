<?php
include 'includes/koneksi.php';
$res = mysqli_query($koneksi, "DESCRIBE tb_pengumuman");
while($r = mysqli_fetch_assoc($res)) {
    echo $r['Field'] . " - " . $r['Type'] . "<br>";
}
?>
