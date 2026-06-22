<?php
session_start();
include '../includes/koneksi.php';

// Pastikan kolom balasan_guru ada (menangani migrasi otomatis)
$check_col = mysqli_query($koneksi, "SHOW COLUMNS FROM tb_rppm LIKE 'balasan_guru'");
if(mysqli_num_rows($check_col) == 0) {
    mysqli_query($koneksi, "ALTER TABLE tb_rppm ADD COLUMN balasan_guru TEXT NULL AFTER catatan_kepsek");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id_rppm'])) {
    $id_rppm = (int)$_POST['id_rppm'];
    $balasan_guru = mysqli_real_escape_string($koneksi, $_POST['balasan_guru'] ?? '');
    $bulan = isset($_POST['bulan']) ? urlencode($_POST['bulan']) : '';
    $minggu = $_POST['minggu'] ?? '';

    // Ubah status kembali menjadi menunggu (untuk direview ulang)
    $query = "UPDATE tb_rppm SET status = 'menunggu', balasan_guru = '$balasan_guru' WHERE id_rppm = '$id_rppm'";
    
    if (mysqli_query($koneksi, $query)) {
        $_SESSION['success'] = "Pesan dan agenda berhasil dikirim kembali ke Kepala Sekolah untuk direview.";
    } else {
        $_SESSION['error'] = "Terjadi kesalahan saat memproses data.";
    }

    header("Location: agenda.php?bulan=$bulan&minggu=$minggu");
    exit;
} else {
    header("Location: agenda.php");
    exit;
}
