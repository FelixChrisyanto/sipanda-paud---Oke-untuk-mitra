<?php
include 'includes/koneksi.php';
echo "--- Grouping Students by Parent Phone Number ---\n";
$res = mysqli_query($koneksi, "SELECT no_telp_ibu, COUNT(*) as count FROM tb_siswa WHERE no_telp_ibu != '' GROUP BY no_telp_ibu HAVING count > 1");
while($row = mysqli_fetch_assoc($res)) {
    echo "Phone: {$row['no_telp_ibu']} | Count: {$row['count']}\n";
    $phone = mysqli_real_escape_string($koneksi, $row['no_telp_ibu']);
    $res2 = mysqli_query($koneksi, "SELECT * FROM tb_siswa WHERE no_telp_ibu = '$phone'");
    while($row2 = mysqli_fetch_assoc($res2)) {
        echo "  - ID: {$row2['id']} | Nama: {$row2['nama_siswa']} | NIS: {$row2['nis']}\n";
    }
}
?>
