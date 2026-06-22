<?php
include 'includes/koneksi.php';

$queries = [
    "ALTER TABLE tb_rppm ADD COLUMN status ENUM('draft', 'menunggu', 'disetujui', 'revisi') NOT NULL DEFAULT 'menunggu'",
    "ALTER TABLE tb_rppm ADD COLUMN catatan_kepsek TEXT NULL AFTER status"
];

foreach ($queries as $q) {
    if (mysqli_query($koneksi, $q)) {
        echo "Success: $q<br>";
    } else {
        echo "Error ($q): " . mysqli_error($koneksi) . "<br>";
    }
}
?>
