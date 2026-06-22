<?php
include '../includes/koneksi.php';

$aksi = isset($_GET['aksi']) ? $_GET['aksi'] : '';

if($aksi == 'edit_integrasi') {
    $id_user = mysqli_real_escape_string($koneksi, $_POST['id_user']);
    $nama    = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $email   = mysqli_real_escape_string($koneksi, $_POST['email']);
    $nuptk   = mysqli_real_escape_string($koneksi, $_POST['nuptk']);
    $gelar   = mysqli_real_escape_string($koneksi, $_POST['gelar']);
    $telp    = mysqli_real_escape_string($koneksi, $_POST['no_telp']);
    $alamat  = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $status  = mysqli_real_escape_string($koneksi, $_POST['status']);

    // Validasi panjang NUPTK
    if (strlen($nuptk) > 16) {
        echo "<script>
                alert('Gagal: NUPTK tidak boleh lebih dari 16 angka!');
                window.history.back();
              </script>";
        exit;
    }

    // Update ke DUA TABEL sekaligus (Sinkronisasi)
    // 1. Update Akun Login (tb_pengguna) - Hanya Nama & Email
    $sql_user = "UPDATE tb_pengguna SET 
                 nama_lengkap = '$nama', 
                 email = '$email'
                 WHERE id = '$id_user' AND role = 'guru'";
    mysqli_query($koneksi, $sql_user);

    // 2. Update Master Data Guru (tb_guru)
    $sql_master = "UPDATE tb_guru SET 
                   nama_guru = '$nama', 
                   email_guru = '$email',
                   nuptk = '$nuptk',
                   gelar = '$gelar',
                   no_telp = '$telp',
                   alamat = '$alamat',
                   status = '$status'
                   WHERE id_user = '$id_user'";
    
    if(mysqli_query($koneksi, $sql_master)) {
        header("Location: data-guru.php?status=sukses_update");
    } else {
        echo "Gagal: " . mysqli_error($koneksi);
    }
}

elseif($aksi == 'tambah') {
    $nama_guru = mysqli_real_escape_string($koneksi, $_POST['nama_guru']);
    $nuptk     = mysqli_real_escape_string($koneksi, $_POST['nuptk']);
    $email     = mysqli_real_escape_string($koneksi, $_POST['email']);
    $no_telp   = mysqli_real_escape_string($koneksi, $_POST['no_telp']);
    $status    = mysqli_real_escape_string($koneksi, $_POST['status']);
    $alamat    = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $password  = "123456"; // Default password

    // 1. Insert ke tb_pengguna
    $sql_user = "INSERT INTO tb_pengguna (nama_lengkap, email, password, role, status_akun) 
                 VALUES ('$nama_guru', '$email', '$password', 'guru', 'active')";
    
    if(mysqli_query($koneksi, $sql_user)) {
        $id_user = mysqli_insert_id($koneksi);
        
        // 2. Insert ke tb_guru
        $sql_guru = "INSERT INTO tb_guru (id_user, nama_guru, email_guru, nuptk, no_telp, alamat, status) 
                     VALUES ('$id_user', '$nama_guru', '$email', '$nuptk', '$no_telp', '$alamat', '$status')";
        
        if(mysqli_query($koneksi, $sql_guru)) {
            header("Location: data-guru.php?status=sukses_tambah");
        } else {
            echo "Gagal tb_guru: " . mysqli_error($koneksi);
        }
    } else {
        echo "Gagal tb_pengguna: " . mysqli_error($koneksi);
    }
}

elseif($aksi == 'hapus') {
    $id = mysqli_real_escape_string($koneksi, $_GET['id']);

    // Hapus Akun (Otomatis cascade ke tb_guru karena FK ON DELETE CASCADE)
    $query = "DELETE FROM tb_pengguna WHERE id = '$id'";
    if(mysqli_query($koneksi, $query)) {
        // Set id_guru di tb_kelas menjadi NULL jika guru dihapus
        mysqli_query($koneksi, "UPDATE tb_kelas SET id_guru = NULL WHERE id_guru = '$id'");
        header("Location: data-guru.php?status=sukses_hapus");
    } else {
        echo "Gagal: " . mysqli_error($koneksi);
    }
}
?>
