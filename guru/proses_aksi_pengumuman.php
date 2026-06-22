<?php
include '../includes/cek_login.php';
include '../includes/koneksi.php';

$aksi = $_REQUEST['aksi'] ?? '';

if ($aksi == 'tambah') {
    $judul       = mysqli_real_escape_string($koneksi, $_POST['judul']       ?? '');
    $konten      = mysqli_real_escape_string($koneksi, $_POST['konten']      ?? '');
    $kategori    = mysqli_real_escape_string($koneksi, $_POST['kategori']    ?? 'Informasi');
    $id_pengguna = mysqli_real_escape_string($koneksi, $_POST['id_pengguna']   ?? '');
    $target_tipe = mysqli_real_escape_string($koneksi, $_POST['target_tipe']   ?? 'semua');
    $id_kelas    = !empty($_POST['id_kelas']) ? "'" . mysqli_real_escape_string($koneksi, $_POST['id_kelas']) . "'" : "NULL";
    $id_siswa    = "NULL";
    if($target_tipe == 'semua') { $id_kelas = "NULL"; }

    $file_lampiran = null;
    if(isset($_FILES['file_lampiran']) && $_FILES['file_lampiran']['error'] == 0) {
        $ext = pathinfo($_FILES['file_lampiran']['name'], PATHINFO_EXTENSION);
        $file_lampiran = time() . '_' . rand(100,999) . '.' . $ext;
        move_uploaded_file($_FILES['file_lampiran']['tmp_name'], "../uploads/pengumuman/" . $file_lampiran);
    }

    if ($file_lampiran) {
        $sql = "INSERT INTO tb_pengumuman (judul, konten, kategori, id_pengguna, target_tipe, id_kelas, id_siswa, file_lampiran) 
                VALUES ('$judul', '$konten', '$kategori', '$id_pengguna', '$target_tipe', $id_kelas, $id_siswa, '$file_lampiran')";
    } else {
        $sql = "INSERT INTO tb_pengumuman (judul, konten, kategori, id_pengguna, target_tipe, id_kelas, id_siswa) 
                VALUES ('$judul', '$konten', '$kategori', '$id_pengguna', '$target_tipe', $id_kelas, $id_siswa)";
    }

    if (mysqli_query($koneksi, $sql)) {
        header("Location: pengumuman.php?status=success");
    } else {
        header("Location: tambah-pengumuman.php?status=error&msg=" . urlencode(mysqli_error($koneksi)));
    }
    exit;
}

elseif ($aksi == 'edit') {
    $id          = mysqli_real_escape_string($koneksi, $_POST['id_pengumuman'] ?? '');
    $judul       = mysqli_real_escape_string($koneksi, $_POST['judul']         ?? '');
    $konten      = mysqli_real_escape_string($koneksi, $_POST['konten']        ?? '');
    $kategori    = mysqli_real_escape_string($koneksi, $_POST['kategori']      ?? 'Informasi');
    $id_pengguna = mysqli_real_escape_string($koneksi, $_POST['id_pengguna']   ?? '');
    $target_tipe = mysqli_real_escape_string($koneksi, $_POST['target_tipe']   ?? 'semua');
    $id_kelas    = !empty($_POST['id_kelas']) ? "'" . mysqli_real_escape_string($koneksi, $_POST['id_kelas']) . "'" : "NULL";
    $id_siswa    = "NULL";
    if($target_tipe == 'semua') { $id_kelas = "NULL"; }

    $file_lampiran_sql = "";
    if(isset($_POST['hapus_lampiran']) && $_POST['hapus_lampiran'] == '1') {
        $q_old = mysqli_query($koneksi, "SELECT file_lampiran FROM tb_pengumuman WHERE id_pengumuman = '$id'");
        $old_data = mysqli_fetch_assoc($q_old);
        if($old_data && !empty($old_data['file_lampiran']) && file_exists("../uploads/pengumuman/" . $old_data['file_lampiran'])){
            unlink("../uploads/pengumuman/" . $old_data['file_lampiran']);
        }
        $file_lampiran_sql = ", file_lampiran = NULL";
    }

    if(isset($_FILES['file_lampiran']) && $_FILES['file_lampiran']['error'] == 0) {
        // Hapus berkas lama jika ada
        $q_old = mysqli_query($koneksi, "SELECT file_lampiran FROM tb_pengumuman WHERE id_pengumuman = '$id'");
        $old_data = mysqli_fetch_assoc($q_old);
        if($old_data && !empty($old_data['file_lampiran']) && file_exists("../uploads/pengumuman/" . $old_data['file_lampiran'])){
            unlink("../uploads/pengumuman/" . $old_data['file_lampiran']);
        }
        
        $ext = pathinfo($_FILES['file_lampiran']['name'], PATHINFO_EXTENSION);
        $file_lampiran = time() . '_' . rand(100,999) . '.' . $ext;
        move_uploaded_file($_FILES['file_lampiran']['tmp_name'], "../uploads/pengumuman/" . $file_lampiran);
        $file_lampiran_sql = ", file_lampiran = '$file_lampiran'";
    }

    $sql = "UPDATE tb_pengumuman SET 
                judul = '$judul', 
                konten = '$konten', 
                kategori = '$kategori', 
                id_pengguna = '$id_pengguna',
                target_tipe = '$target_tipe',
                id_kelas = $id_kelas,
                id_siswa = $id_siswa,
                is_revisi = 1,
                revisi_at = CURRENT_TIMESTAMP
                $file_lampiran_sql
            WHERE id_pengumuman = '$id'";

    if (mysqli_query($koneksi, $sql)) {
        header("Location: pengumuman.php?status=updated");
    } else {
        header("Location: edit-pengumuman.php?id=$id&status=error&msg=" . urlencode(mysqli_error($koneksi)));
    }
    exit;
}

elseif ($aksi == 'hapus') {
    $id  = mysqli_real_escape_string($koneksi, $_GET['id'] ?? '');

    // Hapus lampiran fisik terlebih dahulu
    $q_del = mysqli_query($koneksi, "SELECT file_lampiran FROM tb_pengumuman WHERE id_pengumuman = '$id'");
    $del_data = mysqli_fetch_assoc($q_del);
    if($del_data && !empty($del_data['file_lampiran']) && file_exists("../uploads/pengumuman/" . $del_data['file_lampiran'])){
        unlink("../uploads/pengumuman/" . $del_data['file_lampiran']);
    }

    $sql = "DELETE FROM tb_pengumuman WHERE id_pengumuman = '$id'";

    if (mysqli_query($koneksi, $sql)) {
        header("Location: pengumuman.php?status=deleted");
    } else {
        header("Location: pengumuman.php?status=error&msg=" . urlencode(mysqli_error($koneksi)));
    }
    exit;
}

header("Location: pengumuman.php");
exit;
