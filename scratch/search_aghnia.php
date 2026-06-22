<?php
include 'includes/koneksi.php';
echo "--- Searching for 'Aghnia' ---\n";
$res = mysqli_query($koneksi, "SELECT * FROM tb_siswa WHERE nama_siswa LIKE '%Aghnia%'");
while($row = mysqli_fetch_assoc($res)) {
    print_r($row);
}
?>
