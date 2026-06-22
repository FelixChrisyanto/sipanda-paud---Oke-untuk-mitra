<?php
include 'includes/koneksi.php';
$res = mysqli_query($koneksi, "SELECT * FROM tb_pengguna LIMIT 10");
while($row = mysqli_fetch_assoc($res)) {
    echo "ID: " . $row['id_pengguna'] . " - Role: " . $row['role'] . " - Email: " . $row['email'] . " - Pwd: [" . ($row['password'] ?? 'NULL') . "]<br>";
}
?>
