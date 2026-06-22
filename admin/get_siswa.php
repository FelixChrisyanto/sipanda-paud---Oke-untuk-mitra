<?php
include '../includes/koneksi.php';
$id_kelas = mysqli_real_escape_string($koneksi, $_GET['id_kelas'] ?? '');
$res = mysqli_query($koneksi, "SELECT id_siswa, nama_siswa FROM tb_siswa WHERE id_kelas = '$id_kelas' ORDER BY nama_siswa ASC");
$data = [];
while($row = mysqli_fetch_assoc($res)) {
    $data[] = $row;
}
header('Content-Type: application/json');
echo json_encode($data);
?>
