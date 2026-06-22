<?php
include '../includes/cek_login.php';
include '../includes/koneksi.php';

// Normalize bulan input
$bulan_param = isset($_GET['bulan']) ? trim($_GET['bulan']) : date('Y-m');
$names_to_num = ['Januari'=>'01','Februari'=>'02','Maret'=>'03','April'=>'04','Mei'=>'05','Juni'=>'06',
                 'Juli'=>'07','Agustus'=>'08','September'=>'09','Oktober'=>'10','November'=>'11','Desember'=>'12'];
$num_to_name  = array_flip($names_to_num);

if (preg_match('/^\d{4}-\d{2}$/', $bulan_param)) {
    $year      = substr($bulan_param, 0, 4);
    $month_num = substr($bulan_param, 5, 2);
    $bulan_ind = $num_to_name[$month_num];
    $bulan     = $bulan_param;
} else {
    $month_num = $names_to_num[$bulan_param] ?? date('m');
    $year      = date('Y');
    $bulan_ind = $bulan_param;
    $bulan     = $year . '-' . $month_num;
}
$minggu = max(1, min(5, (int)($_GET['minggu'] ?? 1)));

// Calculate week dates (Monday-based)
$first_day   = mktime(0,0,0,(int)$month_num,1,(int)$year);
$dow         = date('N', $first_day); // 1=Mon,7=Sun
$first_mon   = $first_day - (($dow - 1) * 86400);
$week_start  = $first_mon + (($minggu - 1) * 7 * 86400);

$id_days_ind = ['Monday'=>'Senin','Tuesday'=>'Selasa','Wednesday'=>'Rabu','Thursday'=>'Kamis','Friday'=>'Jumat'];
// Build 5 weekdays for this week
$week_days = [];
for ($d = 0; $d < 5; $d++) {
    $ts = $week_start + ($d * 86400);
    $en = date('l', $ts);
    $week_days[] = [
        'ts'    => $ts,
        'date'  => date('Y-m-d', $ts),
        'label' => ($id_days_ind[$en] ?? $en) . ', ' . date('j', $ts) . ' ' . ($num_to_name[date('m', $ts)] ?? '') . ' ' . date('Y', $ts),
        'ind'   => $id_days_ind[$en] ?? $en,
    ];
}
$start_display = $week_days[0]['ind'] . ', ' . date('j', $week_start);
$end_display   = $week_days[4]['ind'] . ', ' . date('j', $week_start + 4*86400) . ' ' . $bulan_ind . ' ' . $year;

// Fetch existing RPPM for pre-fill
$esc_ind = mysqli_real_escape_string($koneksi, $bulan_ind);
$r_rppm  = mysqli_query($koneksi, "SELECT * FROM tb_rppm WHERE bulan='$esc_ind' AND minggu='$minggu' LIMIT 1");
$rppm    = mysqli_fetch_assoc($r_rppm) ?? [];

// Fetch existing agenda for this rppm (pre-fill weekly schedule)
$existing_agenda = [];
if (!empty($rppm['id_rppm'])) {
    $r_ag = mysqli_query($koneksi, "SELECT * FROM tb_agenda WHERE id_rppm='{$rppm['id_rppm']}' ORDER BY tanggal ASC");
    while ($ag = mysqli_fetch_assoc($r_ag)) {
        $existing_agenda[$ag['tanggal']] = $ag;
    }
}

// Fetch lists
$res_kelas = mysqli_query($koneksi, "SELECT * FROM tb_kelas ORDER BY nama_kelas ASC");
$kelas_all = [];
while ($k = mysqli_fetch_assoc($res_kelas)) $kelas_all[] = $k;

$res_guru = mysqli_query($koneksi, "SELECT * FROM tb_guru ORDER BY nama_guru ASC");
$guru_all = [];
while ($g = mysqli_fetch_assoc($res_guru)) $guru_all[] = $g;
// Fetch Master Agenda Data
$master_profil = [];
$q_mp = mysqli_query($koneksi, "SELECT * FROM tb_master_profil ORDER BY konten ASC");
while($row = mysqli_fetch_assoc($q_mp)) $master_profil[] = $row['konten'];

