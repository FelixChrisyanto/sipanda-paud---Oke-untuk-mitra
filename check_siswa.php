<?php
include 'includes/koneksi.php';
$res = mysqli_query($koneksi, "DESC tb_siswa");
while($row = mysqli_fetch_assoc($res)) {
    echo $row['Field'] . " - " . $row['Type'] . "\n";
}
?>
