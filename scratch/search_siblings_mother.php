<?php
include 'includes/koneksi.php';
echo "--- Searching for Siblings (Mother: Rizky Fitri Fauzia) ---\n";
$res = mysqli_query($koneksi, "SELECT * FROM tb_siswa WHERE nama_ibu LIKE '%Rizky%'");
while($row = mysqli_fetch_assoc($res)) {
    echo "ID: {$row['id']} | Nama: {$row['nama_siswa']} | NIS: {$row['nis']} | Ibu: {$row['nama_ibu']}\n";
}
?>
