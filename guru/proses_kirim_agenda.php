<?php
include '../includes/cek_login.php';
include '../includes/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_rppm     = $_POST['id_rppm'] ?? 0;
    $student_ids = $_POST['student_ids'] ?? [];
    $bulan       = $_POST['bulan'] ?? '';
    $minggu      = $_POST['minggu'] ?? '';

    if (!$id_rppm) {
        header("Location: agenda.php?status=error&msg=InvalidRPPM");
        exit();
    }

    // 1. Clear existing send records for this RPPM (to handle updates/unchecks)
    // Note: If you prefer to keep 'INSERT IGNORE' behavior only, you can skip this step.
    // However, the user said "cek tiap anak", so if they uncheck someone, it should reflect.
    mysqli_query($koneksi, "DELETE FROM tb_rppm_kirim WHERE id_rppm = '$id_rppm'");

    // 2. Insert selected students
    if (!empty($student_ids)) {
        foreach ($student_ids as $id_siswa) {
            $id_rppm_esc  = mysqli_real_escape_string($koneksi, $id_rppm);
            $id_siswa_esc = mysqli_real_escape_string($koneksi, $id_siswa);
            mysqli_query($koneksi, "INSERT INTO tb_rppm_kirim (id_rppm, id_siswa) VALUES ('$id_rppm_esc', '$id_siswa_esc')");
        }
    }

    header("Location: agenda.php?bulan=$bulan&minggu=$minggu&status=success&action=kirim");
    exit();
} else {
    header("Location: agenda.php");
    exit();
}
?>
