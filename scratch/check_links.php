<?php
include 'includes/koneksi.php';
echo "--- Data Wali Murid (Role Ortu) ---\n";
$res = mysqli_query($koneksi, "SELECT id, nama_lengkap, email, id_siswa, role FROM tb_pengguna WHERE role = 'ortu'");
while($row = mysqli_fetch_assoc($res)) {
    $id_siswa = $row['id_siswa'];
    $nama_siswa = "BELUM DITAUTKAN";
    if($id_siswa) {
        $res_s = mysqli_query($koneksi, "SELECT nama_siswa FROM tb_siswa WHERE id = '$id_siswa'");
        $row_s = mysqli_fetch_assoc($res_s);
        $nama_siswa = $row_s ? $row_s['nama_siswa'] : "SISWA TIDAK DITEMUKAN ($id_siswa)";
    }
    echo "ID: {$row['id']} | Nama: {$row['nama_lengkap']} | Email: {$row['email']} | Siswa: $nama_siswa (ID: $id_siswa)\n";
}
?>
