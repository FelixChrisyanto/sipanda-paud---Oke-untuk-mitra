<?php
include 'includes/koneksi.php';
echo "--- Checking Parent Links for Twins (IDs 43, 65) ---\n";
$res = mysqli_query($koneksi, "SELECT * FROM tb_pengguna WHERE id_siswa IN (43, 65)");
while($row = mysqli_fetch_assoc($res)) {
    echo "ID: {$row['id']} | Nama: {$row['nama_lengkap']} | Email: {$row['email']} | Siswa ID: {$row['id_siswa']}\n";
}
?>
