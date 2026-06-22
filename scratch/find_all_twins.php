<?php
include 'includes/koneksi.php';
echo "--- Grouping Students by Parent Name and Birthday ---\n";
$res = mysqli_query($koneksi, "SELECT nama_ayah, nama_ibu, tanggal_lahir, COUNT(*) as count FROM tb_siswa GROUP BY nama_ayah, nama_ibu, tanggal_lahir HAVING count > 1");
while($row = mysqli_fetch_assoc($res)) {
    echo "Father: {$row['nama_ayah']} | Mother: {$row['nama_ibu']} | Date: {$row['tanggal_lahir']} | Count: {$row['count']}\n";
    $mother = mysqli_real_escape_string($koneksi, $row['nama_ibu']);
    $res2 = mysqli_query($koneksi, "SELECT * FROM tb_siswa WHERE nama_ibu = '$mother'");
    while($row2 = mysqli_fetch_assoc($res2)) {
        echo "  - ID: {$row2['id']} | Nama: {$row2['nama_siswa']} | NIS: {$row2['nis']}\n";
    }
}
?>
