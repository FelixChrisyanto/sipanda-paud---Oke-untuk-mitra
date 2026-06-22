<?php
include 'includes/koneksi.php';

$res = mysqli_query($koneksi, "SHOW COLUMNS FROM tb_guru");
if ($res) {
    echo "Columns in tb_guru:\n";
    while ($row = mysqli_fetch_assoc($res)) {
        echo "- " . $row['Field'] . " (" . $row['Type'] . ")\n";
    }
} else {
    echo "Error: " . mysqli_error($koneksi);
}
?>
