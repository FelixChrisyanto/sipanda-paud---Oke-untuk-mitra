<?php
include 'includes/koneksi.php';
$target_students = [23, 10, 9, 25];
foreach ($target_students as $sid) {
    $res = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tb_penilaian WHERE id_siswa = $sid");
    $row = mysqli_fetch_assoc($res);
    echo "Student ID $sid | Assessment Count: " . $row['total'] . "<br>";
}
?>
