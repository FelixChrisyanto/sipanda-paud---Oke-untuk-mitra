<?php
include 'includes/koneksi.php';
echo "--- tb_pengguna ---\n";
$res = mysqli_query($koneksi, 'DESCRIBE tb_pengguna');
while($row = mysqli_fetch_assoc($res)) {
    echo $row['Field'] . ' (' . $row['Type'] . ")\n";
}
echo "\n--- tb_siswa ---\n";
$res = mysqli_query($koneksi, 'DESCRIBE tb_siswa');
while($row = mysqli_fetch_assoc($res)) {
    echo $row['Field'] . ' (' . $row['Type'] . ")\n";
}
echo "\n--- Data Wali Murid ---\n";
$res = mysqli_query($koneksi, "SELECT id, nama_lengkap, email, id_siswa, role FROM tb_pengguna WHERE role = 'ortu'");
while($row = mysqli_fetch_assoc($res)) {
    print_r($row);
}
echo "\n--- Data Siswa ---\n";
$res = mysqli_query($koneksi, "SELECT id, nama_siswa, nis FROM tb_siswa");
while($row = mysqli_fetch_assoc($res)) {
    print_r($row);
}
?>
