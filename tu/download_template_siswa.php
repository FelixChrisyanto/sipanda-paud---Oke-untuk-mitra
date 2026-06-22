<?php
include '../includes/cek_login.php';

// Headers for the CSV file
$headers = [
    'NIS', 
    'Nama Siswa', 
    'Nama Panggilan', 
    'Jenis Kelamin', 
    'Tempat Lahir', 
    'Tanggal Lahir', 
    'Nama Kelas', 
    'Nama Ayah', 
    'Strata Ayah', 
    'Pekerjaan Ayah', 
    'No Telp Ayah', 
    'Nama Ibu', 
    'Strata Ibu', 
    'Pekerjaan Ibu', 
    'No Telp Ibu', 
    'Alamat', 
    'Status'
];

// Sample data row
$sample = [
    '260001',
    'Budi Santoso',
    'Budi',
    'Laki-laki',
    'Malang',
    '2020-12-31',
    'Kelas A1',
    'Slamet',
    'S1',
    'Wiraswasta',
    '08123456789',
    'Siti',
    'SMA',
    'Ibu Rumah Tangga',
    '08123456780',
    'Jl. Mawar No. 12, Malang',
    'Aktif'
];

// Set headers for download
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=Template_Import_Siswa.csv');

// Create file pointer
$output = fopen('php://output', 'w');

// Write headers
fputcsv($output, $headers);

// Write sample data
fputcsv($output, $sample);

fclose($output);
exit;
