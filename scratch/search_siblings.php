<?php
include 'includes/koneksi.php';
echo "--- Searching for Siblings (Father: Ghufron Abdul Azis) ---\n";
$res = mysqli_query($koneksi, "SELECT * FROM tb_siswa WHERE nama_ayah LIKE '%Ghufron%'");
while($row = mysqli_fetch_assoc($res)) {
    echo "ID: {$row['id']} | Nama: {$row['nama_siswa']} | NIS: {$row['nis']}\n";
}
?>
