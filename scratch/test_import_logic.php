<?php
include 'includes/koneksi.php';

// Prepare a mock CSV content
$csvContent = "NIS,Nama Siswa,Nama Panggilan,Jenis Kelamin,Tempat Lahir,Tanggal Lahir,Nama Kelas,Nama Ayah,Strata Ayah,Pekerjaan Ayah,No Telp Ayah,Nama Ibu,Strata Ibu,Pekerjaan Ibu,No Telp Ibu,Alamat,Status\n";
$csvContent .= "TEST001,Murid Test,Tester,Laki-laki,Malang,2020-01-01,Kelas A1,Ayah Test,S1,Kerja,0812,Ibu Test,S1,Kerja,0812,Alamat,Aktif\n";

$tempFile = 'scratch/test_import.csv';
file_put_contents($tempFile, $csvContent);

// Test parsing logic
$handle = fopen($tempFile, "r");
$header = fgetcsv($handle, 1000, ",");
print_r($header);

$data = fgetcsv($handle, 1000, ",");
if ($data) {
    echo "Row 1 parsed: " . $data[1] . " (Class: " . $data[6] . ")\n";
    
    // Check if class exists
    $className = $data[6];
    $q = mysqli_query($koneksi, "SELECT id_kelas FROM tb_kelas WHERE nama_kelas LIKE '%$className%'");
    $rk = mysqli_fetch_assoc($q);
    if ($rk) {
        echo "Class found: " . $rk['id_kelas'] . "\n";
    } else {
        echo "Class NOT found for: $className\n";
    }
} else {
    echo "Failed to parse data row.\n";
}

fclose($handle);
unlink($tempFile);
