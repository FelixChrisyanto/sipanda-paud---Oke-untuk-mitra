<?php
include 'includes/koneksi.php';
$target_students = [
    'Alveena Shezan Tavisha Septiaji',
    'Fahrisya Maryam Azzahra',
    'Faiha Aisha Nafisa',
    'Alanna Gumaisha Alyoona'
];
foreach ($target_students as $sn) {
    $res = mysqli_query($koneksi, "SELECT id, nama_siswa FROM tb_siswa WHERE nama_siswa LIKE '%$sn%'");
    if ($r = mysqli_fetch_assoc($res)) {
        echo $r['id'] . ":" . $r['nama_siswa'] . "<br>";
    } else {
        echo "Not found: $sn<br>";
    }
}
?>
