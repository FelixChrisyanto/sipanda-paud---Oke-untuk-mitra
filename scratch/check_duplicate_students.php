<?php
include 'includes/koneksi.php';
echo "--- Checking for Duplicate Students by Name ---\n";
$res = mysqli_query($koneksi, "SELECT nama_siswa, COUNT(*) as count FROM tb_siswa GROUP BY nama_siswa HAVING count > 1");
while($row = mysqli_fetch_assoc($res)) {
    echo "Nama: {$row['nama_siswa']} | Count: {$row['count']}\n";
}
?>
