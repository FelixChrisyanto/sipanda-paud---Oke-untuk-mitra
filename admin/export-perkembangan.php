<?php
include '../includes/cek_login.php';
include '../includes/koneksi.php';

// Ambil Filter
$bulan_ind = $_GET['bulan'] ?? '';
$id_kelas  = $_GET['id_kelas'] ?? '';

// Menentukan Nama File
$filename = "Catatan_Perkembangan_" . str_replace(' ', '_', $bulan_ind) . "_" . date('Ymd') . ".xls";

// Header untuk Download Excel
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=\"$filename\"");
header("Pragma: no-cache");
header("Expires: 0");

// Query Data Perkembangan
$query = "SELECT p.*, s.nama_siswa, k.nama_kelas 
          FROM tb_perkembangan p
          JOIN tb_siswa s ON p.id_siswa = s.id
          JOIN tb_kelas k ON s.id_kelas = k.id_kelas
          WHERE 1=1";

if ($bulan_ind) {
    $esc_bulan = mysqli_real_escape_string($koneksi, $bulan_ind);
    $query .= " AND p.bulan = '$esc_bulan'";
}
if ($id_kelas) {
    $esc_kelas = mysqli_real_escape_string($koneksi, $id_kelas);
    $query .= " AND s.id_kelas = '$esc_kelas'";
}

$query .= " ORDER BY k.nama_kelas ASC, s.nama_siswa ASC, p.minggu ASC";
$result = mysqli_query($koneksi, $query);
?>

<table border="1">
    <thead>
        <tr style="background-color: #f2f2f2; font-weight: bold;">
            <th>No</th>
            <th>Nama Siswa</th>
            <th>Kelas</th>
            <th>Bulan</th>
            <th>Minggu</th>
            <th>Catatan Anekdot / Narasi Rapot</th>
            <th>Tanggal Update</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        $no = 1;
        while($row = mysqli_fetch_assoc($result)): 
        ?>
        <tr>
            <td align="center"><?= $no++; ?></td>
            <td><?= $row['nama_siswa']; ?></td>
            <td><?= $row['nama_kelas']; ?></td>
            <td><?= $row['bulan']; ?></td>
            <td align="center"><?= $row['minggu'] ?: 'Bulanan'; ?></td>
            <td><?= nl2br($row['catatan_umum']); ?></td>
            <td><?= $row['updated_at']; ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
