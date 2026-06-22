<?php
include 'includes/cek_login.php';
include 'includes/koneksi.php';

// =============================================
// Params & Helpers
// =============================================
$bulan_param = isset($_GET['bulan']) ? trim($_GET['bulan']) : '';
$minggu      = isset($_GET['minggu']) ? (int)$_GET['minggu'] : 0;
$id_kelas    = isset($_GET['id_kelas']) ? (int)$_GET['id_kelas'] : 0;

if (!$bulan_param || !$minggu || !$id_kelas) {
    die("<div style='padding:20px; font-family:sans-serif; text-align:center;'>
            <h3>Parameter tidak lengkap.</h3>
            <p>Silakan pastikan Bulan, Minggu, dan Kelas sudah terpilih.</p>
            <a href='javascript:history.back()'>Kembali</a>
         </div>");
}

$ind_month_names = [
    '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
    '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
    '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
];

// Normalize bulan_param (might be "2026-02" or "Februari")
if (preg_match('/^\d{4}-\d{2}$/', $bulan_param)) {
    $month_num = substr($bulan_param, 5, 2);
    $year = substr($bulan_param, 0, 4);
    $bulan_name = $ind_month_names[$month_num];
} else {
    $bulan_name = $bulan_param;
    $year = date('Y');
}

$bulan_esc = mysqli_real_escape_string($koneksi, $bulan_name);

// 1. Fetch RPPM Metadata
$q_rppm = "SELECT * FROM tb_rppm WHERE bulan='$bulan_esc' AND minggu='$minggu' AND id_kelas='$id_kelas' LIMIT 1";
$res_rppm = mysqli_query($koneksi, $q_rppm);
$data_rppm = mysqli_fetch_assoc($res_rppm) ?? [];
$id_rppm = $data_rppm['id_rppm'] ?? 0;

// 2. Fetch Class & Teacher Info
$q_kelas = "SELECT k.*, g.nama_guru 
            FROM tb_kelas k 
            LEFT JOIN tb_guru g ON k.id_guru = g.id_user 
            WHERE k.id_kelas = '$id_kelas'";
$res_kelas = mysqli_query($koneksi, $q_kelas);
$kelas_info = mysqli_fetch_assoc($res_kelas);

// 3. Fetch Agenda Items
$agendas = [];
if ($id_rppm) {
    $q_agenda = "SELECT * FROM tb_agenda WHERE id_rppm = '$id_rppm' AND id_kelas = '$id_kelas' ORDER BY tanggal ASC, id_agenda ASC";
    $res_agenda = mysqli_query($koneksi, $q_agenda);
    while ($row = mysqli_fetch_assoc($res_agenda)) {
        $agendas[$row['tanggal']][] = $row;
    }
}

$id_days = ['Sunday'=>'Minggu','Monday'=>'Senin','Tuesday'=>'Selasa','Wednesday'=>'Rabu','Thursday'=>'Kamis','Friday'=>'Jumat','Saturday'=>'Sabtu'];
$id_months_full = ['01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April','05'=>'Mei','06'=>'Juni',
                   '07'=>'Juli','08'=>'Agustus','09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'];

// For Week Dates Display
function getWeekDatesPrint($year, $month_num, $week_number) {
    $first_day = mktime(0,0,0,(int)$month_num,1,(int)$year);
    $dow = date('N', $first_day);
    $first_monday = $first_day - (($dow - 1) * 86400);
    $start_ts = $first_monday + (($week_number - 1) * 7 * 86400);
    $end_ts = $start_ts + (6 * 86400);
    return date('d/m/Y', $start_ts) . ' - ' . date('d/m/Y', $end_ts);
}

// Map month name back to num if needed for helper
$name_to_num = array_flip($ind_month_names);
$mn_num = $name_to_num[$bulan_name] ?? date('m');
$week_dates = getWeekDatesPrint($year, $mn_num, $minggu);

// Fetch Principal Name
$q_kepsek = mysqli_query($koneksi, "SELECT nama_lengkap FROM tb_pengguna WHERE role='kepsek' LIMIT 1");
$kepsek = mysqli_fetch_assoc($q_kepsek)['nama_lengkap'] ?? '....................................';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Agenda Pembelajaran - <?= htmlspecialchars($kelas_info['nama_kelas'] ?? '') ?> - Minggu <?= $minggu ?></title>
    <style>
        body { font-family: 'Times New Roman', Times, serif; color: #000; margin: 0; padding: 30px; line-height: 1.4; font-size: 11pt; }
        .kop-surat { text-align: center; border-bottom: 3px solid #000; padding-bottom: 10px; margin-bottom: 20px; position: relative; }
        .kop-surat img { position: absolute; left: 0; top: 0; height: 85px; }
        .kop-surat h1 { margin: 0; font-size: 1.5rem; text-transform: uppercase; }
        .kop-surat h2 { margin: 0; font-size: 1.1rem; text-transform: uppercase; }
        .kop-surat p { margin: 2px 0; font-size: 0.85rem; }

        .report-title { text-align: center; font-weight: bold; font-size: 1.2rem; margin-bottom: 20px; text-transform: uppercase; }

        .meta-table { width: 100%; margin-bottom: 15px; border-collapse: collapse; }
        .meta-table td { padding: 3px 0; vertical-align: top; }
        .meta-label { width: 140px; font-weight: bold; }
        .meta-sep { width: 15px; text-align: center; }

        .section-header { background: #f2f2f2; padding: 6px 10px; font-weight: bold; border: 1px solid #000; margin-top: 15px; border-bottom: none; }
        .section-content { border: 1px solid #000; padding: 10px; margin-bottom: 0; }
        
        .table-agenda { width: 100%; border-collapse: collapse; margin-top: 20px; table-layout: fixed; }
        .table-agenda th, .table-agenda td { border: 1px solid #000; padding: 8px; vertical-align: top; word-wrap: break-word; }
        .table-agenda th { background: #f2f2f2; text-align: center; font-weight: bold; }
        
        .day-row { background: #f9f9f9; font-weight: bold; }
        
        .footer { margin-top: 40px; page-break-inside: avoid; }
        .footer-grid { display: flex; justify-content: space-between; text-align: center; }
        .signature-box { width: 45%; }
        .signature-space { height: 75px; }

        ul, ol { margin: 0; padding-left: 20px; }

        @media print {
            .no-print { display: none !important; }
            body { padding: 0; }
            @page { margin: 1.5cm; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="kop-surat">
        <img src="img/logo.png" alt="Logo">
        <h1>KB-BA-TPA Restu 2 Malang</h1>
        <h2>Taman Kanak-Kanak & Kelompok Bermain</h2>
        <p>Jl. Pandeglang No.7, Penanggungan, Kec. Klojen, Kota Malang, Jawa Timur</p>
        <p>Email: restu2terpadu@gmail.com | Telp: 0815-5512-934</p>
    </div>

    <div class="report-title">RENCANA PELAKSANAAN PEMBELAJARAN MINGGUAN (RPPM)</div>

    <table class="meta-table">
        <tr>
            <td class="meta-label">Instansi</td><td class="meta-sep">:</td><td><?= htmlspecialchars($data_rppm['instansi'] ?? 'KB-BA-TPA Restu 2 Malang') ?></td>
            <td class="meta-label">Kelompok/Usia</td><td class="meta-sep">:</td><td><?= htmlspecialchars($data_rppm['fase_kelompok'] ?? '-') ?></td>
        </tr>
        <tr>
            <td class="meta-label">Semester/Minggu</td><td class="meta-sep">:</td><td>Ganjil / <?= $minggu ?></td>
            <td class="meta-label">Bulan/Tahun</td><td class="meta-sep">:</td><td><?= $bulan_name ?> / <?= $year ?></td>
        </tr>
        <tr>
            <td class="meta-label">Tema/Topik</td><td class="meta-sep">:</td><td><b><?= htmlspecialchars($data_rppm['topik'] ?: ($data_rppm['tema'] ?: '-')) ?></b></td>
            <td class="meta-label">Sub Topik</td><td class="meta-sep">:</td><td><?= htmlspecialchars($data_rppm['sub_topik'] ?? '-') ?></td>
        </tr>
        <tr>
            <td class="meta-label">Waktu/Rentang</td><td class="meta-sep">:</td><td><?= $week_dates ?></td>
            <td class="meta-label">Sentra</td><td class="meta-sep">:</td><td><?= htmlspecialchars($data_rppm['sentra'] ?: '-') ?></td>
        </tr>
        <tr>
            <td class="meta-label">Kelas</td><td class="meta-sep">:</td><td><?= htmlspecialchars($kelas_info['nama_kelas'] ?? '-') ?></td>
            <td class="meta-label"></td><td class="meta-sep"></td><td></td>
        </tr>
    </table>

    <div class="section-header">TUJUAN PEMBELAJARAN</div>
    <div class="section-content">
        <ol>
            <?php
            $tp_lines = explode("\n", $data_rppm['tujuan_pembelajaran'] ?? '');
            foreach ($tp_lines as $line) {
                $line = preg_replace('/^\d+\.\s*/', '', trim($line));
                if ($line) echo "<li>" . htmlspecialchars($line) . "</li>";
            }
            if (!array_filter($tp_lines)) echo "<li>-</li>";
            ?>
        </ol>
    </div>

    <div class="section-header">INDIKATOR KETERCAPAIAN TUJUAN PEMBELAJARAN (IKTP)</div>
    <div class="section-content">
        <ul style="list-style-type: none; padding-left: 0;">
            <?php
            $iktp_lines = explode("\n", $data_rppm['iktp'] ?? '');
            foreach ($iktp_lines as $line) {
                $line = preg_replace('/^\d+\.\s*/', '', trim($line));
                if ($line) echo "<li>□ " . htmlspecialchars($line) . "</li>";
            }
            if (!array_filter($iktp_lines)) echo "<li>-</li>";
            ?>
        </ul>
    </div>

    <div style="display: flex; gap: 0; margin-top: 15px;">
        <div style="flex: 1; border: 1px solid #000; border-right: none;">
            <div style="background: #f2f2f2; padding: 4px 10px; font-weight: bold; border-bottom: 1px solid #000; font-size: 0.9rem;">PROFIL LULUSAN</div>
            <div style="padding: 8px; font-size: 0.85rem; min-height: 40px;"><?= nl2br(htmlspecialchars($data_rppm['profil_lulusan'] ?: '-')) ?></div>
        </div>
        <div style="flex: 1; border: 1px solid #000; border-right: none;">
            <div style="background: #f2f2f2; padding: 4px 10px; font-weight: bold; border-bottom: 1px solid #000; font-size: 0.9rem;">NILAI CINTA</div>
            <div style="padding: 8px; font-size: 0.85rem; min-height: 40px;"><?= nl2br(htmlspecialchars($data_rppm['nilai_cinta'] ?: '-')) ?></div>
        </div>
        <div style="flex: 1; border: 1px solid #000;">
            <div style="background: #f2f2f2; padding: 4px 10px; font-weight: bold; border-bottom: 1px solid #000; font-size: 0.9rem;">MATERI INSERSI</div>
            <div style="padding: 8px; font-size: 0.85rem; min-height: 40px;"><?= nl2br(htmlspecialchars($data_rppm['materi_insersi'] ?: '-')) ?></div>
        </div>
    </div>

    <table class="table-agenda">
        <thead>
            <tr>
                <th width="120">Hari / Tanggal</th>
                <th>Kegiatan Pembelajaran</th>
                <th>Bahan & Alat / Kalimat Pemantik</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($agendas)): ?>
            <tr><td colspan="3" align="center" style="padding:30px;">Belum ada data rencana kegiatan.</td></tr>
            <?php else: ?>
                <?php foreach ($agendas as $tanggal => $items): 
                    $ts = strtotime($tanggal);
                    $day_name = $id_days[date('l', $ts)] ?? date('l', $ts);
                    $formatted_date = date('d/m/Y', $ts);
                ?>
                <tr class="day-row">
                    <td colspan="3"><?= $day_name ?>, <?= $formatted_date ?></td>
                </tr>
                <?php foreach ($items as $idx => $a): ?>
                <tr>
                    <td align="center"><?= ($idx + 1) ?></td>
                    <td>
                        <div style="font-weight:bold; margin-bottom:5px;"><?= htmlspecialchars($a['nama_kegiatan']) ?></div>
                        <div style="font-size:0.9rem; color:#333;"><?= nl2br(htmlspecialchars($a['deskripsi'] ?? '')) ?></div>
                    </td>
                    <td>
                        <?php if (!empty($a['bahan_alat'])): ?>
                        <div style="margin-bottom:8px;">
                            <span style="font-size:0.8rem; font-weight:bold; text-decoration:underline;">Bahan & Alat:</span><br>
                            <?= nl2br(htmlspecialchars($a['bahan_alat'])) ?>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($a['kalimat_pemantik'])): ?>
                        <div>
                            <span style="font-size:0.8rem; font-weight:bold; text-decoration:underline;">Kalimat Pemantik:</span><br>
                            <?= nl2br(htmlspecialchars($a['kalimat_pemantik'])) ?>
                        </div>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="footer">
        <div class="footer-grid">
            <div class="signature-box">
                <p>Mengetahui,</p>
                <p>Kepala Sekolah</p>
                <div class="signature-space"></div>
                <p><b>( <?= htmlspecialchars($kepsek) ?> )</b></p>
            </div>
            <div class="signature-box">
                <p>Malang, <?= date('d') ?> <?= $id_months_full[date('m')] ?> <?= date('Y') ?></p>
                <p>Wali Kelas</p>
                <div class="signature-space"></div>
                <p><b>( <?= htmlspecialchars($kelas_info['nama_guru'] ?? '....................................') ?> )</b></p>
            </div>
        </div>
    </div>

    <div class="no-print" style="position:fixed; bottom:30px; left:0; right:0; text-align:center;">
        <button onclick="window.print()" style="padding:12px 25px; background:#059669; color:#fff; border:none; border-radius:10px; cursor:pointer; font-weight:bold; box-shadow:0 4px 15px rgba(5,150,105,0.3); font-size:1rem;">
            <i class="fas fa-print" style="margin-right:8px;"></i> Cetak Sekarang
        </button>
        <button onclick="window.close()" style="padding:12px 25px; background:#64748b; color:#fff; border:none; border-radius:10px; cursor:pointer; font-weight:bold; margin-left:10px; font-size:1rem;">
            Tutup
        </button>
    </div>
</body>
</html>
