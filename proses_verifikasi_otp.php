<?php
session_start();
include 'includes/koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $otp   = mysqli_real_escape_string($koneksi, $_POST['otp']);
    
    $now = date("Y-m-d H:i:s");
    
    // 1. Cek kecocokan OTP dan belum kadaluarsa
    $query = mysqli_query($koneksi, "SELECT id FROM tb_pengguna WHERE email = '$email' AND reset_token = '$otp' AND reset_expiry > '$now' LIMIT 1");
    
    if (mysqli_num_rows($query) > 0) {
        $user = mysqli_fetch_assoc($query);
        
        // 2. Simpan status verifikasi di Session
        $_SESSION['otp_verified_id'] = $user['id'];
        $_SESSION['otp_verified_email'] = $email;
        
        // 3. Alihkan ke halaman ganti password
        header("Location: reset-password.php");
        exit;
    } else {
        // Gagal
        header("Location: verifikasi-otp.php?email=" . urlencode($email) . "&status=wrong");
        exit;
    }
} else {
    header("Location: lupa-password.php");
}
?>
