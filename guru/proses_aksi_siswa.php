// Redirect Guru: Tidak diperbolehkan tambah/edit data master
header("Location: dashboard.php?msg=AksesDitolak");
exit();
include '../includes/koneksi.php';

if (isset($_GET['aksi']) && isset($_GET['id'])) {
    $aksi = $_GET['aksi'];
    $id = mysqli_real_escape_string($koneksi, $_GET['id']);

    if ($aksi == 'hapus') {
        $query = "DELETE FROM tb_siswa WHERE id = '$id'";
        if (mysqli_query($koneksi, $query)) {
            echo "<script>
                    alert('Berhasil! Data siswa telah dihapus.');
                    window.location.href = 'data-siswa.php';
                  </script>";
        } else {
            echo "<script>
                    alert('Gagal menghapus: " . mysqli_error($koneksi) . "');
                    window.history.back();
                  </script>";
        }
    }
} else {
    echo "Akses ditolak!";
}
?>
