<?php
include 'includes/koneksi.php';
$tables = ['tb_rppm', 'tb_agenda', 'tb_perkembangan', 'tb_penilaian', 'tb_pengumuman'];
foreach ($tables as $t) {
    $res = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM $t");
    $row = mysqli_fetch_assoc($res);
    echo "$t: " . $row['total'] . "<br>";
}
?>
