// Redirect Guru: Tidak diperbolehkan tambah/edit data master
header("Location: dashboard.php?msg=AksesDitolak");
exit();
include '../includes/koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Menangkap data dari form
    $nama_siswa    = mysqli_real_escape_string($koneksi, $_POST['nama_siswa']);
    $nis           = mysqli_real_escape_string($koneksi, $_POST['nis']);
    $tanggal_lahir = mysqli_real_escape_string($koneksi, $_POST['tanggal_lahir']);
    $id_kelas      = mysqli_real_escape_string($koneksi, $_POST['id_kelas']);
    $nama_ortu     = mysqli_real_escape_string($koneksi, $_POST['nama_ortu']);
    $status        = mysqli_real_escape_string($koneksi, $_POST['status']);

    // Query untuk menyimpan ke tabel tb_siswa
    $query = "INSERT INTO tb_siswa (nama_siswa, nis, tanggal_lahir, id_kelas, nama_ayah, status) 
              VALUES ('$nama_siswa', '$nis', '$tanggal_lahir', '$id_kelas', '$nama_ortu', '$status')";

    try {
        if (mysqli_query($koneksi, $query)) {
            echo "<script>
                    alert('Berhasil! Data siswa baru telah ditambahkan.');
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
                    alert('Gagal: NIS sudah terdaftar!');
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
