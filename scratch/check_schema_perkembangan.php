<?php
include '../includes/koneksi.php';
$res = mysqli_query($koneksi, "DESCRIBE tb_perkembangan");
while($row = mysqli_fetch_assoc($res)) {
    print_r($row);
}
$res = mysqli_query($koneksi, "SHOW INDEX FROM tb_perkembangan");
while($row = mysqli_fetch_assoc($res)) {
    print_r($row);
}
?>
