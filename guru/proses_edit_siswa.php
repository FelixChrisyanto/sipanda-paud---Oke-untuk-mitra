// Redirect Guru: Tidak diperbolehkan tambah/edit data master
header("Location: dashboard.php?msg=AksesDitolak");
exit();
include '../includes/koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id            = mysqli_real_escape_string($koneksi, $_POST['id']);
    $nama_siswa    = mysqli_real_escape_string($koneksi, $_POST['nama_siswa']);
    $nis           = mysqli_real_escape_string($koneksi, $_POST['nis']);
    $tanggal_lahir = mysqli_real_escape_string($koneksi, $_POST['tanggal_lahir']);
    $id_kelas      = mysqli_real_escape_string($koneksi, $_POST['id_kelas']);
    $nama_ortu     = mysqli_real_escape_string($koneksi, $_POST['nama_ortu']);
    $status        = mysqli_real_escape_string($koneksi, $_POST['status']);

    // Query Update
    $query = "UPDATE tb_siswa SET 
                nama_siswa = '$nama_siswa', 
                nis = '$nis', 
                tanggal_lahir = '$tanggal_lahir', 
                id_kelas = '$id_kelas', 
                nama_ortu = '$nama_ortu', 
                status = '$status' 
              WHERE id = '$id'";

    try {
        if (mysqli_query($koneksi, $query)) {
            echo "<script>
                    alert('Berhasil! Data siswa telah diperbarui.');
                    window.location.href = 'data-siswa.php';
                  </script>";
        } else {
            echo "<script>
                    alert('Gagal: " . mysqli_error($koneksi) . "');
                    window.history.back();
                  </script>";
        }
    } catch (mysqli_sql_exception $e) {
        if ($e->getCode() == 1062) {
            echo "<script>
                    alert('Gagal: NIS sudah digunakan oleh siswa lain!');
                    window.history.back();
                  </script>";
        } else {
            echo "<script>
                    alert('Kesalahan database: " . $e->getMessage() . "');
                    window.history.back();
                  </script>";
        }
    }
} else {
    echo "Akses ditolak!";
}
?>
