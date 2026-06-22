<?php
include 'includes/koneksi.php';
$res = mysqli_query($koneksi, "SELECT * FROM tb_kelas");
while($r = mysqli_fetch_assoc($res)) {
    echo "Kelas: " . $r['nama_kelas'] . " | id_guru: " . $r['id_guru'] . " | wali: " . $r['wali_kelas'] . "<br>";
}
echo "<hr>";
$res = mysqli_query($koneksi, "SELECT * FROM tb_guru");
while($r = mysqli_fetch_assoc($res)) {
    echo "ID profile: " . $r['id_guru_profile'] . " | ID user: " . $r['id_user'] . " | Nama: " . $r['nama_guru'] . "<br>";
}
?>
