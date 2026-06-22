<?php
/**
 * generate_dummy_data.php
 * Script to generate dummy data for SIPANDA
 * April 2026
 */

include 'includes/koneksi.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>SIPANDA Dummy Data Generator</h2>";
echo "<p>Started: " . date('H:i:s') . "</p><hr>";

// 1. Data Mapping
$classes = [
    'KB Melati' => ['id' => 10, 'gid_u' => 46, 'gid_p' => 23], 
    'KB Mawar' => ['id' => 9, 'gid_u' => 42, 'gid_p' => 20],  
    'kelas Teratai' => ['id' => 12, 'gid_u' => 41, 'gid_p' => 19] 
];

$students = [
    23 => 'Alveena Shezan Tavisha Septiaji',
    10 => 'Fahrisya Maryam Azzahra',
    9  => 'Faiha Aisha Nafisa',
    25 => 'Alanna Gumaisha Alyoona'
];

// 2. RPPM & Agenda Generation (April 2026 - Week 2 & 3)
$weeks = [2, 3];
$student_rppm_map = []; // To store week 2 RPPM IDs for each class

foreach ($classes as $cname => $info) {
    $kid = $info['id'];
    $gid_u = $info['gid_u'];
    $gid_p = $info['gid_p'];

    foreach ($weeks as $w) {
        $status = ($w == 2) ? 'disetujui' : 'revisi';
        $catatan = ($w == 3) ? 'Kegiatan hari Selasa mohon disesuaikan dengan topik sub-topik.' : 'Rencana kegiatan sangat bagus, lanjutkan.';
        $topik = ($w == 2) ? 'Tanaman Buah' : 'Tanaman Sayur';
        $sub_topik = ($w == 2) ? 'Pisang & Apel' : 'Bayam & Kangkung';

        // Insert/Update RPPM
        $cek_rppm = mysqli_query($koneksi, "SELECT id_rppm FROM tb_rppm WHERE bulan='April' AND minggu=$w AND id_kelas=$kid");
        if ($rppm = mysqli_fetch_assoc($cek_rppm)) {
            $id_rppm = $rppm['id_rppm'];
            $q_up = "UPDATE tb_rppm SET 
                        status='$status', 
                        catatan_kepsek='$catatan', 
                        tema='$topik', 
                        topik='$topik', 
                        sub_topik='$sub_topik' 
                     WHERE id_rppm=$id_rppm";
            mysqli_query($koneksi, $q_up);
        } else {
            $q_rppm = "INSERT INTO tb_rppm (bulan, minggu, id_kelas, tema, topik, sub_topik, status, catatan_kepsek, instansi, fase_kelompok, sentra, estimasi_waktu, tujuan_pembelajaran)
                       VALUES ('April', $w, $kid, '$topik', '$topik', '$sub_topik', '$status', '$catatan', 'KB-BA-TPA Restu 2 Malang', 'B / 4-5 Thn', 'Sentra Bahan Alam', '07.30 - 10.30', 'Peserta didik dapat mengenal berbagai jenis $topik.')";
            mysqli_query($koneksi, $q_rppm);
            $id_rppm = mysqli_insert_id($koneksi);
        }
        
        if ($w == 2) $student_rppm_map[$kid] = $id_rppm;

        // Insert Agenda for this class/week
        $days = ($w == 2) ? ['2026-04-06', '2026-04-07', '2026-04-08', '2026-04-09', '2026-04-10'] : ['2026-04-13', '2026-04-14', '2026-04-15', '2026-04-16', '2026-04-17'];
        
        foreach ($days as $idx => $date) {
            $act = "Kegiatan " . $topik . " - Hari " . ($idx+1);
            $desc = "Anak-anak diajak untuk mengamati dan mengenal " . $sub_topik . " secara langsung.";
            $fokus = "Motorik halus dan Kognitif";
            
            $cek_ag = mysqli_query($koneksi, "SELECT id_agenda FROM tb_agenda WHERE id_rppm=$id_rppm AND tanggal='$date'");
            if (!mysqli_num_rows($cek_ag)) {
                mysqli_query($koneksi, "INSERT INTO tb_agenda (id_rppm, tanggal, fokus, nama_kegiatan, deskripsi, id_kelas, id_guru)
                                       VALUES ($id_rppm, '$date', '$fokus', '$act', '$desc', $kid, $gid_p)");
            }
        }
    }
    echo "Generated RPPM & Agenda for class $cname (Weeks 2 & 3)<br>";
}

// 3. Perkembangan & Penilaian
foreach ($students as $sid => $sname) {
    // Determine class for this student
    $q_sclass = mysqli_query($koneksi, "SELECT id_kelas FROM tb_siswa WHERE id=$sid");
    $s_info = mysqli_fetch_assoc($q_sclass);
    $skid = $s_info['id_kelas'];
    
    $note = "Ananda " . explode(' ', $sname)[0] . " pada bulan April ini sangat aktif dalam kegiatan rutin sekolah. Mampu bersosialisasi dengan baik bersama teman sebaya.";
    
    // Catatan Perkembangan
    $cek_per = mysqli_query($koneksi, "SELECT id_perkembangan FROM tb_perkembangan WHERE id_siswa=$sid AND bulan='April'");
    if (!mysqli_num_rows($cek_per)) {
        mysqli_query($koneksi, "INSERT INTO tb_perkembangan (id_siswa, bulan, minggu, catatan_umum)
                               VALUES ($sid, 'April', 2, '$note')");
    }

    // Penilaian (IKTP Index 0-4)
    if (isset($student_rppm_map[$skid])) {
        $rid_w2 = $student_rppm_map[$skid];
        for ($i=0; $i<5; $i++) {
            $muncul = rand(0, 1);
            $catatan_p = ($muncul == 1) ? "Kriteria tercapai dengan baik." : "Perlu bimbingan lebih lanjut.";
            
            $cek_pen = mysqli_query($koneksi, "SELECT id_penilaian FROM tb_penilaian WHERE id_siswa=$sid AND id_rppm=$rid_w2 AND iktp_index=$i");
            if (!mysqli_num_rows($cek_pen)) {
                mysqli_query($koneksi, "INSERT INTO tb_penilaian (id_siswa, id_rppm, iktp_index, muncul, catatan)
                                       VALUES ($sid, $rid_w2, $i, $muncul, '$catatan_p')");
            }
        }
    }
}
echo "Generated Progress and Assessment data for students.<br>";

// 4. Pengumuman
$anns = [
    ['Penerimaan Siswa Baru (PPDB) 2026/2027', 'Pendaftaran telah dibuka untuk calon peserta didik baru. Info lengkap ada di Tata Usaha.', 'Info'],
    ['Peringatan Hari Kartini di Sekolah', 'Diharapkan siswa memakai pakaian adat atau seragam batik pada tanggal 21 April mendatang.', 'Kegiatan'],
    ['Persiapan Libur Idul Fitri', 'Sesuai kalender akademik, sekolah akan diliburkan mulai tanggal 20 April. Selamat Hari Raya!', 'Penting']
];

foreach ($anns as $a) {
    $cek_ann = mysqli_query($koneksi, "SELECT id_pengumuman FROM tb_pengumuman WHERE judul='{$a[0]}'");
    if (!mysqli_num_rows($cek_ann)) {
        mysqli_query($koneksi, "INSERT INTO tb_pengumuman (judul, konten, kategori, id_pengguna)
                               VALUES ('{$a[0]}', '{$a[1]}', '{$a[2]}', 1)"); // Admin ID 1
    }
}
echo "Generated 3 dummy announcements.<br>";

echo "<hr><p><b>SUCCESS!</b> All dummy data has been successfully generated for April 2026.</p>";
?>
