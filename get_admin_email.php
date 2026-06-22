<?php
include 'includes/koneksi.php';
$res = mysqli_query($koneksi, "SELECT email FROM tb_pengguna WHERE id = 1");
if ($r = mysqli_fetch_assoc($res)) {
    echo "Admin Email: " . $r['email'];
} else {
    echo "Admin not found.";
}
?>
