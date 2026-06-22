<?php
include 'includes/koneksi.php';
$check = mysqli_query($koneksi, "SHOW COLUMNS FROM tb_rppm LIKE 'id_kelas'");
if (mysqli_num_rows($check) == 0) {
    echo "Adding id_kelas to tb_rppm...\n";
    if (mysqli_query($koneksi, "ALTER TABLE tb_rppm ADD COLUMN id_kelas INT(11) AFTER minggu")) {
        echo "Success migration.\n";
    } else {
        echo "Error: " . mysqli_error($koneksi) . "\n";
    }
} else {
    echo "id_kelas already exists in tb_rppm.\n";
}
?>
