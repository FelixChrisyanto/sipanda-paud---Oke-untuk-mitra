<?php
include 'includes/koneksi.php';
$res = mysqli_query($koneksi, "DESCRIBE tb_pengumuman");
if ($res) {
    echo "Columns in tb_pengumuman:\n";
    while($row = mysqli_fetch_assoc($res)) {
        echo $row['Field'] . " (" . $row['Type'] . ")\n";
    }
} else {
    echo "Error: " . mysqli_error($koneksi);
}
?>
