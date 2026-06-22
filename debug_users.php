<?php
include 'includes/koneksi.php';
$res = mysqli_query($koneksi, "SELECT id, nama_lengkap, role FROM tb_pengguna LIMIT 10");
while($r = mysqli_fetch_assoc($res)) {
    echo $r['id'] . ":" . $r['nama_lengkap'] . " (" . $r['role'] . ")<br>";
}
?>
