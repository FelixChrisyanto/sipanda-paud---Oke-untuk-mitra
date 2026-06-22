<?php
include 'includes/koneksi.php';
$res = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tb_pengumuman");
$row = mysqli_fetch_assoc($res);
echo "Total Pengumuman: " . $row['total'] . "<br>";

$res = mysqli_query($koneksi, "SELECT * FROM tb_pengumuman");
if ($res) {
    while($r = mysqli_fetch_assoc($res)) {
        echo "ID: " . $r['id_pengumuman'] . " | Judul: " . $r['judul'] . "<br>";
    }
} else {
    echo "Error: " . mysqli_error($koneksi);
}
?>
