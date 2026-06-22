<?php
include '../includes/cek_login.php';
include '../includes/koneksi.php';

// Menentukan Nama File
$filename = "Data_Siswa_SIPANDA_" . date('Y-m-d') . ".xls";

// Header untuk Download Excel
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=\"$filename\"");
header("Pragma: no-cache");
header("Expires: 0");

// Ambil Data Siswa
$query = "SELECT s.*, k.nama_kelas, ta.tahun_ajaran as ta_name
          FROM tb_siswa s 
          LEFT JOIN tb_kelas k ON s.id_kelas = k.id_kelas 
          LEFT JOIN tb_tahun_ajaran ta ON s.id_tahun_ajaran = ta.id_tahun_ajaran
          ORDER BY k.nama_kelas ASC, s.nama_siswa ASC";
$result = mysqli_query($koneksi, $query);
?>

<table border="1">
    <thead>
        <tr style="background-color: #f2f2f2; font-weight: bold;">
            <th>No</th>
            <th>No Induk (NIS)</th>
            <th>Nama Siswa</th>
            <th>Nama Panggilan</th>
            <th>Jenis Kelamin</th>
            <th>Tempat Lahir</th>
            <th>Tanggal Lahir</th>
            <th>Nama Ayah</th>
            <th>Strata Ayah</th>
            <th>Pekerjaan Ayah</th>
            <th>Nama Ibu</th>
            <th>Strata Ibu</th>
            <th>Pekerjaan Ibu</th>
            <th>Alamat</th>
            <th>No Telp Ayah</th>
            <th>No Telp Ibu</th>
            <th>Kelas</th>
            <th>Tahun Ajaran</th>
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
            <td style="mso-number-format:'\@';"><?= $row['nis']; ?></td>
            <td><?= $row['nama_siswa']; ?></td>
            <td><?= $row['nama_panggilan']; ?></td>
            <td><?= $row['jenis_kelamin']; ?></td>
            <td><?= $row['tempat_lahir']; ?></td>
            <td><?= $row['tanggal_lahir']; ?></td>
            <td><?= $row['nama_ayah']; ?></td>
            <td><?= $row['strata_ayah']; ?></td>
            <td><?= $row['pekerjaan_ayah']; ?></td>
            <td><?= $row['nama_ibu']; ?></td>
            <td><?= $row['strata_ibu']; ?></td>
            <td><?= $row['pekerjaan_ibu']; ?></td>
            <td><?= $row['alamat']; ?></td>
            <td><?= $row['no_telp_ayah']; ?></td>
            <td><?= $row['no_telp_ibu']; ?></td>
            <td><?= $row['nama_kelas'] ?: 'Belum ada kelas'; ?></td>
            <td><?= $row['ta_name'] ?: ($row['tahun_ajaran'] ?: '-'); ?></td>
            <td><?= $row['status']; ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
