<?php
include '../includes/cek_login.php';
include '../includes/koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = mysqli_real_escape_string($koneksi, $_POST['id']);
    $role = mysqli_real_escape_string($koneksi, $_POST['role']);
    $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);
    
    // Tangkap id_siswa jika role adalah ortu
    $id_siswa_val = isset($_POST['id_siswa']) && $_POST['id_siswa'] != '' ? mysqli_real_escape_string($koneksi, $_POST['id_siswa']) : null;
    $id_siswa = $id_siswa_val ? "'" . $id_siswa_val . "'" : "NULL";

    // Validasi Duplikasi Tautan Siswa (Jika Role Ortu)
    if ($role == 'ortu' && $id_siswa_val) {
        $cek_tautan = mysqli_query($koneksi, "SELECT id, nama_lengkap FROM tb_pengguna WHERE id_siswa = '$id_siswa_val' AND id != '$id'");
        if ($existing_link = mysqli_fetch_assoc($cek_tautan)) {
            $nama_ortu = $existing_link['nama_lengkap'];
            echo "<script>
                    alert('Gagal: Siswa ini sudah ditautkan ke akun orang tua lain ($nama_ortu)!');
                    window.history.back();
                  </script>";
            exit;
        }
    }
    
    // Jika password diisi, update password juga. (Ingat kita tidak pakai MD5 sesuai request user untuk admin)
    if (!empty($password)) {
        $query = "UPDATE tb_pengguna SET 
                    nama_lengkap = '$nama_lengkap', 
                    email = '$email', 
                    role = '$role',
                    password = '$password',
                    id_siswa = $id_siswa
                  WHERE id = '$id'";
    } else {
        $query = "UPDATE tb_pengguna SET 
                    nama_lengkap = '$nama_lengkap', 
                    email = '$email', 
                    role = '$role',
                    id_siswa = $id_siswa
                  WHERE id = '$id'";
    }

    if (mysqli_query($koneksi, $query)) {
        echo "<script>
                alert('Berhasil! Data Pengguna Telah Diperbarui.');
                window.location.href = 'manajemen-pengguna.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal Memperbarui Pengguna: " . mysqli_error($koneksi) . "');
                window.history.back();
              </script>";
    }
} else {
    echo "Akses ditolak!";
}
?>
