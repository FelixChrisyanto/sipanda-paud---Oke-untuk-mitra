<?php
include 'includes/koneksi.php';
echo "--- Checking for Duplicate Emails ---\n";
$res = mysqli_query($koneksi, "SELECT email, COUNT(*) as count FROM tb_pengguna GROUP BY email HAVING count > 1");
while($row = mysqli_fetch_assoc($res)) {
    echo "Email: {$row['email']} | Count: {$row['count']}\n";
    $email = $row['email'];
    $res2 = mysqli_query($koneksi, "SELECT p.*, s.nama_siswa FROM tb_pengguna p LEFT JOIN tb_siswa s ON p.id_siswa = s.id WHERE p.email = '$email'");
    while($row2 = mysqli_fetch_assoc($res2)) {
        echo "  - ID: {$row2['id']} | Nama: {$row2['nama_lengkap']} | Siswa: {$row2['nama_siswa']}\n";
    }
}
?>
