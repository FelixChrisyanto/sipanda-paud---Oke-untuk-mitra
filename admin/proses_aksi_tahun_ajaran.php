<?php
include '../includes/cek_login.php';
include '../includes/koneksi.php';

if ($_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

$aksi = $_REQUEST['aksi'] ?? '';

if ($aksi == 'tambah') {
    $tahun_ajaran = mysqli_real_escape_string($koneksi, $_POST['tahun_ajaran']);
    $status = mysqli_real_escape_string($koneksi, $_POST['status']);

    $sql = "INSERT INTO tb_tahun_ajaran (tahun_ajaran, status) VALUES ('$tahun_ajaran', '$status')";
    if (mysqli_query($koneksi, $sql)) {
        header("Location: data-tahun-ajaran.php?msg=Berhasil menambah tahun ajaran&type=success");
    } else {
        header("Location: data-tahun-ajaran.php?msg=Gagal menambah tahun ajaran: " . mysqli_error($koneksi) . "&type=danger");
    }
} elseif ($aksi == 'edit') {
    $id = mysqli_real_escape_string($koneksi, $_POST['id_tahun_ajaran']);
    $tahun_ajaran = mysqli_real_escape_string($koneksi, $_POST['tahun_ajaran']);
    $status = mysqli_real_escape_string($koneksi, $_POST['status']);

    $sql = "UPDATE tb_tahun_ajaran SET tahun_ajaran = '$tahun_ajaran', status = '$status' WHERE id_tahun_ajaran = '$id'";
    if (mysqli_query($koneksi, $sql)) {
        header("Location: data-tahun-ajaran.php?msg=Berhasil update tahun ajaran&type=success");
    } else {
        header("Location: data-tahun-ajaran.php?msg=Gagal update tahun ajaran: " . mysqli_error($koneksi) . "&type=danger");
    }
} elseif ($aksi == 'hapus') {
    $id = mysqli_real_escape_string($koneksi, $_GET['id']);

    // Check if used in tb_siswa
    $check = mysqli_query($koneksi, "SELECT id FROM tb_siswa WHERE id_tahun_ajaran = '$id'");
    if (mysqli_num_rows($check) > 0) {
        header("Location: data-tahun-ajaran.php?msg=Gagal menghapus! Tahun ajaran ini masih digunakan oleh data siswa.&type=danger");
        exit();
    }

    $sql = "DELETE FROM tb_tahun_ajaran WHERE id_tahun_ajaran = '$id'";
    if (mysqli_query($koneksi, $sql)) {
        header("Location: data-tahun-ajaran.php?msg=Berhasil menghapus tahun ajaran&type=success");
    } else {
        header("Location: data-tahun-ajaran.php?msg=Gagal menghapus tahun ajaran: " . mysqli_error($koneksi) . "&type=danger");
    }
} else {
    header("Location: data-tahun-ajaran.php");
}
?>
