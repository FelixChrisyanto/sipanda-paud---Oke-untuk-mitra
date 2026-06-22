<?php
session_start();
include 'includes/koneksi.php';

$is_valid = false;
$msg = "Akses ditolak. Silakan melakukan verifikasi OTP terlebih dahulu.";

if (isset($_SESSION['otp_verified_id'])) {
    $is_valid = true;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setel Ulang Password - SIPANDA</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Main Style -->
    <link rel="stylesheet" href="css/style.css">
    <style>
        :root {
            --primary-emerald: #0b421a;
            --accent-emerald: #10b981;
            --glass-bg: rgba(255, 255, 255, 0.75);
            --glass-border: rgba(255, 255, 255, 0.4);
        }

        body { background: #f1f5f9; height: 100vh; margin: 0; display: flex; align-items: center; justify-content: center; }
        .login-card { width: 100%; max-width: 440px; background: var(--glass-bg); backdrop-filter: blur(25px); border: 1px solid var(--glass-border); border-radius: 30px; padding: 3rem; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15); text-align: center; }
        h1 { font-family: 'Outfit', sans-serif; font-weight: 800; font-size: 1.75rem; color: var(--primary-emerald); margin-bottom: 0.5rem; }
        .subtitle { font-size: 0.9rem; color: #64748b; margin-bottom: 2.5rem; }
        .form-group { text-align: left; margin-bottom: 1.5rem; }
        .input-wrapper { position: relative; }
        .input-wrapper i { position: absolute; left: 1.25rem; top: 50%; transform: translateY(-50%); color: #94a3b8; }
        .form-control { width: 100%; padding: 1rem 1rem 1rem 3.5rem !important; border-radius: 15px; border: 1.5px solid #e2e8f0; font-weight: 600; }
        .btn-reset { width: 100%; padding: 1.1rem; background: var(--primary-gradient); color: white; border: none; border-radius: 15px; font-weight: 700; cursor: pointer; transition: 0.3s; }
        .btn-reset:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(11, 66, 26, 0.2); }
        .error-box { background: rgba(239, 68, 68, 0.1); color: #dc2626; padding: 2rem; border-radius: 20px; border: 1px solid rgba(239, 68, 68, 0.2); }
    </style>
</head>
<body>
    <div class="login-card">
        <?php if ($is_valid): ?>
            <h1>Password Baru</h1>
            <p class="subtitle">Buatlah kata sandi yang kuat dan mudah diingat untuk akun Anda.</p>

            <form action="proses_reset_password.php" method="POST">
                <div class="form-group">
                    <div class="input-wrapper">
                        <input type="password" name="new_password" class="form-control" placeholder="Password baru" id="pw1" required>
                        <i class="fas fa-lock"></i>
                    </div>
                </div>
                <div class="form-group">
                    <div class="input-wrapper">
                        <input type="password" name="confirm_password" class="form-control" placeholder="Konfirmasi password" id="pw2" required>
                        <i class="fas fa-check-double"></i>
                    </div>
                </div>
                <button type="submit" class="btn-reset" onclick="return validateForm()">
                    Perbarui Password
                </button>
            </form>
            <script>
                function validateForm() {
                    const pw1 = document.getElementById('pw1').value;
                    const pw2 = document.getElementById('pw2').value;
                    if (pw1 !== pw2) {
                        alert('Password tidak cocok! Silakan periksa kembali.');
                        return false;
                    }
                    if (pw1.length < 6) {
                        alert('Password harus minimal 6 karakter.');
                        return false;
                    }
                    return true;
                }
            </script>
        <?php else: ?>
            <div class="error-box">
                <i class="fas fa-times-circle fa-4x mb-3"></i>
                <h2>Ops! Gagal</h2>
                <p><?= $msg ?></p>
                <a href="lupa-password.php" class="btn-reset" style="display: block; text-decoration: none; margin-top: 20px;">Minta Link Baru</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
