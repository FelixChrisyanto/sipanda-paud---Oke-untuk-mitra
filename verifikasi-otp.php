<?php $email = $_GET['email'] ?? ''; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi OTP - SIPANDA</title>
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
        .subtitle { font-size: 0.9rem; color: #64748b; margin-bottom: 2rem; line-height: 1.5; }

        .otp-inputs { display: flex; justify-content: center; gap: 10px; margin-bottom: 2rem; }
        .otp-input { width: 50px; height: 60px; border: 2px solid #e2e8f0; border-radius: 12px; text-align: center; font-size: 1.5rem; font-weight: 800; color: var(--primary-emerald); background: white; transition: 0.3s; }
        .otp-input:focus { border-color: var(--accent-emerald); box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1); outline: none; }

        .btn-verify { width: 100%; padding: 1.1rem; background: var(--primary-gradient); color: white; border: none; border-radius: 15px; font-weight: 700; cursor: pointer; transition: 0.3s; }
        .btn-verify:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(11, 66, 26, 0.2); }

        .resend { margin-top: 1.5rem; font-size: 0.85rem; color: #64748b; }
        .resend a { color: var(--accent-emerald); text-decoration: none; font-weight: 700; }
        
        .error-msg { background: rgba(239, 68, 68, 0.1); color: #dc2626; padding: 0.75rem; border-radius: 12px; margin-bottom: 1.5rem; font-size: 0.85rem; font-weight: 600; border: 1px solid rgba(239, 68, 68, 0.2); }
    </style>
</head>
<body>
    <div class="login-card">
        <h1>Verifikasi OTP</h1>
        <p class="subtitle">Kode OTP 6 digit telah dikirim ke <b><?= htmlspecialchars($email) ?></b>. Masukkan kode tersebut di bawah ini:</p>

        <?php if(isset($_GET['status']) && $_GET['status'] == 'wrong'): ?>
            <div class="error-msg">
                <i class="fas fa-exclamation-circle mr-2"></i> Kode OTP salah atau sudah kadaluarsa.
            </div>
        <?php endif; ?>

        <form action="proses_verifikasi_otp.php" method="POST" id="otp-form">
            <input type="hidden" name="email" value="<?= htmlspecialchars($email) ?>">
            <div class="otp-inputs">
                <input type="text" class="otp-input" maxlength="1" data-index="1" required>
                <input type="text" class="otp-input" maxlength="1" data-index="2" required>
                <input type="text" class="otp-input" maxlength="1" data-index="3" required>
                <input type="text" class="otp-input" maxlength="1" data-index="4" required>
                <input type="text" class="otp-input" maxlength="1" data-index="5" required>
                <input type="text" class="otp-input" maxlength="1" data-index="6" required>
            </div>
            <!-- Hidden field to store combined OTP -->
            <input type="hidden" name="otp" id="full-otp">

            <button type="submit" class="btn-verify">
                Verifikasi Akun
            </button>
        </form>

        <div class="resend">
            Belum menerima kode? <a href="lupa-password.php">Kirim ulang</a>
        </div>
    </div>

    <script>
        const inputs = document.querySelectorAll('.otp-input');
        const hiddenInput = document.getElementById('full-otp');
        const form = document.getElementById('otp-form');

        inputs.forEach((input, index) => {
            // Focus next input on type
            input.addEventListener('input', (e) => {
                if (e.inputType === 'deleteContentBackward') return;
                if (input.value && index < inputs.length - 1) {
                    inputs[index + 1].focus();
                }
                updateHiddenInput();
            });

            // Handle backspace
            input.addEventListener('keydown', (e) => {
                if (e.key === 'Backspace' && !input.value && index > 0) {
                    inputs[index - 1].focus();
                }
            });

            // Handle paste
            input.addEventListener('paste', (e) => {
                const data = e.clipboardData.getData('text').slice(0, 6).split('');
                data.forEach((char, i) => {
                    if (inputs[i]) inputs[i].value = char;
                });
                updateHiddenInput();
                e.preventDefault();
            });
        });

        function updateHiddenInput() {
            let otp = "";
            inputs.forEach(input => otp += input.value);
            hiddenInput.value = otp;
        }

        form.addEventListener('submit', (e) => {
            updateHiddenInput();
            if (hiddenInput.value.length !== 6) {
                alert('Silakan lengkapi kode OTP 6 digit.');
                e.preventDefault();
            }
        });
    </script>
</body>
</html>
