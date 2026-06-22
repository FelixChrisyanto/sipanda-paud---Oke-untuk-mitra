<?php
session_start();
include 'includes/koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['otp_verified_id'] ?? '';
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // 1. Validasi Input
    if (empty($user_id)) {
        die("Akses ditolak. Silakan ulangi proses dari awal.");
    }
    if ($new_password !== $confirm_password) {
        die("Password tidak cocok.");
    }
    if (strlen($new_password) < 6) {
        die("Password terlalu pendek.");
    }

    // 2. Simpan Password (Mengikuti standar sistem ini yang menggunakan plain text untuk kemudahan admin)
    $safe_password = mysqli_real_escape_string($koneksi, $new_password);
    
    // 3. Update Database & Bersihkan Token Serta Session
    $sql_update = "UPDATE tb_pengguna SET 
                   password = '$safe_password', 
                   reset_token = NULL, 
                   reset_expiry = NULL 
                   WHERE id = '$user_id'";
        
        if (mysqli_query($koneksi, $sql_update)) {
            // Berhasil
            unset($_SESSION['otp_verified_id']);
            unset($_SESSION['otp_verified_email']);
            
            echo "<script>
                    alert('Password berhasil diperbarui! Silakan login menggunakan password baru Anda.');
                    window.location.href = 'index.php';
                  </script>";
        } else {
            echo "Error updating record: " . mysqli_error($koneksi);
        }
} else {
    header("Location: index.php");
}
?>
