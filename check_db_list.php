<?php
include 'includes/koneksi.php';
$res = mysqli_query($koneksi, "SHOW DATABASES");
while($r = mysqli_fetch_row($res)) {
    echo $r[0] . "<br>";
}
echo "<hr>Current DB: ";
$res = mysqli_query($koneksi, "SELECT DATABASE()");
$row = mysqli_fetch_row($res);
echo $row[0];
?>
