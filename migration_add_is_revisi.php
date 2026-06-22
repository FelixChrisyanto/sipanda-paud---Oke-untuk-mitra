<?php
include 'includes/koneksi.php';

echo "Memulai migrasi database...\n";

// 1. Tambah kolom is_revisi
$sql1 = "ALTER TABLE tb_pengumuman ADD COLUMN is_revisi TINYINT(1) DEFAULT 0 AFTER file_lampiran";
if (mysqli_query($koneksi, $sql1)) {
    echo "Kolom 'is_revisi' berhasil ditambahkan.\n";
} else {
    echo "Error (is_revisi): " . mysqli_error($koneksi) . "\n";
}

// 2. Tambah kolom revisi_at
$sql2 = "ALTER TABLE tb_pengumuman ADD COLUMN revisi_at TIMESTAMP NULL DEFAULT NULL AFTER is_revisi";
if (mysqli_query($koneksi, $sql2)) {
    echo "Kolom 'revisi_at' berhasil ditambahkan.\n";
} else {
    echo "Error (revisi_at): " . mysqli_error($koneksi) . "\n";
}

echo "Migrasi selesai.\n";
?>
