<?php
include 'includes/koneksi.php';

echo "<h3>Isi tb_perkembangan:</h3>";
$res = mysqli_query($koneksi, "SELECT p.*, s.nama_siswa FROM tb_perkembangan p LEFT JOIN tb_siswa s ON p.id_siswa = s.id ORDER BY p.id_siswa, p.bulan, p.minggu");
echo "<table border='1' cellpadding='5'><tr><th>ID Kolom</th><th>Nama Siswa</th><th>Bulan</th><th>Minggu</th><th>Catatan (50 char)</th></tr>";
while ($row = mysqli_fetch_assoc($res)) {
    // Get all column names dynamically to find PK name
    $cols = implode(', ', array_keys($row));
    echo "<tr>";
    echo "<td>" . htmlspecialchars($cols) . "</td>";
    echo "<td>" . htmlspecialchars($row['nama_siswa'] ?? '-') . "</td>";
    echo "<td>" . htmlspecialchars($row['bulan'] ?? '-') . "</td>";
    echo "<td>" . ($row['minggu'] === null ? 'NULL' : htmlspecialchars($row['minggu'])) . "</td>";
    echo "<td>" . htmlspecialchars(substr($row['catatan_umum'] ?? '', 0, 50)) . "</td>";
    echo "</tr>";
}
echo "</table>";
?>
