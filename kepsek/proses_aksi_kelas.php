<?php
include '../includes/koneksi.php';

$aksi = isset($_GET['aksi']) ? $_GET['aksi'] : '';

if($aksi == 'tambah') {
    $nama_kelas = mysqli_real_escape_string($koneksi, $_POST['nama_kelas']);
    $id_guru    = mysqli_real_escape_string($koneksi, $_POST['id_guru']);

    $query = "INSERT INTO tb_kelas (nama_kelas, id_guru) VALUES ('$nama_kelas', '$id_guru')";
    if(mysqli_query($koneksi, $query)) {
        header("Location: data-kelas.php?status=sukses_tambah");
    } else {
        echo "Gagal: " . mysqli_error($koneksi);
    }
} 

elseif($aksi == 'edit') {
    $id_kelas   = mysqli_real_escape_string($koneksi, $_POST['id_kelas']);
    $nama_kelas = mysqli_real_escape_string($koneksi, $_POST['nama_kelas']);
    $id_guru    = mysqli_real_escape_string($koneksi, $_POST['id_guru']);

    $query = "UPDATE tb_kelas SET nama_kelas = '$nama_kelas', id_guru = '$id_guru' WHERE id_kelas = '$id_kelas'";
    if(mysqli_query($koneksi, $query)) {
        header("Location: data-kelas.php?status=sukses_edit");
    } else {
        echo "Gagal: " . mysqli_error($koneksi);
    }
}

elseif($aksi == 'hapus') {
    $id_kelas = mysqli_real_escape_string($koneksi, $_GET['id']);

    // Hapus Kelas (Siswa yang terikat akan memiliki id_kelas = NULL karena constraint di SQL)
    $query = "DELETE FROM tb_kelas WHERE id_kelas = '$id_kelas'";
    if(mysqli_query($koneksi, $query)) {
        header("Location: data-kelas.php?status=sukses_hapus");
    } else {
        echo "Gagal: " . mysqli_error($koneksi);
    }
}
?>
