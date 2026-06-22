<?php
include 'includes/koneksi.php';

$sql = "CREATE TABLE IF NOT EXISTS tb_pengajuan_profil (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    id_siswa INT(11) NOT NULL,
    nama_siswa VARCHAR(100),
    tanggal_lahir DATE,
    nama_ortu VARCHAR(100),
    foto VARCHAR(255),
    status_pengajuan ENUM('Pending', 'Disetujui', 'Ditolak') DEFAULT 'Pending',
    catatan_admin TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_siswa) REFERENCES tb_siswa(id) ON DELETE CASCADE
)";

if (mysqli_query($koneksi, $sql)) {
    echo "Tabel tb_pengajuan_profil berhasil dibuat atau sudah ada.";
} else {
    echo "Error: " . mysqli_error($koneksi);
}
?>
