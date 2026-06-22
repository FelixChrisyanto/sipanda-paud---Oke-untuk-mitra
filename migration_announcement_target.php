<?php
include 'includes/koneksi.php';

$queries = [
    "ALTER TABLE tb_pengumuman ADD COLUMN target_tipe ENUM('semua', 'kelas') DEFAULT 'semua' AFTER id_pengguna",
    "ALTER TABLE tb_pengumuman ADD COLUMN id_kelas INT(11) NULL AFTER target_tipe",
    "ALTER TABLE tb_pengumuman ADD CONSTRAINT fk_pengumuman_kelas FOREIGN KEY (id_kelas) REFERENCES tb_kelas(id_kelas) ON DELETE SET NULL"
];

foreach ($queries as $sql) {
    if (mysqli_query($koneksi, $sql)) {
        echo "Success: $sql\n";
    } else {
        echo "Error: " . mysqli_error($koneksi) . "\n";
    }
}
?>
