<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - SIPANDA</title>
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
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            width: 100%;
            max-width: 440px;
            background: var(--glass-bg);
            backdrop-filter: blur(25px);
            border: 1px solid var(--glass-border);
            border-radius: 30px;
            padding: 3rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
            text-align: center;
        }

        h1 {
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            font-size: 1.75rem;
            color: var(--primary-emerald);
            margin-bottom: 0.5rem;
        }

        .subtitle {
            font-size: 0.9rem;
            color: #64748b;
            margin-bottom: 2rem;
            line-height: 1.5;
        }

        .form-group { text-align: left; margin-bottom: 1.5rem; }
        .input-wrapper { position: relative; }
        .input-wrapper i {
            position: absolute; left: 1.25rem; top: 50%;
            transform: translateY(-50%); color: #94a3b8;
        }

        .form-control {
            width: 100%; padding: 1rem 1rem 1rem 3.5rem !important;
            border-radius: 15px; border: 1.5px solid #e2e8f0;
            font-weight: 600;
        }

        .btn-reset {
            width: 100%; padding: 1.1rem;
            background: var(--primary-gradient);
            color: white; border: none; border-radius: 15px;
            font-weight: 700; cursor: pointer;
            transition: 0.3s;
        }
        .btn-reset:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(11, 66, 26, 0.2); }

        .back-link {
            margin-top: 1.5rem; display: block;
            color: var(--accent-emerald); text-decoration: none;
            font-weight: 700; font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <h1>Lupa Password?</h1>
        <p class="subtitle">Masukkan email terdaftar Anda. Kami akan mengirimkan instruksi untuk mereset kata sandi Anda.</p>

        <?php if(isset($_GET['status'])): ?>
            <?php if($_GET['status'] == 'sent'): ?>
                <div style="background: rgba(16, 185, 129, 0.1); color: #059669; padding: 1.5rem; border-radius: 20px; margin-bottom: 2rem; font-size: 0.9rem; font-weight: 600; border: 1px solid rgba(16, 185, 129, 0.2);">
                    <i class="fas fa-check-circle fa-2x mb-3" style="display: block;"></i>
                    Instruksi reset telah dikirim! <br>
                    Silakan cek Inbox atau folder Spam email Anda.
                    
                    <div style="margin-top: 15px;">
                        <a href="https://mail.google.com/" target="_blank" style="display: inline-block; background: #fff; color: #ea4335; padding: 8px 15px; border-radius: 10px; text-decoration: none; border: 1px solid #ea4335;">
                            <i class="fab fa-google mr-1"></i> Buka Gmail Sekarang
                        </a>
                    </div>
                </div>
            <?php elseif($_GET['status'] == 'not_found'): ?>
                <div style="background: rgba(239, 68, 68, 0.1); color: #dc2626; padding: 1rem; border-radius: 12px; margin-bottom: 1.5rem; font-size: 0.85rem; font-weight: 600; border: 1px solid rgba(239, 68, 68, 0.2);">
                    <i class="fas fa-exclamation-circle mr-2"></i> Email tidak terdaftar dalam sistem.
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <form action="proses_lupa_password.php" method="POST">
            <div class="form-group">
                <div class="input-wrapper">
                    <input type="email" name="email" class="form-control" placeholder="Alamat Email" required>
                    <i class="fas fa-envelope"></i>
                </div>
            </div>
            <button type="submit" class="btn-reset">
                Kirim Instruksi Reset
            </button>
        </form>

        <a href="index.php" class="back-link">
            <i class="fas fa-arrow-left mr-2"></i> Kembali ke Login
        </a>
    </div>
</body>
</html>
