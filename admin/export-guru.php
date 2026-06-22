<?php
include '../includes/cek_login.php';
include '../includes/koneksi.php';

// Menentukan Nama File
$filename = "Data_Guru_SIPANDA_" . date('Y-m-d') . ".xls";

// Header untuk Download Excel
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=\"$filename\"");
header("Pragma: no-cache");
header("Expires: 0");

// Ambil Data Guru - GROUP_CONCAT untuk menangani guru dengan >1 kelas
// Kolom disebutkan eksplisit agar kompatibel dengan ONLY_FULL_GROUP_BY
$query = "SELECT g.id_user, g.nama_guru, g.email_guru, g.nuptk, g.gelar, g.no_telp, g.alamat, g.status,
          GROUP_CONCAT(k.nama_kelas SEPARATOR ', ') as nama_kelas
          FROM tb_guru g
          LEFT JOIN tb_kelas k ON g.id_user = k.id_guru
          GROUP BY g.id_user, g.nama_guru, g.email_guru, g.nuptk, g.gelar, g.no_telp, g.alamat, g.status
          ORDER BY g.nama_guru ASC";
$result = mysqli_query($koneksi, $query);
?>

<table border="1">
    <thead>
        <tr style="background-color: #f2f2f2; font-weight: bold;">
            <th>No</th>
            <th>Nama Guru</th>
            <th>Gelar</th>
            <th>NUPTK</th>
            <th>Email</th>
            <th>No Telepon</th>
            <th>Alamat</th>
            <th>Kelas Diampu</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        $no = 1;
        while($row = mysqli_fetch_assoc($result)): 
        ?>
        <tr>
            <td align="center"><?= $no++; ?></td>
            <td><?= $row['nama_guru']; ?></td>
            <td><?= $row['gelar'] ?: '-'; ?></td>
            <td style="mso-number-format:'\@';"><?= $row['nuptk'] ?: '-'; ?></td>
            <td><?= $row['email_guru']; ?></td>
            <td style="mso-number-format:'\@';"><?= $row['no_telp'] ?: '-'; ?></td>
            <td><?= $row['alamat'] ?: '-'; ?></td>
            <td><?= $row['nama_kelas'] ?: 'Belum ada kelas'; ?></td>
            <td><?= $row['status'] ?: 'Aktif'; ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
