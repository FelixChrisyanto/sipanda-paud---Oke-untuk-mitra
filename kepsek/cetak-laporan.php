<?php
include '../includes/koneksi.php';

// ============================================================
// Params & Helpers
// ============================================================
$id_siswa = $_GET['id_siswa'] ?? '';
$bulan = $_GET['bulan'] ?? '';
$minggu = $_GET['minggu'] ?? '';

if (!$id_siswa || !$bulan) {
    die("Pilih siswa dan periode terlebih dahulu.");
}

$ind_months = [
    '01' => 'Januari',
    '02' => 'Februari',
    '03' => 'Maret',
    '04' => 'April',
    '05' => 'Mei',
    '06' => 'Juni',
    '07' => 'Juli',
    '08' => 'Agustus',
    '09' => 'September',
    '10' => 'Oktober',
    '11' => 'November',
    '12' => 'Desember'
];

if (preg_match('/^\d{4}-\d{2}$/', $bulan)) {
    $year = substr($bulan, 0, 4);
    $mn = substr($bulan, 5, 2);
    $bulan_ind = $ind_months[$mn];
} else {
    die("Format bulan tidak valid.");
}

// 1. Fetch Student & Teacher Info
$esc_s = mysqli_real_escape_string($koneksi, $id_siswa);
$res_info = mysqli_query($koneksi, "
    SELECT s.nama_siswa, s.nis, k.nama_kelas, g.nama_guru
    FROM tb_siswa s 
    JOIN tb_kelas k ON s.id_kelas = k.id_kelas
    LEFT JOIN tb_guru g ON k.id_guru = g.id_user
    WHERE s.id = '$esc_s'
");
$student = mysqli_fetch_assoc($res_info);

// 2. Fetch Assessment Data
$esc_bulan_ind = mysqli_real_escape_string($koneksi, $bulan_ind);
$query_report = "
    SELECT p.*, r.minggu, r.tema
    FROM tb_penilaian p
    JOIN tb_rppm r ON p.id_rppm = r.id_rppm
    WHERE p.id_siswa = '$esc_s' 
      AND r.bulan = '$esc_bulan_ind'
";
if ($minggu) {
    $query_report .= " AND r.minggu = '" . mysqli_real_escape_string($koneksi, $minggu) . "'";
}
$query_report .= " ORDER BY r.minggu ASC, p.id_penilaian ASC";

$res_report = mysqli_query($koneksi, $query_report);
$report_data = [];
while ($row = mysqli_fetch_assoc($res_report)) {
    $report_data[$row['minggu']][] = $row;
}

// Fetch Principal Name
$q_kepsek = mysqli_query($koneksi, "SELECT nama_lengkap FROM tb_pengguna WHERE role='kepsek' LIMIT 1");
$kepsek = mysqli_fetch_assoc($q_kepsek)['nama_lengkap'] ?? '....................................';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan - <?= htmlspecialchars($student['nama_siswa']) ?></title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            color: #000;
            margin: 0;
            padding: 30px;
            line-height: 1.6;
        }

        .kop-surat {
            text-align: center;
            border-bottom: 3px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
            position: relative;
        }

        .kop-surat img {
            position: absolute;
            left: 0;
            top: 0;
            height: 80px;
        }

        .kop-surat h1 {
            margin: 0;
            font-size: 1.6rem;
            text-transform: uppercase;
        }

        .kop-surat h2 {
            margin: 0;
            font-size: 1.2rem;
            text-transform: uppercase;
        }

        .kop-surat p {
            margin: 2px 0;
            font-size: 0.9rem;
        }

        .report-title {
            text-align: center;
            text-decoration: underline;
            font-weight: bold;
            font-size: 1.1rem;
            margin-bottom: 25px;
        }

        .student-info {
            width: 100%;
            margin-bottom: 20px;
        }

        .student-info td {
            vertical-align: top;
            font-size: 1rem;
        }

        .table-data {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .table-data th,
        .table-data td {
            border: 1px solid #000;
            padding: 8px 12px;
            font-size: 0.95rem;
        }

        .table-data th {
            background: #f0f0f0;
        }

        .week-row {
            background: #f9f9f9;
            font-weight: bold;
        }

        .footer {
            margin-top: 40px;
        }

        .footer-grid {
            display: flex;
            justify-content: space-between;
            text-align: center;
        }

        .signature-box {
            width: 200px;
        }

        .signature-space {
            height: 70px;
        }

        @media print {
            .no-print {
                display: none;
            }

            body {
                padding: 0;
            }
        }
    </style>
</head>

<body onload="window.print()">
    <div class="kop-surat">
        <img src="../img/logo.png" alt="Logo">
        <h1>KB-BA-TPA Restu 2 Malang</h1>
        <h2>Taman Kanak-Kanak & Kelompok Bermain</h2>
        <p>Jl. Pandeglang No.7, Penanggungan, Kec. Klojen, Kota Malang, Jawa Timur</p>
        <p>Email: restu2terpadu@gmail.com | Telp: 0815-5512-934</p>
    </div>

    <div class="report-title">LAPORAN CAPAIAN PERKEMBANGAN ANAK</div>

    <table class="student-info">
        <tr>
            <td width="120">Nama Siswa</td>
            <td width="10">:</td>
            <td><b><?= htmlspecialchars($student['nama_siswa']) ?></b></td>
            <td width="120">Kelas</td>
            <td width="10">:</td>
            <td><b><?= htmlspecialchars($student['nama_kelas']) ?></b></td>
        </tr>
        <tr>
            <td>Nomor Induk</td>
            <td>:</td>
            <td><?= htmlspecialchars($student['nis']) ?></td>
            <td>Semester</td>
            <td>:</td>
            <td>Ganjil</td>
        </tr>
        <tr>
            <td>Bulan</td>
            <td>:</td>
            <td><?= $bulan_ind ?> <?= $year ?></td>
            <td>Wali Kelas</td>
            <td>:</td>
            <td><?= htmlspecialchars($student['nama_guru'] ?: '-') ?></td>
        </tr>
    </table>

    <table class="table-data">
        <thead>
            <tr>
                <th width="30">No</th>
                <th>Aspek Perkembangan / IKTP</th>
                <th width="80">Capaian</th>
                <th>Keterangan / Catatan Guru</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($report_data)): ?>
                <tr>
                    <td colspan="4" style="text-align:center; padding: 20px;">Data tidak ditemukan.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($report_data as $m => $rows): ?>
                    <tr class="week-row">
                        <td colspan="4">Minggu Ke-<?= $m ?></td>
                    </tr>
                    <?php $no = 1;
                    foreach ($rows as $r): ?>
                        <tr>
                            <td align="center"><?= $no++ ?></td>
                            <td><?= htmlspecialchars($r['nama_iktp']) ?></td>
                            <td align="center"><?= ($r['muncul'] == '1') ? '✓' : '✗' ?></td>
                            <td><?= nl2br(htmlspecialchars($r['catatan'] ?: '-')) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- [NEW] Catatan Perkembangan Naratif -->
    <?php
    $res_narative = mysqli_query($koneksi, "
        SELECT * FROM tb_perkembangan 
        WHERE id_siswa = '$esc_s' 
          AND bulan = '$esc_bulan_ind'
        ORDER BY minggu ASC
    ");
    if (mysqli_num_rows($res_narative) > 0):
        ?>
        <div style="margin-top: 20px; font-weight: 800; font-size: 1rem; color: #1e293b; border-bottom: 2px solid #e2e8f0; padding-bottom: 8px; margin-bottom: 15px;">
        KESIMPULAN ANEKDOT ANAK (NARATIF)
    </div>
            <?php while ($cat = mysqli_fetch_assoc($res_narative)): ?>
                <div style="margin-bottom: 15px;">
                    <div style="font-weight: bold; font-size: 0.9rem;">
                        <?= $cat['minggu'] ? "Minggu Ke-" . $cat['minggu'] : "Ringkasan Bulanan" ?>:
                    </div>
                    <div style="text-align: justify; font-size: 0.95rem;">
                        <div style="margin-bottom: 10px;"><?= nl2br(htmlspecialchars($cat['catatan_umum'])) ?></div>
                        <?php if (!empty($cat['foto_dokumentasi'])): ?>
                            <div style="display:flex; gap:8px; flex-wrap:wrap; margin-top:10px;">
                                <?php
                                $fotos = explode(',', $cat['foto_dokumentasi']);
                                foreach ($fotos as $f):
                                    $f = trim($f);
                                    if (empty($f))
                                        continue;
                                    $ext = strtolower(pathinfo($f, PATHINFO_EXTENSION));
                                    if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])):
                                        ?>
                                        <img src="../uploads/dokumentasi/<?= htmlspecialchars($f) ?>"
                                            style="width:120px; height:90px; object-fit:cover; border:1px solid #000; border-radius:4px;">
                                    <?php endif; endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>

    <div class="footer">
        <div class="footer-grid">
            <div class="signature-box">
                <p>Mengetahui,</p>
                <p>Orang Tua / Wali</p>
                <div class="signature-space"></div>
                <p>( .................................... )</p>
            </div>
            <div class="signature-box">
                <p>Malang, <?= date('d F Y') ?></p>
                <p>Wali Kelas</p>
                <div class="signature-space"></div>
                <p><b>( <?= htmlspecialchars($student['nama_guru'] ?: '....................................') ?> )</b>
                </p>
            </div>
        </div>
        <div style="text-align: center; margin-top: 20px;">
            <p>Mengetahui,</p>
            <p>Kepala Sekolah</p>
            <div class="signature-space"></div>
            <p><b>( <?= htmlspecialchars($kepsek) ?> )</b></p>
        </div>
    </div>

    <div class="no-print" style="position:fixed; bottom:20px; right:20px;">
        <button onclick="window.print()"
            style="padding:10px 20px; background:#059669; color:#fff; border:none; border-radius:8px; cursor:pointer; font-weight:bold;">
            <i class="fas fa-print"></i> Cetak Sekarang
        </button>
    </div>
</body>

</html>