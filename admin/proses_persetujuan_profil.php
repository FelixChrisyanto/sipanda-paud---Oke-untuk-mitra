<?php
include '../includes/cek_login.php';
include '../includes/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id_pengajuan'])) {
    $id_pengajuan = mysqli_real_escape_string($koneksi, $_POST['id_pengajuan']);
    $aksi = $_POST['aksi'];
    
    // Fetch pengajuan data
    $q_pengajuan = "SELECT * FROM tb_pengajuan_profil WHERE id = '$id_pengajuan'";
    $res_pengajuan = mysqli_query($koneksi, $q_pengajuan);
    $data_p = mysqli_fetch_assoc($res_pengajuan);
    
    if (!$data_p) {
        die("Data pengajuan tidak ditemukan.");
    }
    
    $id_siswa = $data_p['id_siswa'];
    
    if ($aksi == 'setujui') {
        // 1. Update tb_siswa
        $nama_siswa = mysqli_real_escape_string($koneksi, $data_p['nama_siswa']);
        $tanggal_lahir = mysqli_real_escape_string($koneksi, $data_p['tanggal_lahir']);
        $nama_ortu = mysqli_real_escape_string($koneksi, $data_p['nama_ortu']);
        
        $sql_update = "UPDATE tb_siswa SET 
                       nama_siswa = '$nama_siswa',
                       tanggal_lahir = '$tanggal_lahir',
                       nama_ayah = '$nama_ortu'";
        
        // Handle Foto
        if (!empty($data_p['foto'])) {
            $new_foto = $data_p['foto'];
            
            // Hapus foto lama
            $q_old = mysqli_query($koneksi, "SELECT foto FROM tb_siswa WHERE id = '$id_siswa'");
            $old_siswa = mysqli_fetch_assoc($q_old);
            if ($old_siswa && !empty($old_siswa['foto']) && $old_siswa['foto'] != 'default.jpg') {
                @unlink("../img/siswa/" . $old_siswa['foto']);
            }
            
            $sql_update .= ", foto = '$new_foto'";
        }
        
        $sql_update .= " WHERE id = '$id_siswa'";
        
        if (mysqli_query($koneksi, $sql_update)) {
            // Update status pengajuan
            mysqli_query($koneksi, "UPDATE tb_pengajuan_profil SET status_pengajuan = 'Disetujui' WHERE id = '$id_pengajuan'");
            echo "<script>alert('Pengajuan berhasil disetujui dan data siswa telah diperbarui.'); window.location='pengajuan-profil.php';</script>";
        } else {
            echo "<script>alert('Gagal memperbarui data siswa.'); window.location='pengajuan-profil.php';</script>";
        }
        
    } elseif ($aksi == 'tolak') {
        $catatan = mysqli_real_escape_string($koneksi, $_POST['catatan_admin'] ?? '');
        
        // 1. Update status dan catatan
        mysqli_query($koneksi, "UPDATE tb_pengajuan_profil SET status_pengajuan = 'Ditolak', catatan_admin = '$catatan' WHERE id = '$id_pengajuan'");
        
        // 2. Hapus file foto yang diajukan jika ada
        if (!empty($data_p['foto'])) {
            @unlink("../img/siswa/" . $data_p['foto']);
        }
        
        echo "<script>alert('Pengajuan telah ditolak.'); window.location='pengajuan-profil.php';</script>";
    }
} else {
    header("Location: pengajuan-profil.php");
}
?>
