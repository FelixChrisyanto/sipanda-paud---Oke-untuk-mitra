<?php
include 'includes/koneksi.php';
$q1 = "ALTER TABLE tb_agenda ADD COLUMN bahan_alat TEXT AFTER deskripsi";
$q2 = "ALTER TABLE tb_agenda ADD COLUMN kalimat_pemantik TEXT AFTER bahan_alat";

if (mysqli_query($koneksi, $q1)) {
    echo "Column bahan_alat added.<br>";
} else {
    echo "Error bahan_alat: " . mysqli_error($koneksi) . "<br>";
}

if (mysqli_query($koneksi, $q2)) {
    echo "Column kalimat_pemantik added.<br>";
} else {
    echo "Error kalimat_pemantik: " . mysqli_error($koneksi) . "<br>";
}
?>
