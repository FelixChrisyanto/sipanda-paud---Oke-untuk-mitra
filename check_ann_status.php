<?php
include 'includes/koneksi.php';
$res = mysqli_query($koneksi, "SELECT id_pengumuman, status FROM tb_pengumuman");
while($r = mysqli_fetch_assoc($res)) {
    echo "ID: " . $r['id_pengumuman'] . " | Status: " . $r['status'] . "<br>";
}
?>
