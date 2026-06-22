// Redirect Guru: Tidak diperbolehkan tambah/edit data master
header("Location: dashboard.php?msg=AksesDitolak");
exit();
include '../includes/cek_login.php';
include '../includes/koneksi.php';

$aksi = $_REQUEST['aksi'] ?? '';

// ============================================================
// TAMBAH / INSERT
// ============================================================
if ($aksi === 'tambah' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_kelas = mysqli_real_escape_string($koneksi, trim($_POST['nama_kelas'] ?? ''));
    $id_guru    = mysqli_real_escape_string($koneksi, $_POST['id_guru']    ?? '');

    if (!$nama_kelas) {
        header("Location: tambah-kelas.php?pesan=Nama+kelas+tidak+boleh+kosong.&tipe=error");
        exit;
    }

    $id_guru_sql = $id_guru ? "'$id_guru'" : "NULL";

    $query = "INSERT INTO tb_kelas (nama_kelas, id_guru) VALUES ('$nama_kelas', $id_guru_sql)";

    if (mysqli_query($koneksi, $query)) {
        header("Location: data-kelas.php?pesan=Kelas+berhasil+ditambahkan.&tipe=sukses");
    } else {
        header("Location: tambah-kelas.php?pesan=Gagal+menyimpan+kelas.&tipe=error");
    }
    exit;
}

// ============================================================
// EDIT / UPDATE
// ============================================================
if ($aksi === 'edit' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_kelas   = mysqli_real_escape_string($koneksi, $_POST['id_kelas']   ?? '');
    $nama_kelas = mysqli_real_escape_string($koneksi, trim($_POST['nama_kelas'] ?? ''));
    $id_guru    = mysqli_real_escape_string($koneksi, $_POST['id_guru']    ?? '');

    if (!$id_kelas || !$nama_kelas) {
        header("Location: edit-kelas.php?id=$id_kelas&pesan=Nama+kelas+tidak+boleh+kosong.&tipe=error");
        exit;
    }

    $id_guru_sql = $id_guru ? "'$id_guru'" : "NULL";

    $query = "UPDATE tb_kelas 
              SET nama_kelas = '$nama_kelas', id_guru = $id_guru_sql
              WHERE id_kelas = '$id_kelas'";

    if (mysqli_query($koneksi, $query)) {
        header("Location: data-kelas.php?pesan=Data+kelas+berhasil+diperbarui.&tipe=sukses");
    } else {
        header("Location: edit-kelas.php?id=$id_kelas&pesan=Gagal+memperbarui+data.&tipe=error");
    }
    exit;
}

// ============================================================
// HAPUS / DELETE
// ============================================================
if ($aksi === 'hapus') {
    $id = mysqli_real_escape_string($koneksi, $_GET['id'] ?? '');

    if (!$id) {
        header("Location: data-kelas.php?pesan=ID+kelas+tidak+valid.&tipe=error");
        exit;
    }

    // Cek apakah masih ada siswa terdaftar di kelas ini
    $cek = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tb_siswa WHERE id_kelas = '$id'");
    $row = mysqli_fetch_assoc($cek);
    if ($row['total'] > 0) {
        header("Location: data-kelas.php?pesan=Kelas+tidak+bisa+dihapus,+masih+ada+siswa+terdaftar.&tipe=error");
        exit;
    }

    if (mysqli_query($koneksi, "DELETE FROM tb_kelas WHERE id_kelas = '$id'")) {
        header("Location: data-kelas.php?pesan=Kelas+berhasil+dihapus.&tipe=sukses");
    } else {
        header("Location: data-kelas.php?pesan=Gagal+menghapus+kelas.&tipe=error");
    }
    exit;
}

// Jika akses tidak valid
header("Location: data-kelas.php");
exit;
