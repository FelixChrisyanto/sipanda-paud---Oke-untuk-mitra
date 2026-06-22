<?php
include 'includes/koneksi.php';
$res = mysqli_query($koneksi, "DESCRIBE tb_kelas");
while($r = mysqli_fetch_assoc($res)) {
    echo $r['Field'] . " - " . $r['Type'] . "<br>";
}
echo "<hr>";
$res = mysqli_query($koneksi, "DESCRIBE tb_guru");
if ($res) {
    while($r = mysqli_fetch_assoc($res)) {
        echo $r['Field'] . " - " . $r['Type'] . "<br>";
    }
} else {
    echo "tb_guru not found or error: " . mysqli_error($koneksi);
}
?>