$master_nilai = [];
$q_mn = mysqli_query($koneksi, "SELECT * FROM tb_master_nilai_cinta ORDER BY konten ASC");
while($row = mysqli_fetch_assoc($q_mn)) $master_nilai[] = $row['konten'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input RPP Mingguan - SIPANDA</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        /* ===== RPP FORM STYLES ===== */
        .rpp-wrapper {
            max-width: 1000px;
            margin: 0 auto;
        }

        /* Page Title Banner */
        .rpp-title-banner {
            background: linear-gradient(135deg, #064e3b, #059669);
            color: #fff;
            border-radius: 16px;
            padding: 22px 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            flex-wrap: wrap;
            gap: 14px;
        }
        .rpp-title-banner h1 {
            margin: 0;
            font-size: 1.2rem;
            font-weight: 800;
            letter-spacing: 0.5px;
        }
        .rpp-title-banner p  { margin: 4px 0 0; font-size: 0.82rem; opacity: 0.8; }
        .rpp-title-banner .period-badge {
            background: rgba(255,255,255,0.15);
            border: 1px solid rgba(255,255,255,0.25);
            border-radius: 10px;
            padding: 8px 16px;
            font-size: 0.82rem;
            font-weight: 600;
            white-space: nowrap;
        }

        /* Section Cards */
        .rpp-section {
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.07);
            margin-bottom: 20px;
            overflow: hidden;
        }
        .rpp-section-title {
            background: #f8fafc;
            border-bottom: 2px solid #e2e8f0;
            padding: 14px 22px;
            font-size: 0.78rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: #374151;
            display: flex;
            align-items: center;
            gap: 9px;
        }
        .rpp-section-title i { color: #059669; font-size: 1rem; }

        /* Two-column table layout (label | value) */
        .rpp-table {
            width: 100%;
            border-collapse: collapse;
        }
        .rpp-table tr { border-bottom: 1px solid #f1f5f9; }
        .rpp-table tr:last-child { border-bottom: none; }
        .rpp-table td {
            padding: 13px 22px;
            vertical-align: top;
        }
        .rpp-table td:first-child {
            width: 220px;
            font-weight: 700;
            font-size: 0.875rem;
            color: #374151;
            background: #fafafa;
            border-right: 1px solid #f1f5f9;
            white-space: nowrap;
        }
        .rpp-table td:first-child .req { color: #ef4444; margin-left: 3px; }
        .rpp-table td:last-child { color: #1e293b; }

        /* Inputs inside table */
        .rpp-input, .rpp-select, .rpp-textarea {
            width: 100%;
            padding: 9px 13px;
            border: 1.5px solid #e2e8f0;
            border-radius: 9px;
            font-size: 0.875rem;
            color: #1e293b;
            background: #fff;
            font-family: inherit;
            transition: border-color 0.18s;
            box-sizing: border-box;
            outline: none;
        }
        .rpp-input:focus, .rpp-select:focus, .rpp-textarea:focus {
            border-color: #059669;
            box-shadow: 0 0 0 3px rgba(5,150,105,0.1);
        }
        .rpp-textarea { resize: vertical; min-height: 80px; }
        .rpp-hint { font-size: 0.75rem; color: #94a3b8; margin-top: 5px; }
        .rpp-period-row { display: grid; grid-template-columns: 1fr 130px; gap: 10px; }

        /* Weekly Schedule Table */
        .schedule-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.82rem;
        }
        .schedule-table th {
            background: #065f46;
            color: #fff;
            padding: 11px 12px;
            font-weight: 700;
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            text-align: left;
            border: 1px solid #047857;
        }
        .schedule-table td {
            padding: 10px 10px;
            border: 1px solid #e2e8f0;
            vertical-align: top;
        }
        .schedule-table tr:nth-child(even) td { background: #f8fcfa; }
        .schedule-table tr:hover td { background: #f0fdf4; }
        .day-cell {
            background: #ecfdf5 !important;
            font-weight: 700;
            color: #065f46;
            font-size: 0.8rem;
            min-width: 100px;
            border-right: 2px solid #d1fae5 !important;
        }
        .schedule-input, .schedule-select {
            width: 100%;
            padding: 7px 10px;
            border: 1.5px solid #e2e8f0;
            border-radius: 7px;
            font-size: 0.8rem;
            font-family: inherit;
            color: #1e293b;
            background: #fff;
            box-sizing: border-box;
            outline: none;
            transition: border-color 0.15s;
        }
        .schedule-input:focus, .schedule-select:focus {
            border-color: #059669;
            background: #f0fdf4;
        }
        .schedule-input.full { margin-top: 6px; }
        .row-label {
            font-size: 0.78rem;
            font-weight: 600;
            color: #64748b;
            margin-bottom: 4px;
            display: block;
        }

        /* Action Row */
        .form-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 0 10px;
            gap: 12px;
            flex-wrap: wrap;
        }
        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border: 1.5px solid #e2e8f0;
            background: #fff;
            border-radius: 10px;
            color: #64748b;
            font-size: 0.875rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.15s;
        }
        .btn-back:hover { background: #f1f5f9; color: #334155; }
        .btn-save {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 11px 28px;
            background: linear-gradient(135deg, #059669, #047857);
            border: none;
            border-radius: 10px;
            color: #fff;
            font-size: 0.9rem;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 4px 14px rgba(5,150,105,0.3);
            transition: all 0.15s;
        }
        .btn-save:hover { box-shadow: 0 6px 20px rgba(5,150,105,0.4); transform: translateY(-1px); }

        /* Master Selection Styles */
        .master-selection-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); 
            gap: 8px; 
            margin-bottom: 12px;
            padding: 12px;
            background: #f8fafc;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            max-height: 200px;
            overflow-y: auto;
        }
        .master-option {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.8rem;
            color: #475569;
            cursor: pointer;
            padding: 6px 10px;
            border-radius: 8px;
            background: #fff;
            border: 1px solid #f1f5f9;
            transition: all 0.2s;
        }
        .master-option:hover { border-color: #cbd5e1; background: #f8fafc; }
        .master-option.active { border-color: #059669; background: #f0fdf4; color: #059669; }
        .master-option input { margin: 0; }
        
        .manual-entry-area {
            display: flex;
            gap: 10px;
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px dashed #e2e8f0;
        }
        .input-manual {
            flex: 1;
            padding: 8px 12px;
            border: 1.5px solid #e2e8f0;
            border-radius: 8px;
            font-size: 0.85rem;
            outline: none;
        }
        .btn-add-manual {
            padding: 8px 15px;
            background: #f1f5f9;
            color: #475569;
            border: none;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 700;
            cursor: pointer;
        }
        .btn-add-manual:hover { background: #e2e8f0; }
        
        .badge-manual {
            font-size: 0.65rem;
            background: #fef3c7;
            color: #92400e;
            padding: 2px 6px;
            border-radius: 4px;
            margin-left: auto;
            font-weight: 700;
        }
        .btn-remove-manual {
            color: #94a3b8;
            cursor: pointer;
            padding: 2px 5px;
            border-radius: 4px;
        }
        .btn-remove-manual:hover { color: #ef4444; background: #fee2e2; }

        @media (max-width: 768px) {
            .rpp-table td:first-child { width: 130px; font-size: 0.8rem; }
            .schedule-table { font-size: 0.75rem; }
            .day-cell { min-width: 70px; }
        }
    </style>
</head>
<body class="sidebar-mini layout-fixed">
<div class="wrapper">

        <?php include '../includes/navbar.php'; ?>

        <?php include '../includes/sidebar.php'; ?>

    <!-- Content -->
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div style="display:flex; align-items:center; gap:10px;">
                    <a href="agenda.php?bulan=<?= urlencode($bulan) ?>&minggu=<?= $minggu ?>" style="color:#059669;font-weight:600;font-size:0.875rem;text-decoration:none;">
                        <i class="fas fa-arrow-left" style="margin-right:5px;"></i> Kembali
                    </a>
                    <span style="color:#cbd5e1;">·</span>
                    <span style="font-size:0.875rem; color:#64748b;">Input RPP Mingguan</span>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="container-fluid">
                <form action="proses_aksi_agenda.php?aksi=tambah_mingguan" method="POST">
                <input type="hidden" name="bulan_raw" value="<?= htmlspecialchars($bulan) ?>">
                <input type="hidden" name="bulan_ind" value="<?= htmlspecialchars($bulan_ind) ?>">
                <input type="hidden" name="minggu" value="<?= $minggu ?>">

                <div class="rpp-wrapper">

                    <!-- Title Banner -->
                    <div class="rpp-title-banner">
                        <div>
                            <h1><i class="fas fa-file-alt" style="margin-right:10px;"></i>Rencana Pelaksanaan Pembelajaran (RPP)</h1>
                            <p>Kelompok <?= strtoupper($bulan_ind) ?> <?= $year ?> — Minggu ke-<?= $minggu ?></p>
                        </div>
                        <div class="period-badge">
                            <i class="fas fa-calendar-week" style="margin-right:7px;"></i>
                            <?= $start_display ?> – <?= $end_display ?>
                        </div>
                    </div>

                    <!-- SECTION I: INFORMASI UMUM -->
                    <div class="rpp-section">
                        <div class="rpp-section-title"><i class="fas fa-info-circle"></i> I. Informasi Umum</div>
                        <table class="rpp-table">
                            <tr>
                                <td>Instansi <span class="req">*</span></td>
                                <td><input type="text" name="instansi" class="rpp-input" value="<?= htmlspecialchars($rppm['instansi'] ?? 'KB-BA-TPA Restu 2 Malang') ?>" placeholder="Contoh: KB-BA-TPA Restu 2 Malang" required></td>
                            </tr>
                            <tr>
                                <td>Fase / Kelompok <span class="req">*</span></td>
                                <td><input type="text" name="fase_kelompok" class="rpp-input" value="<?= htmlspecialchars($rppm['fase_kelompok'] ?? 'Fondasi usia 4 - 5 tahun') ?>" placeholder="Contoh: Fondasi usia 4 - 5 tahun" required></td>
                            </tr>
                            <tr>
                                <td>Sentra</td>
                                <td><input type="text" name="sentra" class="rpp-input" value="<?= htmlspecialchars($rppm['sentra'] ?? '') ?>" placeholder="Contoh: Bermain Peran"></td>
                            </tr>
                            <tr>
                                <td>Semester / Minggu / Tahun Ajaran</td>
                                <td>
                                    <div class="rpp-period-row">
                                        <input type="month" name="bulan" class="rpp-input" value="<?= htmlspecialchars($bulan) ?>" required>
                                        <select name="minggu_select" class="rpp-select">
                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <option value="<?= $i ?>" <?= $minggu == $i ? 'selected' : '' ?>>Minggu <?= $i ?></option>
                                            <?php endfor; ?>
                                        </select>
                                    </div>
                                    <div class="rpp-hint">Rentang: <?= $start_display ?> – <?= $end_display ?></div>
                                </td>
                            </tr>
                            <tr>
                                <td>Estimasi Waktu</td>
                                <td><input type="text" name="estimasi_waktu" class="rpp-input" value="<?= htmlspecialchars($rppm['estimasi_waktu'] ?? '4 Hari') ?>" placeholder="Contoh: 4 Hari"></td>
                            </tr>
                            <tr>
                                <td>Topik Utama <span class="req">*</span></td>
                                <td><input type="text" name="topik" class="rpp-input" value="<?= htmlspecialchars($rppm['topik'] ?? $rppm['tema'] ?? '') ?>" placeholder="Contoh: Pekerjaaan Ibadahku" required></td>
                            </tr>
                            <tr>
                                <td>Sub Topik</td>
                                <td><input type="text" name="sub_topik" class="rpp-input" value="<?= htmlspecialchars($rppm['sub_topik'] ?? '') ?>" placeholder="Contoh: Aku Cita Profesiku"></td>
                            </tr>
                        </table>
                    </div>

                    <!-- SECTION II: PROFIL LULUSAN -->
                    <div class="rpp-section">
                        <div class="rpp-section-title"><i class="fas fa-graduation-cap"></i> II. Dimensi Profil Lulusan</div>
                        <table class="rpp-table">
                            <tr>
                                <td style="width:220px; vertical-align:top; padding-top:15px;">
                                    Profil Pelajar Pancasila
                                    <div class="rpp-hint">Satu per baris</div>
                                </td>
                                <td>
                                    <div style="margin-bottom: 8px; font-size: 0.75rem; color: #64748b; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px;">Pilih Dimensi Profil:</div>
                                    <div class="master-selection-grid" id="grid-profil">
                                        <?php foreach($master_profil as $mp): ?>
                                        <label class="master-option">
                                            <input type="checkbox" class="profil-check" value="<?= htmlspecialchars($mp) ?>" onchange="syncTextarea('profil')">
                                            <span><?= htmlspecialchars($mp) ?></span>
                                        </label>
                                        <?php endforeach; ?>
                                    </div>
                                    
                                    <div class="manual-entry-area">
                                        <input type="text" id="input-profil-manual" class="input-manual" placeholder="Tambah pilihan lainnya...">
                                        <button type="button" class="btn-add-manual" onclick="addManualEntry('profil')"><i class="fas fa-plus"></i> Tambah</button>
                                    </div>

                                    <!-- Hidden Textarea for actual data submission -->
                                    <textarea name="profil_lulusan" id="profil_lulusan" style="display:none;"><?= htmlspecialchars($rppm['profil_lulusan'] ?? '') ?></textarea>
                                </td>
                            </tr>
                        </table>
                    </div>

                    <!-- SECTION III: NILAI CINTA -->
                    <div class="rpp-section">
                        <div class="rpp-section-title"><i class="fas fa-heart"></i> III. Nilai Cinta Yang Dikembangkan</div>
                        <table class="rpp-table">
                            <tr>
                                <td style="vertical-align:top; padding-top:15px;">
                                    Nilai Cinta
                                    <div class="rpp-hint">Satu per baris</div>
                                </td>
                                <td>
                                    <div style="margin-bottom: 8px; font-size: 0.75rem; color: #64748b; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px;">Pilih Nilai Cinta:</div>
                                    <div class="master-selection-grid" id="grid-nilai">
                                        <?php foreach($master_nilai as $mn): ?>
                                        <label class="master-option">
                                            <input type="checkbox" class="nilai-check" value="<?= htmlspecialchars($mn) ?>" onchange="syncTextarea('nilai')">
                                            <span><?= htmlspecialchars($mn) ?></span>
                                        </label>
                                        <?php endforeach; ?>
                                    </div>

                                    <div class="manual-entry-area">
                                        <input type="text" id="input-nilai-manual" class="input-manual" placeholder="Tambah pilihan lainnya...">
                                        <button type="button" class="btn-add-manual" onclick="addManualEntry('nilai')"><i class="fas fa-plus"></i> Tambah</button>
                                    </div>

                                    <!-- Hidden Textarea for actual data submission -->
                                    <textarea name="nilai_cinta" id="nilai_cinta" style="display:none;"><?= htmlspecialchars($rppm['nilai_cinta'] ?? '') ?></textarea>
                                </td>
                            </tr>
                        </table>
                    </div>

                    <!-- SECTION IV: MATERI INSERSI -->
                    <div class="rpp-section">
                        <div class="rpp-section-title"><i class="fas fa-puzzle-piece"></i> IV. Materi Insersi</div>
                        <table class="rpp-table">
                            <tr>
                                <td style="vertical-align:top; padding-top:15px;">
                                    Materi Insersi
                                    <div class="rpp-hint">Satu per baris</div>
                                </td>
                                <td>
                                    <textarea name="materi_insersi" class="rpp-textarea" rows="3" placeholder="Contoh:&#10;Insersi Nilai Keimanan: keteladanan sikap Nabi Muhammad SAW&#10;Insersi Nilai Kemanusiaan dan sosial"><?= htmlspecialchars($rppm['materi_insersi'] ?? '') ?></textarea>
                                </td>
                            </tr>
                        </table>
                    </div>

                    <!-- SECTION V: TUJUAN & IKTP -->
                    <div class="rpp-section">
                        <div class="rpp-section-title"><i class="fas fa-bullseye"></i> V. Komponen Inti</div>
                        <table class="rpp-table">
                            <tr>
                                <td style="vertical-align:top; padding-top:15px;">
                                    Tujuan Pembelajaran
                                    <div class="rpp-hint">Satu per baris</div>
                                </td>
                                <td>
                                    <textarea name="tujuan_pembelajaran" class="rpp-textarea" rows="5" placeholder="Contoh:&#10;1. Menirukan bacaan Surah AL-Kafirun&#10;2. Menunjukkan sikap empati dan kasih sayang&#10;3. Memahami pentingnya membantu orang lain..."><?= htmlspecialchars($rppm['tujuan_pembelajaran'] ?? '') ?></textarea>
                                </td>
                            </tr>
                            <tr>
                                <td style="vertical-align:top; padding-top:15px;">
                                    IKTP / Indikator
                                    <div class="rpp-hint">Satu per baris</div>
                                </td>
                                <td>
                                    <textarea name="iktp" class="rpp-textarea" rows="5" placeholder="Contoh:&#10;1. Anak mampu mengucapkan doa sebelum dan sesudah kegiatan&#10;2. Anak menunjukkan sikap peduli dengan mengucapkan kata-kata baik..."><?= htmlspecialchars($rppm['iktp'] ?? '') ?></textarea>
                                </td>
                            </tr>
                        </table>
                    </div>

                    <!-- SECTION VI: JADWAL MINGGUAN -->
                    <div class="rpp-section">
                        <div class="rpp-section-title"><i class="fas fa-table"></i> VI. Jadwal Kegiatan Mingguan</div>
                        <div style="overflow-x:auto; padding: 4px;">
                        <table class="schedule-table">
                            <thead>
                                <tr>
                                    <th style="width:130px;">Hari / Tanggal</th>
                                    <th style="width:150px;">Nama Kegiatan</th>
                                    <th style="width:150px;">Bahan dan Alat</th>
                                    <th style="width:150px;">Kalimat Pemantik</th>
                                    <th style="width:110px;">Kelas</th>
                                    <th style="width:130px;">Guru Pengampu</th>
                            </thead>
                            <tbody>
                                <?php foreach ($week_days as $wd):
                                    $ex = $existing_agenda[$wd['date']] ?? [];
                                ?>
                                <tr>
                                    <td class="day-cell">
                                        <div style="font-size:0.85rem;"><?= $wd['ind'] ?></div>
                                        <div style="font-size:0.72rem; font-weight:600; color:#065f46; margin-top:2px;"><?= date('j M Y', $wd['ts']) ?></div>
                                        <input type="hidden" name="tanggal[]" value="<?= $wd['date'] ?>">
                                    </td>
                                    <td>
                                        <textarea name="nama_kegiatan[]" class="schedule-input" rows="2" placeholder="Nama kegiatan hari ini..."><?= htmlspecialchars($ex['nama_kegiatan'] ?? '') ?></textarea>
                                    </td>
                                    <td>
                                        <textarea name="bahan_alat[]" class="schedule-input" rows="2" placeholder="Contoh: Kawat bulu..."><?= htmlspecialchars($ex['bahan_alat'] ?? '') ?></textarea>
                                    </td>
                                    <td>
                                        <textarea name="kalimat_pemantik[]" class="schedule-input" rows="2" placeholder="Contoh: Apa ini?"><?= htmlspecialchars($ex['kalimat_pemantik'] ?? '') ?></textarea>
                                    </td>
                                    <td>
                                        <select name="id_kelas[]" class="schedule-select">
                                            <option value="">-- Kelas --</option>
                                            <?php foreach ($kelas_all as $k): ?>
                                            <option value="<?= $k['id_kelas'] ?>" <?= (!empty($ex['id_kelas']) && $ex['id_kelas'] == $k['id_kelas']) ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($k['nama_kelas']) ?>
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                    <td>
                                        <select name="id_guru[]" class="schedule-select">
                                            <option value="">-- Guru --</option>
                                            <?php foreach ($guru_all as $g): ?>
                                            <option value="<?= $g['id_user'] ?>" <?= (!empty($ex['id_guru']) && $ex['id_guru'] == $g['id_user']) ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($g['nama_guru']) ?>
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        </div>
                        <div style="padding: 12px 16px; background:#f8fafc; border-top:1px solid #e2e8f0;">
                            <span style="font-size:0.75rem; color:#94a3b8;"><i class="fas fa-lightbulb" style="color:#f59e0b; margin-right:5px;"></i>Hari yang tidak diisi akan diabaikan saat disimpan.</span>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="form-actions">
                        <a href="agenda.php?bulan=<?= urlencode($bulan) ?>&minggu=<?= $minggu ?>" class="btn-back">
                            <i class="fas fa-arrow-left"></i> Batal & Kembali
                        </a>
                        <button type="submit" class="btn-save">
                            <i class="fas fa-save"></i> Simpan RPP Mingguan
                        </button>
                    </div>

                </div><!-- /rpp-wrapper -->
                </form>
            </div>
        </div>
    </div>

    <footer class="main-footer"><strong>Copyright &copy; 2026 SIPANDA-KB-BA-TPA Restu 2 Malang.</strong> All rights reserved.</footer>
</div>
<script src="../js/script.js"></script>
<script>
    function syncTextarea(type) {
        const checks = document.querySelectorAll(`.${type}-check:checked`);
        const targetId = (type === 'profil') ? 'profil_lulusan' : 'nilai_cinta';
        const textarea = document.getElementById(targetId);
        
        const selected = Array.from(checks).map(c => c.value);
        textarea.value = selected.join('\n');
        
        // UI effect
        document.querySelectorAll(`.${type}-check`).forEach(c => {
            if (c.checked) c.parentElement.classList.add('active');
            else c.parentElement.classList.remove('active');
        });
    }

    function addManualEntry(type, val = null, isInit = false) {
        if (val === null) {
            const input = document.getElementById(`input-${type}-manual`);
            val = input.value.trim();
            if (!val) return;
            input.value = '';
        }

        const grid = document.getElementById(`grid-${type}`);
        
        // Create new option
        const label = document.createElement('label');
        label.className = 'master-option active';
        label.innerHTML = `
            <input type="checkbox" class="${type}-check" value="${val}" checked onchange="syncTextarea('${type}')">
            <span>${val}</span>
            <span class="badge-manual">Manual</span>
            <span class="btn-remove-manual" onclick="this.parentElement.remove(); syncTextarea('${type}')"><i class="fas fa-times"></i></span>
        `;
        grid.prepend(label);
        
        if (!isInit) syncTextarea(type);
    }

    // Initialize checkboxes if there's already data (for editing/pre-fill)
    window.addEventListener('DOMContentLoaded', () => {
        ['profil', 'nilai'].forEach(type => {
            const textarea = document.getElementById(type === 'profil' ? 'profil_lulusan' : 'nilai_cinta');
            if(!textarea) return;
            const lines = textarea.value.split('\n').map(l => l.trim()).filter(l => l !== '');
            
            lines.forEach(line => {
                let found = false;
                document.querySelectorAll(`.${type}-check`).forEach(c => {
                    if (c.value === line) {
                        c.checked = true;
                        c.parentElement.classList.add('active');
                        found = true;
                    }
                });

                // If it's a custom line, add it to grid
                if (!found) {
                    addManualEntry(type, line, true);
                }
            });
            syncTextarea(type);
        });
    });

// Sync minggu_select change -> re-navigate
document.querySelector('select[name="minggu_select"]').addEventListener('change', function() {
    const bulan = document.querySelector('input[name="bulan"]').value;
    window.location.href = '?bulan=' + bulan + '&minggu=' + this.value;
});
document.querySelector('input[name="bulan"]').addEventListener('change', function() {
    const minggu = document.querySelector('select[name="minggu_select"]').value;
    window.location.href = '?bulan=' + this.value + '&minggu=' + minggu;
});
</script>
</body>
</html>
