<?php
include '../includes/cek_login.php';
include '../includes/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['foto'])) {
    $id_siswa = $_SESSION['id_siswa'];
    $file = $_FILES['foto'];
    
    // Cek jika ada pengajuan pending lainnya (double check)
    $q_check = mysqli_query($koneksi, "SELECT id FROM tb_pengajuan_profil WHERE id_siswa = '$id_siswa' AND status_pengajuan = 'Pending'");
    if (mysqli_num_rows($q_check) > 0) {
        echo "<script>alert('Anda masih memiliki pengajuan yang sedang ditinjau.'); window.location='data-siswa.php';</script>";
        exit;
    }

    // Validasi
    $allowed_ext = ['jpg', 'jpeg', 'png', 'webp'];
    $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    if (!in_array($file_ext, $allowed_ext)) {
        echo "<script>alert('Format file tidak didukung!'); window.location='data-siswa.php';</script>";
        exit;
    }
    
    // Nama file baru
    $new_name = "adj_foto_" . $id_siswa . "_" . time() . "." . $file_ext;
    $upload_path = "../img/siswa/" . $new_name;
    
    if (move_uploaded_file($file['tmp_name'], $upload_path)) {
        // Ambil data saat ini untuk disimpan sebagai pengajuan (nama/tgl/ortu tetap sama)
        $q_curr = mysqli_query($koneksi, "SELECT * FROM tb_siswa WHERE id = '$id_siswa'");
        $curr = mysqli_fetch_assoc($q_curr);
        
        $nama_siswa = mysqli_real_escape_string($koneksi, $curr['nama_siswa']);
        $tanggal_lahir = mysqli_real_escape_string($koneksi, $curr['tanggal_lahir']);
        $nama_ortu = mysqli_real_escape_string($koneksi, $curr['nama_ortu']);

        // Insert ke tabel pengajuan
        $sql = "INSERT INTO tb_pengajuan_profil (id_siswa, nama_siswa, tanggal_lahir, nama_ortu, foto, status_pengajuan) 
                VALUES ('$id_siswa', '$nama_siswa', '$tanggal_lahir', '$nama_ortu', '$new_name', 'Pending')";
        
        mysqli_query($koneksi, $sql);
        
        echo "<script>alert('Permintaan penggantian foto telah dikirim ke Admin untuk disetujui.'); window.location='data-siswa.php';</script>";
    } else {
        echo "<script>alert('Gagal mengupload foto.'); window.location='data-siswa.php';</script>";
    }
} else {
    header("Location: data-siswa.php");
}
?>
