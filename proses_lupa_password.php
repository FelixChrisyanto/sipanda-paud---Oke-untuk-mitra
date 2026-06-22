<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require 'phpmailer/Exception.php';
require 'phpmailer/PHPMailer.php';
require 'phpmailer/SMTP.php';
include 'includes/koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);

    // 1. Cek apakah email terdaftar
    $query = mysqli_query($koneksi, "SELECT * FROM tb_pengguna WHERE email = '$email' LIMIT 1");
    
    if (mysqli_num_rows($query) > 0) {
        $user = mysqli_fetch_assoc($query);
        
        // 2. Generate 6-Digit OTP
        $otp = rand(100000, 999999);
        $expiry = date("Y-m-d H:i:s", strtotime("+10 minutes")); // OTP valid for 10 mins
        
        // 3. Simpan ke Database (Gunakan kolom reset_token untuk menyimpan OTP)
        mysqli_query($koneksi, "UPDATE tb_pengguna SET reset_token = '$otp', reset_expiry = '$expiry' WHERE email = '$email'");
        
        // 4. Kirim Email melalui PHPMailer
        $mail = new PHPMailer(true);

        try {
            // Konfigurasi Server SMTP Gmail
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'gantengskuyy123@gmail.com';
            $mail->Password   = 'phzvwzrykxbjklum';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            // Penerima
            $mail->setFrom('gantengskuyy123@gmail.com', 'SIPANDA Restu 2');
            $mail->addAddress($email, $user['nama_lengkap']);

            // Konten Email Berbasis OTP
            $mail->isHTML(true);
            $mail->Subject = 'Kode OTP Akun SIPANDA Anda';
            $mail->Body    = "
                <div style='font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: auto; padding: 30px; border: 1px solid #eee; border-radius: 10px; text-align: center;'>
                    <h2 style='color: #0b421a;'>Halo, " . htmlspecialchars($user['nama_lengkap']) . "!</h2>
                    <p>Berikut adalah kode verifikasi (OTP) untuk mereset kata sandi akun SIPANDA Anda:</p>
                    <div style='font-size: 3rem; font-weight: 800; letter-spacing: 10px; color: #10b981; margin: 30px 0; background: #f8fafc; padding: 20px; border-radius: 15px; border: 2px dashed #e2e8f0;'>
                        $otp
                    </div>
                    <p>Kode ini berlaku selama <strong>10 menit</strong>. Jangan berikan kode ini kepada siapapun.</p>
                    <hr style='border: 0; border-top: 1px solid #eee; margin-top: 30px;'>
                    <p style='font-size: 0.8rem; color: #999;'>Tim IT SIPANDA - KB-BA-TPA Restu 2 Malang</p>
                </div>";

            $mail->send();
            header("Location: verifikasi-otp.php?email=" . urlencode($email));
            exit;
            
        } catch (Exception $e) {
            // Jika gagal kirim email (misal: SMTP salah), tampilkan halaman debug yang bagus untuk testing lokal
            $reset_link_mock = "verifikasi-otp.php?email=" . urlencode($email); ?>
            <!DOCTYPE html>
            <html lang="id">
            <head>
                <meta charset="UTF-8">
                <title>Mode Pengembangan - Reset Password</title>
                <style>
                    body { font-family: sans-serif; background: #f8fafc; display: flex; align-items: center; justify-content: center; height: 100vh; margin: 0; }
                    .card { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); text-align: center; max-width: 500px; }
                    .icon { font-size: 50px; color: #f59e0b; margin-bottom: 20px; }
                    h2 { color: #0f172a; margin-bottom: 10px; }
                    p { color: #64748b; line-height: 1.6; }
                    .link-box { background: #f1f5f9; padding: 15px; border-radius: 10px; margin-top: 25px; word-break: break-all; }
                    .btn { display: inline-block; background: #10b981; color: white; padding: 12px 25px; text-decoration: none; border-radius: 10px; font-weight: bold; margin-top: 20px; }
                </style>
            </head>
            <body>
                <div class="card">
                    <div class="icon">⚠️</div>
                    <h2>Server Email Belum Siap</h2>
                    <p>PHPMailer gagal mengirim email karena pengaturan SMTP belum dikonfigurasi (Error: Could not authenticate).</p>
                    <p><b>Jangan khawatir!</b> Untuk keperluan testing di komputer Anda, silakan klik tombol di bawah ini untuk langsung mereset password:</p>
                    
                    <div class="link-box">
                        <a href="<?= $reset_link ?>" class="btn">Reset Password Sekarang</a>
                    </div>
                    
                    <p style="font-size: 0.8rem; margin-top: 30px;">(Pesan ini hanya muncul jika pengiriman email gagal di komputer lokal)</p>
                </div>
            </body>
            </html>
            <?php
            exit;
        }
        
    } else {
        header("Location: lupa-password.php?status=not_found");
    }
} else {
    header("Location: lupa-password.php");
}
?>
