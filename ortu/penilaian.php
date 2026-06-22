<?php
include '../includes/cek_login.php';
include '../includes/koneksi.php';

// ============================================================
// Params & Helpers
// ============================================================
$id_siswa_selected = $_SESSION['id_siswa'] ?? null;
if (!$id_siswa_selected) {
    die("Data anak tidak ditemukan. Silakan hubungi admin.");
}

$ind_months = ['01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April','05'=>'Mei','06'=>'Juni',
               '07'=>'Juli','08'=>'Agustus','09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'];

$bulan_param = $_GET['bulan'] ?? date('Y-m');
if (preg_match('/^\d{4}-\d{2}$/', $bulan_param)) {
    $year = substr($bulan_param, 0, 4);
    $mn   = substr($bulan_param, 5, 2);
    $bulan_ind = $ind_months[$mn];
    $bulan = $bulan_param;
} else {
    $mn   = date('m');
    $year = date('Y');
    $bulan_ind = $_GET['bulan'] ?? $ind_months[$mn];
    $bulan = $year . '-' . $mn;
}
$minggu = max(1, min(5, (int)($_GET['minggu'] ?? 1)));

// ============================================================
// 1. Fetch RPPM (Weekly Indicators)
// ============================================================
$esc_ind = mysqli_real_escape_string($koneksi, $bulan_ind);
$res_rppm = mysqli_query($koneksi, "SELECT * FROM tb_rppm WHERE bulan='$esc_ind' AND minggu='$minggu' LIMIT 1");
$rppm    = mysqli_fetch_assoc($res_rppm);
$id_rppm = $rppm['id_rppm'] ?? 0;

$iktp_list = [];
if ($rppm && !empty($rppm['iktp'])) {
    foreach (explode("\n", $rppm['iktp']) as $line) {
        $line = trim($line);
        if ($line) $iktp_list[] = $line;
    }
}

