<?php
include 'includes/koneksi.php';

$tables = ['tb_siswa', 'tb_tahun_ajaran'];
foreach ($tables as $table) {
    echo "--- $table ---\n";
    $res = mysqli_query($koneksi, "DESCRIBE $table");
    if ($res) {
        while ($row = mysqli_fetch_assoc($res)) {
            print_r($row);
        }
    } else {
        echo "Table $table does not exist or error: " . mysqli_error($koneksi) . "\n";
    }
}
?>
