<?php
// proses_tambah_siswa.php
include '../includes/cek_login.php';
include '../includes/koneksi.php';
include '../includes/validasi_tanggal.php';

// Validasi tanggal lahir tidak boleh di masa depan
if (isset($_POST['tanggal_lahir'])) {
    stopIfFutureDate($_POST['tanggal_lahir'], 'Tanggal Lahir');
}


// Aktifkan error reporting untuk mysqli agar exception bisa ditangkap
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        // Menangkap data dari form
        $nama_siswa    = mysqli_real_escape_string($koneksi, $_POST['nama_siswa']);
        $nama_panggilan = mysqli_real_escape_string($koneksi, $_POST['nama_panggilan']);
        $nis           = mysqli_real_escape_string($koneksi, $_POST['nis']);
        $jenis_kelamin = mysqli_real_escape_string($koneksi, $_POST['jenis_kelamin']);
        $tempat_lahir  = mysqli_real_escape_string($koneksi, $_POST['tempat_lahir']);
        $tanggal_lahir = mysqli_real_escape_string($koneksi, $_POST['tanggal_lahir']);
        $id_kelas      = mysqli_real_escape_string($koneksi, $_POST['id_kelas']);
        $id_ta         = mysqli_real_escape_string($koneksi, $_POST['id_tahun_ajaran']);
        
        // Get string value of TA for legacy compatibility
        $q_ta_str = mysqli_query($koneksi, "SELECT tahun_ajaran FROM tb_tahun_ajaran WHERE id_tahun_ajaran = '$id_ta'");
        $r_ta_str = mysqli_fetch_assoc($q_ta_str);
        $tahun_ajaran = $r_ta_str['tahun_ajaran'] ?? '';

        $nama_ayah     = mysqli_real_escape_string($koneksi, $_POST['nama_ayah']);
        $strata_ayah   = mysqli_real_escape_string($koneksi, $_POST['strata_ayah']);
        $pekerjaan_ayah = mysqli_real_escape_string($koneksi, $_POST['pekerjaan_ayah']);
        $no_telp_ayah  = mysqli_real_escape_string($koneksi, $_POST['no_telp_ayah']);
        $nama_ibu      = mysqli_real_escape_string($koneksi, $_POST['nama_ibu']);
        $strata_ibu    = mysqli_real_escape_string($koneksi, $_POST['strata_ibu']);
        $pekerjaan_ibu = mysqli_real_escape_string($koneksi, $_POST['pekerjaan_ibu']);
        $no_telp_ibu   = mysqli_real_escape_string($koneksi, $_POST['no_telp_ibu']);
        $alamat        = mysqli_real_escape_string($koneksi, $_POST['alamat']);
        $status        = mysqli_real_escape_string($koneksi, $_POST['status']);

        // Validasi panjang NIS
        if (strlen($nis) > 7) {
            echo "<script>
                    alert('Gagal: NIS tidak boleh lebih dari 7 angka!');
                    window.history.back();
                  </script>";
            exit;
        }

        // Query untuk menyimpan ke tabel tb_siswa
        $query = "INSERT INTO tb_siswa (nama_siswa, nama_panggilan, nis, jenis_kelamin, tempat_lahir, tanggal_lahir, id_kelas, id_tahun_ajaran, tahun_ajaran, nama_ayah, strata_ayah, pekerjaan_ayah, no_telp_ayah, nama_ibu, strata_ibu, pekerjaan_ibu, no_telp_ibu, alamat, status) 
                  VALUES ('$nama_siswa', '$nama_panggilan', '$nis', '$jenis_kelamin', '$tempat_lahir', '$tanggal_lahir', '$id_kelas', '$id_ta', '$tahun_ajaran', '$nama_ayah', '$strata_ayah', '$pekerjaan_ayah', '$no_telp_ayah', '$nama_ibu', '$strata_ibu', '$pekerjaan_ibu', '$no_telp_ibu', '$alamat', '$status')";

        if (mysqli_query($koneksi, $query)) {
            echo "<script>
                    alert('Berhasil! Data siswa baru telah ditambahkan.');
                    window.location.href = 'data-siswa.php';
                  </script>";
        } else {
            // Backup jika exception tidak dilempar
            $error_msg = addslashes(mysqli_error($koneksi));
            echo "<script>
                    alert('Gagal: $error_msg');
                    window.history.back();
                  </script>";
        }
    } catch (mysqli_sql_exception $e) {
        $error_code = $e->getCode();
        $error_msg = addslashes($e->getMessage());
        
        if ($error_code == 1062) {
            echo "<script>
                    alert('Gagal: NIS sudah terdaftar!');
                    window.history.back();
                  </script>";
        } else {
            echo "<script>
                    alert('Kesalahan database: $error_msg');
                    window.history.back();
                  </script>";
        }
    } catch (Exception $e) {
        $error_msg = addslashes($e->getMessage());
        echo "<script>
                alert('Terjadi kesalahan sistem: $error_msg');
                window.history.back();
              </script>";
    }
} else {
    echo "Akses ditolak!";
}
?>
