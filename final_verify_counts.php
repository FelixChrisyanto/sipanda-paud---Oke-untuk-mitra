<?php
include 'includes/koneksi.php';
echo "Pengumuman: " . mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as t FROM tb_pengumuman"))['t'] . "<br>";
echo "Penilaian: " . mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as t FROM tb_penilaian"))['t'] . "<br>";
echo "RPPM: " . mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as t FROM tb_rppm WHERE bulan='April'"))['t'] . "<br>";
echo "Agenda: " . mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as t FROM tb_agenda"))['t'] . "<br>";
?>
