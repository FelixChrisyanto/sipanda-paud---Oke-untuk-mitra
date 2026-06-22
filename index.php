<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login SIPANDA - Elegant Access</title>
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

        body {
            background: #f1f5f9;
            height: 100vh;
            margin: 0;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            perspective: 1000px;
        }

        /* Animated Background Orbs */
        .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            z-index: -1;
            animation: float 20s infinite alternate cubic-bezier(0.4, 0, 0.2, 1);
        }
        .orb-1 { width: 500px; height: 500px; background: rgba(16, 185, 129, 0.15); top: -100px; left: -100px; }
        .orb-2 { width: 400px; height: 400px; background: rgba(11, 66, 26, 0.1); bottom: -50px; right: -50px; animation-delay: -5s; }
        
        @keyframes float {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(100px, 50px) scale(1.1); }
        }

        .login-card {
            width: 100%;
            max-width: 440px;
            background: var(--glass-bg);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border: 1px solid var(--glass-border);
            border-radius: 30px;
            padding: 3rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
            text-align: center;
            position: relative;
            z-index: 10;
            transition: transform 0.4s ease;
        }

        .login-card:hover {
            transform: translateY(-5px);
        }

        .brand-logo {
            width: 180px;
            height: auto;
            margin-bottom: 1.5rem;
            filter: drop-shadow(0 10px 15px rgba(11, 66, 26, 0.2));
            animation: pulse 3s infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        h1 {
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            font-size: 2.25rem;
            color: var(--primary-emerald);
            margin: 0;
            letter-spacing: -1px;
        }

        .subtitle {
            font-size: 1rem;
            color: var(--text-secondary);
            margin: 0.5rem 0 2.5rem 0;
            font-weight: 500;
        }

        .form-group {
            text-align: left;
            margin-bottom: 1.5rem;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper i {
            position: absolute;
            left: 1.25rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-secondary);
            transition: all 0.3s ease;
        }

        .form-control {
            width: 100%;
            padding: 1rem 1rem 1rem 3.5rem !important;
            border-radius: 15px !important;
            border: 1.5px solid #e2e8f0 !important;
            background: rgba(255, 255, 255, 0.6) !important;
            font-weight: 600 !important;
            height: auto !important;
            transition: all 0.3s ease !important;
        }

        .form-control:focus {
            background: white !important;
            border-color: var(--accent-emerald) !important;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1) !important;
        }

        .form-control:focus + i {
            color: var(--accent-emerald);
        }

        .btn-premium-login {
            width: 100%;
            padding: 1.1rem;
            background: var(--primary-gradient);
            color: white;
            border: none;
            border-radius: 15px;
            font-weight: 700;
            font-size: 1.1rem;
            cursor: pointer;
            box-shadow: 0 10px 20px -5px rgba(11, 66, 26, 0.3);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 1rem;
        }

        .btn-premium-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 20px 25px -5px rgba(11, 66, 26, 0.4);
            filter: brightness(1.1);
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.1);
            color: #dc2626;
            padding: 0.75rem;
            border-radius: 12px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            border: 1px solid rgba(239, 68, 68, 0.2);
            animation: shake 0.5s ease;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }

        .copyright {
            margin-top: 2rem;
            font-size: 0.8rem;
            color: var(--text-secondary);
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>

    <div class="login-card">
        <img src="img/logo.png" alt="Logo PAUD" class="brand-logo">
        <h1>SIPANDA</h1>
        <p class="subtitle">KB-BA-TPA Restu 2 Malang</p>

        <?php if(isset($_GET['error'])): ?>
            <div class="alert-error">
                <i class="fas fa-exclamation-circle mr-2"></i>
                <?php 
                    if($_GET['error'] == 'pending') echo "Akun anda masih dalam tahap peninjauan.";
                    elseif($_GET['error'] == 'wrong_password') echo "Kata sandi yang Anda masukkan salah.";
                    elseif($_GET['error'] == 'not_found') echo "Email tidak terdaftar di sistem kami.";
                    else echo "Gagal masuk. Silakan periksa kembali data Anda.";
                ?>
            </div>
        <?php endif; ?>

        <form action="proses_login.php" method="POST">
            <div class="form-group">
                <div class="input-wrapper">
                    <input type="email" name="email" class="form-control" placeholder="Email institusi" required autofocus>
                    <i class="fas fa-envelope"></i>
                </div>
            </div>
            <div class="form-group">
                <div class="input-wrapper">
                    <input type="password" name="password" class="form-control" placeholder="Kata sandi" required>
                    <i class="fas fa-lock"></i>
                </div>
                <div style="text-align: right; margin-top: 8px;">
                    <a href="lupa-password.php" style="font-size: 0.85rem; color: var(--accent-emerald); font-weight: 600; text-decoration: none;">Lupa kata sandi?</a>
                </div>
            </div>
            <button type="submit" class="btn-premium-login">
                <span>Masuk ke Dashboard</span>
                <i class="fas fa-chevron-right"></i>
            </button>
        </form>

        <div class="copyright">
            Copyright &copy; 2026 Admin Panel &bull; Restu 2
        </div>
    </div>
</body>
</html>
