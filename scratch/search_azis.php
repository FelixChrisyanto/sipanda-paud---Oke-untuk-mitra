<?php
include 'includes/koneksi.php';
echo "--- Searching for 'Azis' in tb_siswa ---\n";
$res = mysqli_query($koneksi, "SELECT id, nama_siswa FROM tb_siswa WHERE nama_siswa LIKE '%Azis%'");
while($row = mysqli_fetch_assoc($res)) {
    echo "ID: {$row['id']} | Nama: {$row['nama_siswa']}\n";
}
?>
