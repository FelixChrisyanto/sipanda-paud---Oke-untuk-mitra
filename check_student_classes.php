<?php
include 'includes/koneksi.php';
$target_students = [23, 10, 9, 25];
foreach ($target_students as $sid) {
    $res = mysqli_query($koneksi, "SELECT id, nama_siswa, id_kelas FROM tb_siswa WHERE id = $sid");
    $r = mysqli_fetch_assoc($res);
    echo "ID: " . $r['id'] . " | Nama: " . $r['nama_siswa'] . " | Kelas ID: " . $r['id_kelas'] . "<br>";
}
?>
