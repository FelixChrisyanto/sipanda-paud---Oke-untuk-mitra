<?php
include 'includes/koneksi.php';
$res = mysqli_query($koneksi, "SHOW TABLES");
while ($row = mysqli_fetch_row($res)) {
    echo $row[0] . "\n";
}
?>
