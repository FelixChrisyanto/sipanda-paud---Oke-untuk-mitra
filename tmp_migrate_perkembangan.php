<?php
include 'includes/koneksi.php';

$q = "CREATE TABLE IF NOT EXISTS `tb_perkembangan` (
  `id_perkembangan` INT AUTO_INCREMENT PRIMARY KEY,
  `id_siswa`     INT NOT NULL,
  `bulan`        VARCHAR(20) NOT NULL,
  `minggu`       INT DEFAULT NULL,
  `catatan_umum` TEXT,
  `created_at`   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at`   TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `uq_siswa_period` (`id_siswa`, `bulan`, `minggu`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

if (mysqli_query($koneksi, $q)) {
    echo "Table tb_perkembangan created successfully.<br>";
} else {
    echo "Error creating table: " . mysqli_error($koneksi) . "<br>";
}

// Add index for faster report generation
mysqli_query($koneksi, "CREATE INDEX idx_siswa_bulan ON tb_perkembangan(id_siswa, bulan);");
?>
