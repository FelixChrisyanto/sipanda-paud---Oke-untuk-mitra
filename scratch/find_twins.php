<?php
include 'includes/koneksi.php';
echo "--- Searching for Twins by Birth Date and Mother ---\n";
$res = mysqli_query($koneksi, "SELECT tanggal_lahir, nama_ibu, COUNT(*) as count FROM tb_siswa GROUP BY tanggal_lahir, nama_ibu HAVING count > 1");
while($row = mysqli_fetch_assoc($res)) {
    echo "Date: {$row['tanggal_lahir']} | Mother: {$row['nama_ibu']} | Count: {$row['count']}\n";
    $date = $row['tanggal_lahir'];
    $mother = mysqli_real_escape_string($koneksi, $row['nama_ibu']);
    $res2 = mysqli_query($koneksi, "SELECT * FROM tb_siswa WHERE tanggal_lahir = '$date' AND nama_ibu = '$mother'");
    while($row2 = mysqli_fetch_assoc($res2)) {
        echo "  - ID: {$row2['id']} | Nama: {$row2['nama_siswa']} | NIS: {$row2['nis']}\n";
    }
}
?>
