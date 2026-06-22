<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_sipanda_paud";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$sql = "ALTER TABLE tb_perkembangan ADD foto_dokumentasi VARCHAR(255) NULL AFTER catatan_umum;";
if (mysqli_query($conn, $sql)) {
    echo "Kolom berhasil ditambahkan.\n";
} else {
    echo "Error: " . mysqli_error($conn) . "\n";
}

$dir = "c:/laragon/www/SIPANDA/uploads/dokumentasi/";
if (!is_dir($dir)) {
    mkdir($dir, 0777, true);
    echo "Folder dibuat.\n";
} else {
    echo "Folder sudah ada.\n";
}

mysqli_close($conn);
?>
