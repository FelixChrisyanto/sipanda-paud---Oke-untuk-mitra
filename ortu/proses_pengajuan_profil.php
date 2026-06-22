<?php
include '../includes/cek_login.php';
include '../includes/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_siswa = $_SESSION['id_siswa'];
    $nama_siswa = mysqli_real_escape_string($koneksi, $_POST['nama_siswa']);
    $tanggal_lahir = mysqli_real_escape_string($koneksi, $_POST['tanggal_lahir']);
    $nama_ortu = mysqli_real_escape_string($koneksi, $_POST['nama_ortu']);
    
    $foto_name = null;
    
    // Cek jika ada pengajuan pending lainnya (double check)
    $q_check = mysqli_query($koneksi, "SELECT id FROM tb_pengajuan_profil WHERE id_siswa = '$id_siswa' AND status_pengajuan = 'Pending'");
    if (mysqli_num_rows($q_check) > 0) {
        echo "<script>alert('Anda masih memiliki pengajuan yang sedang ditinjau.'); window.location='data-siswa.php';</script>";
        exit;
    }

    // Handle upload foto jika ada
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $file = $_FILES['foto'];
        $allowed_ext = ['jpg', 'jpeg', 'png', 'webp'];
        $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
        if (in_array($file_ext, $allowed_ext)) {
            if ($file['size'] <= 2 * 1024 * 1024) { // 2MB
                $foto_name = "adj_" . $id_siswa . "_" . time() . "." . $file_ext;
                $upload_path = "../img/siswa/" . $foto_name;
                move_uploaded_file($file['tmp_name'], $upload_path);
            } else {
                echo "<script>alert('Ukuran file terlalu besar! Maksimal 2MB.'); window.location='data-siswa.php';</script>";
                exit;
            }
        } else {
            echo "<script>alert('Format file tidak didukung!'); window.location='data-siswa.php';</script>";
            exit;
        }
    }

    // Insert ke tabel pengajuan
    $sql = "INSERT INTO tb_pengajuan_profil (id_siswa, nama_siswa, tanggal_lahir, nama_ortu, foto, status_pengajuan) 
            VALUES ('$id_siswa', '$nama_siswa', '$tanggal_lahir', '$nama_ortu', " . ($foto_name ? "'$foto_name'" : "NULL") . ", 'Pending')";
            
    if (mysqli_query($koneksi, $sql)) {
        echo "<script>alert('Pengajuan pembaruan profil berhasil dikirim! Silakan tunggu persetujuan Admin.'); window.location='data-siswa.php';</script>";
    } else {
        echo "<script>alert('Gagal mengirim pengajuan. Silakan coba lagi.'); window.location='data-siswa.php';</script>";
    }
} else {
    header("Location: data-siswa.php");
}
?>
