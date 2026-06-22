<?php
include 'includes/koneksi.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>SIPANDA Dummy Data Final Fix</h2>";

// Clean up previous wrong dummy data
mysqli_query($koneksi, "DELETE FROM tb_rppm WHERE id_kelas IN (9, 10, 12)");
mysqli_query($koneksi, "DELETE FROM tb_agenda WHERE id_kelas IN (9, 10, 12)");

// 1. Correct Mapping
$classes = [
    'KB Melati' => ['id' => 1, 'gid_p' => 23], 
    'KB Mawar' => ['id' => 2, 'gid_p' => 20],  
    'kelas Teratai' => ['id' => 6, 'gid_p' => 19] 
];

$students = [
    23 => 'Alveena Shezan Tavisha Septiaji',
    10 => 'Fahrisya Maryam Azzahra',
    9  => 'Faiha Aisha Nafisa',
    25 => 'Alanna Gumaisha Alyoona'
];

// 2. RPPM & Agenda
$weeks = [2, 3];
$student_rppm_map = []; // [id_kelas][week] => id_rppm

foreach ($classes as $cname => $info) {
    $kid = $info['id'];
    $gid_p = $info['gid_p'];

    foreach ($weeks as $w) {
        $status = ($w == 2) ? 'disetujui' : 'revisi';
        $catatan = ($w == 3) ? 'Pilih satu topik yang lebih spesifik.' : 'Sangat baik, silakan diterapkan.';
        $topik = ($w == 2) ? 'Tema Tanaman Buah' : 'Tema Tanaman Sayur';
        
        $q_rppm = "INSERT INTO tb_rppm (bulan, minggu, id_kelas, tema, topik, status, catatan_kepsek, instansi, fase_kelompok, sentra, estimasi_waktu)
                   VALUES ('April', $w, $kid, '$topik', '$topik', '$status', '$catatan', 'KB-BA-TPA Restu 2 Malang', 'B', 'Bahan Alam', '210 Menit')
                   ON DUPLICATE KEY UPDATE status='$status', catatan_kepsek='$catatan'";
        
        if (mysqli_query($koneksi, $q_rppm)) {
            // Get the ID
            $res_r = mysqli_query($koneksi, "SELECT id_rppm FROM tb_rppm WHERE id_kelas=$kid AND bulan='April' AND minggu=$w");
            $id_rppm = mysqli_fetch_assoc($res_r)['id_rppm'];
            $student_rppm_map[$kid][$w] = $id_rppm;
            
            $days = ($w == 2) ? ['2026-04-06', '2026-04-07', '2026-04-08', '2026-04-09', '2026-04-10'] : ['2026-04-13', '2026-04-14', '2026-04-15', '2026-04-16', '2026-04-17'];
            foreach ($days as $date) {
                $q_ag = "INSERT INTO tb_agenda (id_rppm, tanggal, nama_kegiatan, id_kelas, id_guru)
                         VALUES ($id_rppm, '$date', 'Eksplorasi $topik', $kid, $gid_p)
                         ON DUPLICATE KEY UPDATE nama_kegiatan='Eksplorasi $topik'";
                mysqli_query($koneksi, $q_ag);
            }
            echo "Success: RPPM & Agenda Week $w for $cname (ID Kelas: $kid)<br>";
        }
    }
}

// 3. Perkembangan & Penilaian
foreach ($students as $sid => $sname) {
    // Determine class for this student
    $q_s = mysqli_query($koneksi, "SELECT id_kelas FROM tb_siswa WHERE id=$sid");
    $skid = mysqli_fetch_assoc($q_s)['id_kelas'];
    
    // Perkembangan
    $q_per = "INSERT INTO tb_perkembangan (id_siswa, bulan, minggu, catatan_umum)
              VALUES ($sid, 'April', 2, 'Menunjukkan minat yang tinggi dalam kegiatan kelompok.')
              ON DUPLICATE KEY UPDATE catatan_umum='Menunjukkan minat yang tinggi dalam kegiatan kelompok.'";
    mysqli_query($koneksi, $q_per);
    
    // Penilaian (IKTP Index 0-4 for Week 2)
    if (isset($student_rppm_map[$skid][2])) {
        $rid = $student_rppm_map[$skid][2];
        for ($i=0; $i<5; $i++) {
            $mun = rand(0, 1);
            $cat = ($mun == 1) ? "Anak sudah mampu." : "Masih perlu bimbingan.";
            $q_pen = "INSERT INTO tb_penilaian (id_siswa, id_rppm, iktp_index, muncul, catatan)
                      VALUES ($sid, $rid, $i, $mun, '$cat')
                      ON DUPLICATE KEY UPDATE muncul=$mun, catatan='$cat'";
            mysqli_query($koneksi, $q_pen);
        }
        echo "Success: Progress & Penilaian for $sname (Kelas ID: $skid)<br>";
    }
}

// 4. Pengumuman
$anns = [
    ['Penerimaan Siswa Baru (PPDB) 2026/2027', 'Mari bergabung bersama kami. Pendaftaran dibuka sampai Mei 2026.', 'Informasi'],
    ['Peringatan Hari Kartini di Sekolah', 'Gunakan baju adat pada 21 April mendatang.', 'Kegiatan'],
    ['Persiapan Libur Idul Fitri', 'Libur sekolah dimulai 20 April.', 'Penting']
];

foreach ($anns as $a) {
    $q_ann = "INSERT INTO tb_pengumuman (judul, konten, kategori, id_pengguna, status)
              VALUES ('{$a[0]}', '{$a[1]}', '{$a[2]}', 1, 'Aktif')
              ON DUPLICATE KEY UPDATE tgl_post=CURRENT_TIMESTAMP, status='Aktif'";
    mysqli_query($koneksi, $q_ann);
    echo "Success: Pengumuman {$a[0]}<br>";
}

echo "<hr>Data generation finished!";
?>
