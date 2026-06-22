<?php
include 'includes/koneksi.php';
echo "<h3>Pengumuman</h3>";
$res = mysqli_query($koneksi, "SELECT * FROM tb_pengumuman ORDER BY id_pengumuman DESC LIMIT 5");
while($r = mysqli_fetch_assoc($res)) {
    echo "ID: " . $r['id_pengumuman'] . " | Judul: " . $r['judul'] . " | Kategori: " . $r['kategori'] . " | Tgl: " . $r['tgl_post'] . "<br>";
}
echo "<h3>RPPM April Week 2 & 3</h3>";
$res = mysqli_query($koneksi, "SELECT * FROM tb_rppm WHERE bulan='April' AND minggu IN (2,3) ORDER BY id_rppm DESC LIMIT 10");
while($r = mysqli_fetch_assoc($res)) {
    echo "ID: " . $r['id_rppm'] . " | Kelas ID: " . $r['id_kelas'] . " | Minggu: " . $r['minggu'] . " | Tema: " . $r['tema'] . " | Status: " . $r['status'] . "<br>";
}
?>
