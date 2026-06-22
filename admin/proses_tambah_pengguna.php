<?php
include '../includes/cek_login.php';
// proses_tambah_pengguna.php
// Menghubungkan file ini ke database
include '../includes/koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Menangkap data dari form (menghindari SQL injection dasar)
    $role         = mysqli_real_escape_string($koneksi, $_POST['role']);
    $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $email        = mysqli_real_escape_string($koneksi, $_POST['email']);
    $password     = mysqli_real_escape_string($koneksi, $_POST['password']);
    
    // Tangkap id_siswa jika role adalah ortu
    $id_siswa_val = isset($_POST['id_siswa']) && $_POST['id_siswa'] != '' ? mysqli_real_escape_string($koneksi, $_POST['id_siswa']) : null;
    $id_siswa = $id_siswa_val ? "'" . $id_siswa_val . "'" : "NULL";

    // Validasi Duplikasi Tautan Siswa (Jika Role Ortu)
    if ($role == 'ortu' && $id_siswa_val) {
        $cek_tautan = mysqli_query($koneksi, "SELECT id, nama_lengkap FROM tb_pengguna WHERE id_siswa = '$id_siswa_val'");
        if ($existing_link = mysqli_fetch_assoc($cek_tautan)) {
            $nama_ortu = $existing_link['nama_lengkap'];
            echo "<script>
                    alert('Gagal: Siswa ini sudah ditautkan ke akun orang tua lain ($nama_ortu)!');
                    window.history.back();
                  </script>";
            exit;
        }
    }
    
    // Validasi panjang password
    if (strlen($password) < 6) {
        echo "<script>
                alert('Gagal: Kata sandi harus memiliki minimal 6 karakter!');
                window.history.back();
              </script>";
        exit;
    }
    
    // Untuk kebutuhan admin, password disimpan tanpa diacak (plain text)
    // $hashed_password = md5($password); 
    
    // Set status default menjadi active karena dibuat oleh Admin
    $status_akun = "active";

    // Query untuk menyimpan ke tabel tb_pengguna
    $query = "INSERT INTO tb_pengguna (nama_lengkap, email, password, role, status_akun, id_siswa) 
              VALUES ('$nama_lengkap', '$email', '$password', '$role', '$status_akun', $id_siswa)";

    try {
        if (mysqli_query($koneksi, $query)) {
            $new_user_id = mysqli_insert_id($koneksi);
            
            // Jika role adalah guru, buat juga di tabel Master tb_guru (Requirement Dosen)
            if ($role == 'guru') {
                mysqli_query($koneksi, "INSERT INTO tb_guru (id_user, nama_guru, email_guru) VALUES ('$new_user_id', '$nama_lengkap', '$email')");
            }
        
        // PENGIRIMAN EMAIL DENGAN PHPMAILER
        require '../phpmailer/PHPMailer.php';
        require '../phpmailer/SMTP.php';
        require '../phpmailer/Exception.php';

        $mail = new PHPMailer\PHPMailer\PHPMailer();
        try {
            // Konfigurasi Server SMTP Gmail (Ubah bagian email dan password nantinya)
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'gantengskuyy123@gmail.com';      // Email Gmail kamu
            $mail->Password   = 'phzvwzrykxbjklum';           // 16 digit App Password (Sandi Aplikasi) Gmail
            $mail->SMTPSecure = 'tls';
            $mail->Port       = 587;

            // Penerima dan Pengirim
            $mail->setFrom('gantengskuyy123@gmail.com', 'Sistem SIPANDA');
            $mail->addAddress($email, $nama_lengkap);

            // Konten Email
            $mail->isHTML(true);
            $mail->Subject = 'Pendaftaran Akun SIPANDA Berhasil';
            $mail->Body    = "
                <h3>Halo, {$nama_lengkap}!</h3>
                <p>Akun Anda di sistem <strong>SIPANDA-KB-BA-TPA Restu 2 Malang</strong> telah berhasil dibuat oleh Administrator.</p>
                <p>Berikut adalah rincian login Anda:</p>
                <ul>
                    <li><strong>Peran:</strong> {$role}</li>
                    <li><strong>Email:</strong> {$email}</li>
                    <li><strong>Kata Sandi:</strong> {$password}</li>
                </ul>
                <p>Silakan login melalui sistem. Jaga kerahasiaan kata sandi Anda dengan baik.</p>
                <br><br>
                <p>Salam hangat,<br>Administrator SIPANDA</p>
            ";

            // Kirim email (menggunakan error_reporting 0 agar tidak error screen jika gagal tanpa setup password)
            @$mail->send();
            
            $pesan = "Berhasil! Data Pengguna Baru Telah Dimasukkan dan sistem mencoba mengirim Notifikasi Email.";
        } catch (PHPMailer\PHPMailer\Exception $e) {
            $pesan = "Berhasil! Data Pengguna ditambahkan, tetapi gagal mengirim email ({$mail->ErrorInfo}). Pastikan konfigurasi SMTP benar!";
        } catch (\Exception $e) {
            $pesan = "Berhasil! Data ditambahkan, terjadi kesalahan sistem: " . $e->getMessage();
        }

        // Jika berhasil, tampilkan alert dan kembali ke halaman pengguna
        echo "<script>
                alert('$pesan');
                window.location.href = 'manajemen-pengguna.php';
              </script>";
        } else {
            // Ini biasanya tidak terpanggil jika mysqli_sql_exception aktif, tapi tetap jaga-jaga
            echo "<script>
                    alert('Gagal Menambahkan Pengguna: " . mysqli_error($koneksi) . "');
                    window.history.back();
                  </script>";
        }
    } catch (mysqli_sql_exception $e) {
        // Menangani error Duplicate Entry (Email sudah ada)
        if ($e->getCode() == 1062) {
            echo "<script>
                    alert('Gagal: Email sudah terdaftar! Gunakan email lain.');
                    window.history.back();
                  </script>";
        } else {
            echo "<script>
                    alert('Terjadi kesalahan database: " . $e->getMessage() . "');
                    window.history.back();
                  </script>";
        }
    }
} else {
    // Jika file ini diakses langsung tanpa lewat form
    echo "Akses ditolak!";
}
?>
