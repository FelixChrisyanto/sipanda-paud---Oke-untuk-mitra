<?php
include 'includes/koneksi.php';
$res = mysqli_query($koneksi, "SELECT id_kelas, nama_kelas FROM tb_kelas");
while($r = mysqli_fetch_assoc($res)) {
    echo $r['id_kelas'] . ":" . $r['nama_kelas'] . "<br>";
}
?>
