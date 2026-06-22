<?php
include 'includes/koneksi.php';
echo "--- ALL Parent-Student Links ---\n";
$res = mysqli_query($koneksi, "SELECT p.id, p.nama_lengkap, p.email, p.id_siswa, s.nama_siswa FROM tb_pengguna p LEFT JOIN tb_siswa s ON p.id_siswa = s.id WHERE p.role = 'ortu'");
while($row = mysqli_fetch_assoc($res)) {
    echo "User ID: {$row['id']} | Email: {$row['email']} | Student: {$row['nama_siswa']} (ID: {$row['id_siswa']})\n";
}
?>
