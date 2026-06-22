<?php
session_start();
include 'includes/koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    // Cari pengguna berdasarkan email
    $query = mysqli_query($koneksi, "SELECT * FROM tb_pengguna WHERE email = '$email'");
    $user = mysqli_fetch_assoc($query);

    if ($user) {
        // Cek apakah password cocok (User minta simpan plain text untuk kemudahan admin pada tahap ini)
        if ($password === $user['password']) {
            
            // Cek status akun
            if ($user['status_akun'] == 'active') {
                // Set Session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['id_siswa'] = $user['id_siswa']; // Link ke anak jika ada

                header("Location: " . $user['role'] . "/dashboard.php");
                exit;
            } else {
                // Akun belum aktif (pending/inactive)
                header("Location: index.php?error=pending");
                exit;
            }
        } else {
            // Password salah
            header("Location: index.php?error=wrong_password");
            exit;
        }
    } else {
        // Email tidak ditemukan
        header("Location: index.php?error=not_found");
        exit;
    }
} else {
    header("Location: index.php");
    exit;
}
?>
