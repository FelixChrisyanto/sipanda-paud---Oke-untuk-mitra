<?php
include 'includes/koneksi.php';
$res = mysqli_query($koneksi, "SELECT id_pengumuman, tgl_post, judul FROM tb_pengumuman ORDER BY tgl_post DESC");
while($r = mysqli_fetch_assoc($res)) {
    echo "ID: " . $r['id_pengumuman'] . " | Tgl: " . $r['tgl_post'] . " | Judul: " . $r['judul'] . "<br>";
}
?>
