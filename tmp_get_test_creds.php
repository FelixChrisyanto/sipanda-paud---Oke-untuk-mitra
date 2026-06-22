<?php
include 'includes/koneksi.php';
$res = mysqli_query($koneksi, "SELECT email, password, role FROM tb_pengguna WHERE role IN ('guru', 'kepsek') LIMIT 5");
while($row = mysqli_fetch_assoc($res)) {
    echo "Role: " . $row['role'] . " - Email: " . $row['email'] . " - Pwd: " . $row['password'] . "<br>";
}
?>