// ============================================================
// 2. Fetch Student & Teacher Info
// ============================================================
$esc_s = mysqli_real_escape_string($koneksi, $id_siswa_selected);
$res_info = mysqli_query($koneksi, "
    SELECT s.nama_siswa, k.nama_kelas, g.nama_guru
    FROM tb_siswa s 
    JOIN tb_kelas k ON s.id_kelas = k.id_kelas
    LEFT JOIN tb_guru g ON k.id_guru = g.id_user
    WHERE s.id = '$esc_s'
");
$student_info = mysqli_fetch_assoc($res_info);


// ============================================================
// 3. Fetch Evaluation Results
// ============================================================
$eval_results = [];
if ($id_rppm) {
    $res_eval = mysqli_query($koneksi, "SELECT * FROM tb_penilaian WHERE id_siswa = '$esc_s' AND id_rppm = '$id_rppm'");
    while($ev = mysqli_fetch_assoc($res_eval)) {
        $eval_results[$ev['nama_iktp']] = $ev;
    }
}

function weekDates($year, $mn, $wk) {
    $fd  = mktime(0,0,0,(int)$mn,1,(int)$year);
    $dw  = date('N',$fd);
    $mon = $fd - (($dw-1)*86400);
    $s   = $mon + (($wk-1)*7*86400);
    $e   = $s + 4*86400;
    return [date('j',$s), date('j',$e)];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penilaian Anak - SIPANDA</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .filter-section { background: #fff; border-radius: 16px; padding: 25px; margin-bottom: 25px; box-shadow: 0 4px 20px rgba(0,0,0,0.06); }
        .grid-filters { display: grid; grid-template-columns: 1fr auto; gap: 20px; align-items: center; }
        .filter-group label { display: block; font-size: 0.72rem; font-weight: 700; color: #64748b; text-transform: uppercase; margin-bottom: 8px; }
        .custom-select { width: 100%; padding: 10px 14px; border: 1.5px solid #e2e8f0; border-radius: 10px; font-size: 0.9rem; background: #fff; outline: none; }
        .custom-select:focus { border-color: #10b981; }

        .period-info-badge { background: #f0fdf4; border-left: 4px solid #10b981; padding: 12px 18px; border-radius: 10px; display: flex; align-items: center; gap: 15px; }
        .period-info-badge label { margin: 0; color: #065f46; font-size: 0.7rem; text-transform: uppercase; font-weight: 700; display: block; }
        .period-info-badge b { color: #065f46; font-size: 1rem; }

        .student-hero { background: linear-gradient(135deg, #10b981, #059669); color: #fff; border-radius: 16px; padding: 25px 30px; margin-bottom: 25px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 10px 20px rgba(16,185,129,0.2); }
        .student-hero-content { display: flex; align-items: center; gap: 20px; }
        .student-avatar { width: 60px; height: 60px; background: rgba(255,255,255,0.2); border: 2px solid rgba(255,255,255,0.3); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.8rem; flex-shrink: 0; }
        .student-info-main h2 { margin: 0; font-size: 1.4rem; font-weight: 800; }
        .student-info-meta { margin-top: 5px; font-size: 0.85rem; display: flex; gap: 15px; opacity: 0.9; flex-wrap: wrap; }

        .eval-card { background: #fff; border-radius: 16px; box-shadow: 0 4px 25px rgba(0,0,0,0.08); overflow: hidden; }
        .eval-card-header { padding: 20px 25px; border-bottom: 1px solid #f1f5f9; background: #f8fafc; }
        
        .iktp-item { padding: 20px 25px; border-bottom: 1px solid #f1f5f9; display: grid; grid-template-columns: 1fr 120px 300px; gap: 30px; align-items: center; }
        .iktp-item:last-child { border-bottom: none; }
        .iktp-text { font-size: 0.95rem; color: #1e293b; font-weight: 700; line-height: 1.5; }
        
        .status-badge { padding: 6px 14px; border-radius: 20px; font-size: 0.75rem; font-weight: 800; text-align: center; text-transform: uppercase; display: inline-block; min-width: 110px; }
        .status-muncul { background: #dcfce7; color: #166534; }
        .status-tidak { background: #fee2e2; color: #991b1b; }
        .status-belum { background: #f1f5f9; color: #64748b; }

        .catatan-view { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 12px; font-size: 0.875rem; color: #475569; min-height: 44px; }
        .empty-state { text-align: center; padding: 60px; color: #64748b; }

        @media (max-width: 992px) {
            .iktp-item { grid-template-columns: 1fr 120px; gap: 20px; }
            .catatan-view { grid-column: 1 / -1; }
        }

        @media (max-width: 768px) {
            .grid-filters { grid-template-columns: 1fr; }
            .student-hero { flex-direction: column; text-align: center; }
            .student-hero-content { flex-direction: column; }
            .student-info-meta { justify-content: center; }
        }

        @media (max-width: 576px) {
            .iktp-item { grid-template-columns: 1fr; text-align: center; }
            .status-badge { margin: 10px 0; }
        }
    </style>
</head>
<body class="sidebar-mini layout-fixed">
<div class="wrapper">
    <?php include '../includes/navbar.php'; ?>
    <?php include '../includes/sidebar.php'; ?>

    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <h1 style="margin:0; font-size:1.4rem; font-weight:800; color:#1e293b;">Perkembangan Anak</h1>
                <p style="margin:4px 0 0; color:#64748b; font-size:0.875rem;">Pantau capaian belajar anak Anda setiap minggu</p>
            </div>
        </div>

        <div class="content">
            <div class="container-fluid">
                <!-- Select Period -->
                <form action="" method="GET">
                    <div class="filter-section">
                        <div class="grid-filters">
                            <div class="period-info-badge">
                                <label>Periode Terpilih:</label>
                                <b><?= htmlspecialchars($bulan_ind) ?> <?= $year ?>, Minggu <?= $minggu ?></b>
                            </div>
                            <div style="display:flex; gap:10px;">
                                <div class="filter-group">
                                    <label>Ganti Bulan</label>
                                    <input type="month" name="bulan" value="<?= $bulan ?>" class="custom-select" onchange="this.form.submit()">
                                </div>
                                <div class="filter-group">
                                    <label>Minggu</label>
                                    <select name="minggu" class="custom-select" onchange="this.form.submit()">
                                        <?php for($i=1;$i<=5;$i++): ?>
                                        <option value="<?= $i ?>" <?= $minggu==$i?'selected':'' ?>>Minggu <?= $i ?></option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

                <!-- Student Hero -->
                <div class="student-hero">
                    <div class="student-hero-content">
                        <div class="student-avatar"><i class="fas fa-child"></i></div>
                        <div class="student-info-main">
                            <h2><?= htmlspecialchars($student_info['nama_siswa']) ?></h2>
                            <div class="student-info-meta">
                                <span><i class="fas fa-school"></i> Kelas: <?= htmlspecialchars($student_info['nama_kelas']) ?></span>
                                <span><i class="fas fa-chalkboard-teacher"></i> Wali Kelas: <?= htmlspecialchars($student_info['nama_guru'] ?: '-') ?></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Evaluation Card -->
                <div class="eval-card">
                    <div class="eval-card-header">
                        <h3 style="margin:0; font-size:1.1rem; font-weight:700;"><i class="fas fa-clipboard-list"></i> Hasil Capaian Pembelajaran</h3>
                    </div>
                    
                    <?php if (empty($iktp_list)): ?>
                        <div class="empty-state">
                            <i class="fas fa-calendar-times"></i>
                            <p>Belum ada jadwal penilaian atau materi pembelajaran untuk minggu ini.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($iktp_list as $iktp): 
                            $res = $eval_results[$iktp] ?? [];
                            $muncul = $res['muncul'] ?? null;
                        ?>
                        <div class="iktp-item">
                            <div class="iktp-text"><?= htmlspecialchars($iktp) ?></div>
                            <div style="text-align:center;">
                                <?php if ($muncul === '1' || $muncul === 1): ?>
                                    <span class="status-badge status-muncul">TERCAPAI</span>
                                <?php elseif ($muncul === '0' || $muncul === 0): ?>
                                    <span class="status-badge status-tidak">BELUM</span>
                                <?php else: ?>
                                    <span class="status-badge status-belum">BELUM DINILAI</span>
                                <?php endif; ?>
                            </div>
                            <div class="catatan-view">
                                <strong>Catatan Guru:</strong><br>
                                <?= nl2br(htmlspecialchars($res['catatan'] ?? '-')) ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <div class="mt-4 text-center">
                    <a href="cetak-laporan.php?id_siswa=<?= $id_siswa_selected ?>&bulan=<?= $bulan ?>&minggu=<?= $minggu ?>" class="btn btn-outline-success" target="_blank">
                        <i class="fas fa-print"></i> Cetak Laporan Minggu Ini
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>
<script src="../js/script.js"></script>
</body>
</html>
