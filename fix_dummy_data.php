<?php
include 'includes/koneksi.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>SIPANDA Dummy Data Fix</h2>";

// 1. Data Mapping
$classes = [
    'KB Melati' => ['id' => 10, 'gid_p' => 23], 
    'KB Mawar' => ['id' => 9, 'gid_p' => 20],  
    'kelas Teratai' => ['id' => 12, 'gid_p' => 19] 
];

$students = [
    23 => 'Alveena Shezan Tavisha Septiaji',
    10 => 'Fahrisya Maryam Azzahra',
    9  => 'Faiha Aisha Nafisa',
    25 => 'Alanna Gumaisha Alyoona'
];

// 2. RPPM & Agenda
$weeks = [2, 3];
foreach ($classes as $cname => $info) {
    $kid = $info['id'];
    $gid_p = $info['gid_p'];

    foreach ($weeks as $w) {
        $status = ($w == 2) ? 'disetujui' : 'revisi';
        $catatan = ($w == 3) ? 'Kegiatan hari Selasa mohon disesuaikan dengan topik sub-topik.' : 'Rencana kegiatan sangat bagus, lanjutkan.';
        $topik = ($w == 2) ? 'Tema Tanaman Buah' : 'Tema Tanaman Sayur';
        
        $q_rppm = "INSERT INTO tb_rppm (bulan, minggu, id_kelas, tema, topik, status, catatan_kepsek, instansi, fase_kelompok, sentra, estimasi_waktu)
                   VALUES ('April', $w, $kid, '$topik', '$topik', '$status', '$catatan', 'KB-BA-TPA Restu 2 Malang', 'B', 'Bahan Alam', '210 Menit')
                   ON DUPLICATE KEY UPDATE status='$status', catatan_kepsek='$catatan'";
        
        if (mysqli_query($koneksi, $q_rppm)) {
            $id_rppm = mysqli_insert_id($koneksi) ?: mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT id_rppm FROM tb_rppm WHERE id_kelas=$kid AND bulan='April' AND minggu=$w"))['id_rppm'];
            
            $days = ($w == 2) ? ['2026-04-06', '2026-04-07', '2026-04-08', '2026-04-09', '2026-04-10'] : ['2026-04-13', '2026-04-14', '2026-04-15', '2026-04-16', '2026-04-17'];
            foreach ($days as $date) {
                $q_ag = "INSERT INTO tb_agenda (id_rppm, tanggal, nama_kegiatan, id_kelas, id_guru)
                         VALUES ($id_rppm, '$date', 'Kegiatan Pagi $topik', $kid, $gid_p)
                         ON DUPLICATE KEY UPDATE nama_kegiatan='Kegiatan Pagi $topik'";
                mysqli_query($koneksi, $q_ag);
            }
            echo "Success: RPPM & Agenda Week $w for $cname<br>";
        } else {
            echo "Error RPPM: " . mysqli_error($koneksi) . "<br>";
        }
    }
}

// 3. Perkembangan & Penilaian
foreach ($students as $sid => $sname) {
    $q_per = "INSERT INTO tb_perkembangan (id_siswa, bulan, minggu, catatan_umum)
              VALUES ($sid, 'April', 2, 'Perkembangan sangat baik.')
              ON DUPLICATE KEY UPDATE catatan_umum='Perkembangan sangat baik bgt.'";
    mysqli_query($koneksi, $q_per);
    echo "Success: Perkembangan for $sname<br>";
}

// 4. Pengumuman - USE CORRECT CATEGORIES
$anns = [
    ['Penerimaan Siswa Baru (PPDB) 2026/2027', 'Pendaftaran telah dibuka untuk calon peserta didik baru.', 'Informasi'],
    ['Peringatan Hari Kartini di Sekolah', 'Diharapkan siswa memakai pakaian adat pada 21 April.', 'Kegiatan'],
    ['Persiapan Libur Idul Fitri', 'Sekolah diliburkan mulai 20 April.', 'Penting']
];

foreach ($anns as $a) {
    $q_ann = "INSERT INTO tb_pengumuman (judul, konten, kategori, id_pengguna, status)
              VALUES ('{$a[0]}', '{$a[1]}', '{$a[2]}', 1, 'Aktif')
              ON DUPLICATE KEY UPDATE konten='{$a[1]}'";
    if (mysqli_query($koneksi, $q_ann)) {
        echo "Success: Pengumuman {$a[0]}<br>";
    } else {
        echo "Error Pengumuman: " . mysqli_error($koneksi) . "<br>";
    }
}

echo "<hr>Data generation finished.";
?>
