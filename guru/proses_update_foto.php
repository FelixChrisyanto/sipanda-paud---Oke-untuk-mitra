<?php
include '../includes/cek_login.php';
include '../includes/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['foto'])) {
    $user_id = $_SESSION['user_id'];
    $file = $_FILES['foto'];

    // Validasi file
    $allowed_ext = ['jpg', 'jpeg', 'png'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $size = $file['size'];
    $max_size = 2 * 1024 * 1024; // 2MB

    if (!in_array($ext, $allowed_ext)) {
        header("Location: dashboard.php?status=error_ext");
        exit();
    }

    if ($size > $max_size) {
        header("Location: dashboard.php?status=error_size");
        exit();
    }

    // Nama file baru
    $new_filename = "profil_" . $user_id . "_" . time() . "." . $ext;
    $upload_path = "../img/profil/" . $new_filename;

    if (move_uploaded_file($file['tmp_name'], $upload_path)) {
        // Hapus foto lama jika ada dan bukan default
        $res_old = mysqli_query($koneksi, "SELECT foto FROM tb_pengguna WHERE id = '$user_id'");
        $old_data = mysqli_fetch_assoc($res_old);
        if ($old_data['foto'] != 'default.jpg' && !empty($old_data['foto'])) {
            @unlink("../img/profil/" . $old_data['foto']);
        }

        // Update database (tb_pengguna & tb_guru)
        $q1 = "UPDATE tb_pengguna SET foto = '$new_filename' WHERE id = '$user_id'";
        $q2 = "UPDATE tb_guru SET foto = '$new_filename' WHERE id_user = '$user_id'";
        
        mysqli_query($koneksi, $q1);
        mysqli_query($koneksi, $q2);

        header("Location: dashboard.php?status=success_foto");
    } else {
        header("Location: dashboard.php?status=error_upload");
    }
} else {
    header("Location: dashboard.php");
}
?>
