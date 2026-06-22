<?php
include '../includes/cek_login.php';
include '../includes/koneksi.php';

// ============================================================
// Params & Helpers
// ============================================================
$ind_months = ['01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April','05'=>'Mei','06'=>'Juni',
               '07'=>'Juli','08'=>'Agustus','09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'];

$bulan_param = $_GET['bulan'] ?? date('Y-m');
$year = date('Y');
$mn   = date('m');
if (preg_match('/^\d{4}-\d{2}$/', $bulan_param)) {
    $year = substr($bulan_param, 0, 4);
    $mn   = substr($bulan_param, 5, 2);
    $bulan_ind = $ind_months[$mn];
    $bulan = $bulan_param;
} else {
    $bulan_ind = $_GET['bulan'] ?? $ind_months[$mn];
    $bulan = $year . '-' . $mn;
}

$minggu = $_GET['minggu'] ?? ''; // Optional: if empty, show all weeks? Or just one week. 
// User request usually wants "Reports" to be flexible. I'll default to all weeks of the month if not specified.
$id_kelas_selected = $_GET['id_kelas'] ?? '';
$id_siswa_selected = $_GET['id_siswa'] ?? '';

// ============================================================
// Fetch Lists
// ============================================================
$res_kelas = mysqli_query($koneksi, "SELECT * FROM tb_kelas ORDER BY nama_kelas ASC");
$kelas_all = [];
while($k = mysqli_fetch_assoc($res_kelas)) $kelas_all[] = $k;

$siswa_in_kelas = [];
if ($id_kelas_selected) {
    $esc_k = mysqli_real_escape_string($koneksi, $id_kelas_selected);
    $res_s = mysqli_query($koneksi, "SELECT id, nama_siswa FROM tb_siswa WHERE id_kelas = '$esc_k' AND status = 'aktif' ORDER BY nama_siswa ASC");
    while($s = mysqli_fetch_assoc($res_s)) $siswa_in_kelas[] = $s;
}

// ============================================================
// Fetch Report Data
// ============================================================
$report_data = [];
$student_info = null;

if ($id_siswa_selected) {
    // 1. Student Info
    $esc_s = mysqli_real_escape_string($koneksi, $id_siswa_selected);
    $res_info = mysqli_query($koneksi, "
        SELECT s.nama_siswa, s.nis, k.nama_kelas, g.nama_guru
        FROM tb_siswa s 
        JOIN tb_kelas k ON s.id_kelas = k.id_kelas
        LEFT JOIN tb_guru g ON k.id_guru = g.id_user
        WHERE s.id = '$esc_s'
    ");
    $student_info = mysqli_fetch_assoc($res_info);

    // 2. Assessment Data for the Month
    $esc_bulan_ind = mysqli_real_escape_string($koneksi, $bulan_ind);
    $query_report = "
        SELECT p.*, r.minggu, r.tema
        FROM tb_penilaian p
        JOIN tb_rppm r ON p.id_rppm = r.id_rppm
        WHERE p.id_siswa = '$esc_s' 
          AND r.bulan = '$esc_bulan_ind'
    ";
    if ($minggu) {
        $query_report .= " AND r.minggu = '".mysqli_real_escape_string($koneksi, $minggu)."'";
    }
    $query_report .= " ORDER BY r.minggu ASC, p.id_penilaian ASC";
    
    $res_report = mysqli_query($koneksi, $query_report);
    while($row = mysqli_fetch_assoc($res_report)) {
        $report_data[$row['minggu']][] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Perkembangan - SIPANDA</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .filter-section { background: #fff; border-radius: 16px; padding: 25px; margin-bottom: 25px; box-shadow: 0 4px 20px rgba(0,0,0,0.06); }
        .grid-filters { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 15px; }
        .filter-group label { display: block; font-size: 0.7rem; font-weight: 700; color: #64748b; text-transform: uppercase; margin-bottom: 8px; }
        .custom-select, .custom-input { width: 100%; padding: 10px 14px; border: 1.5px solid #e2e8f0; border-radius: 10px; font-size: 0.9rem; background: #fff; }
        
        .report-card { background: #fff; border-radius: 16px; box-shadow: 0 4px 25px rgba(0,0,0,0.08); overflow: hidden; padding: 40px; }
        .report-header { text-align: center; border-bottom: 3px double #e2e8f0; padding-bottom: 20px; margin-bottom: 30px; }
        .report-header h2 { margin: 0; color: #1e293b; font-size: 1.5rem; text-transform: uppercase; font-weight: 800; }
        .report-header p { margin: 5px 0 0; color: #64748b; }

        .student-meta-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px; background: #f8fafc; padding: 20px; border-radius: 12px; border: 1px solid #f1f5f9; }
        .meta-line { display: flex; gap: 10px; font-size: 0.95rem; }
        .meta-label { font-weight: 700; color: #64748b; min-width: 120px; }
        .meta-val { color: #1e293b; }

        .table-report { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .table-report th { background: #f1f5f9; color: #475569; padding: 12px 15px; text-align: left; font-size: 0.85rem; text-transform: uppercase; border: 1px solid #e2e8f0; }
        .table-report td { padding: 12px 15px; border: 1px solid #e2e8f0; font-size: 0.9rem; color: #1e293b; }
        .week-header { background: #f8fafc; font-weight: 800; color: #059669; }

        .status-badge { padding: 4px 8px; border-radius: 6px; font-weight: 700; font-size: 0.75rem; text-transform: uppercase; }
        .status-muncul { background: #dcfce7; color: #16a34a; }
        .status-tidak { background: #fee2e2; color: #dc2626; }

        .btn-print { background: #1e293b; color: #fff; border: none; padding: 12px 25px; border-radius: 10px; font-weight: 700; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 10px; }
        .btn-print:hover { background: #0f172a; }

        .empty-state { text-align: center; padding: 60px; color: #94a3b8; }
        .empty-state i { font-size: 4rem; margin-bottom: 20px; opacity: 0.2; }
    </style>
</head>
<body class="sidebar-mini layout-fixed">
<div class="wrapper">
    <?php include '../includes/navbar.php'; ?>

    <?php include '../includes/sidebar.php'; ?>

    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <h1 style="margin:0; font-size:1.4rem; font-weight:800; color:#1e293b;">Laporan Perkembangan Siswa</h1>
                <p style="margin:4px 0 0; color:#64748b; font-size:0.875rem;">Cetak Hasil Penilaian & Analisis Capaian Pembelajaran</p>
            </div>
        </div>

        <div class="content">
            <div class="container-fluid">
                <!-- Tab Navigation -->
                <?php $tab = $_GET['tab'] ?? 'perkembangan'; ?>
                <div style="display:flex; gap:10px; margin-bottom:20px; border-bottom:1px solid #e2e8f0; padding-bottom:10px;">
                    <a href="?tab=perkembangan" style="padding:8px 20px; border-radius:8px; text-decoration:none; font-weight:700; font-size:0.9rem; <?= $tab=='perkembangan'?'background:#059669; color:#fff;':'color:#64748b; border:1px solid #e2e8f0;' ?>">
                        <i class="fas fa-child"></i> Laporan Perkembangan
                    </a>
                    <a href="?tab=agenda" style="padding:8px 20px; border-radius:8px; text-decoration:none; font-weight:700; font-size:0.9rem; <?= $tab=='agenda'?'background:#059669; color:#fff;':'color:#64748b; border:1px solid #e2e8f0;' ?>">
                        <i class="fas fa-calendar-check"></i> Daftar Agenda RPP
                    </a>
                </div>

                <?php if ($tab == 'agenda'): ?>
                    <!-- AGENDA MANAGEMENT PORTAL (GURU) -->
                    <div class="filter-section">
                        <form action="" method="GET">
                            <input type="hidden" name="tab" value="agenda">
                            <div class="grid-filters">
                                <div class="filter-group">
                                    <label>Pilih Bulan</label>
                                    <input type="month" name="bulan" class="custom-input" value="<?= $bulan ?>" onchange="this.form.submit()">
                                </div>
                                <div style="display:flex; align-items:flex-end;">
                                    <a href="tambah-agenda.php?bulan=<?= $bulan ?>" class="btn-print" style="background:#059669; height:42px; display:inline-flex; align-items:center; width:100%; justify-content:center;">
                                        <i class="fas fa-plus-circle"></i> Input RPP Baru
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="report-card" style="padding:25px;">
                        <h4 style="font-weight:800; margin-bottom:20px; color:#1e293b;">Daftar Rencana Mingguan (RPPM) Saya - <?= $bulan_ind ?> <?= $year ?></h4>
                        <table class="table-report">
                            <thead>
                                <tr>
                                    <th width="80">Minggu</th>
                                    <th>Topik Utama / Tema</th>
                                    <th>Status</th>
                                    <th>Feedback / Catatan Kepala Sekolah</th>
                                    <th width="180">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $esc_bulan_ind = mysqli_real_escape_string($koneksi, $bulan_ind);
                                $id_user = $_SESSION['user_id'];
                                // Get teacher's class
                                $q_cls = mysqli_query($koneksi, "SELECT id_kelas FROM tb_kelas WHERE id_guru = '$id_user' LIMIT 1");
                                $cls = mysqli_fetch_assoc($q_cls);
                                $my_id_kelas = $cls['id_kelas'] ?? 0;

                                $q_rppm = "SELECT r.* FROM tb_rppm r WHERE r.bulan='$esc_bulan_ind' AND r.id_kelas='$my_id_kelas' ORDER BY r.minggu ASC";
                                $res_rppm = mysqli_query($koneksi, $q_rppm);

                                if (mysqli_num_rows($res_rppm) == 0):
                                ?>
                                    <tr><td colspan="5" style="text-align:center; padding:40px; color:#94a3b8;">Anda belum membuat RPP untuk bulan ini.</td></tr>
                                <?php else: 
                                    while($r = mysqli_fetch_assoc($res_rppm)):
                                        $status_class = '';
                                        $status_text = '';
                                        switch($r['status']) {
                                            case 'disetujui': $status_class = 'status-muncul'; $status_text = 'Disetujui'; break;
                                            case 'revisi':    $status_class = 'status-tidak'; $status_text = 'Perlu Revisi'; break;
                                            case 'menunggu':  $status_class = ''; $status_text = 'Menunggu Review'; break;
                                            default:          $status_class = ''; $status_text = ucfirst($r['status']);
                                        }
                                ?>
                                    <tr>
                                        <td style="text-align:center; font-weight:700;">Ke-<?= $r['minggu'] ?></td>
                                        <td>
                                            <div style="font-weight:700; color:#1e293b;"><?= htmlspecialchars($r['topik'] ?: $r['tema']) ?></div>
                                            <small class="text-muted"><?= htmlspecialchars($r['sub_topik'] ?: '') ?></small>
                                        </td>
                                        <td>
                                            <span class="status-badge <?= $status_class ?>" style="<?= $r['status']=='menunggu'?'background:#fef3c7; color:#d97706;':'' ?>">
                                                <?= $status_text ?>
                                            </span>
                                        </td>
                                        <td style="font-size:0.85rem; color:#64748b; font-style:italic;">
                                            <?= $r['catatan_kepsek'] ? htmlspecialchars($r['catatan_kepsek']) : '<span style="opacity:0.5;">Belum ada catatan</span>' ?>
                                        </td>
                                        <td>
                                            <div style="display: flex; gap: 8px; align-items: center;">
                                                <a href="tambah-agenda.php?bulan=<?= $bulan ?>&minggu=<?= $r['minggu'] ?>" class="btn-print" style="padding: 6px 12px; font-size: 0.8rem; background: #059669; border-radius: 8px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; white-space: nowrap;">
                                                    <i class="fas fa-edit"></i> Edit
                                                </a>
                                                <a href="../cetak-agenda.php?bulan=<?= urlencode($bulan_ind) ?>&minggu=<?= $r['minggu'] ?>&id_kelas=<?= $my_id_kelas ?>" target="_blank" class="btn-print" style="padding: 6px 12px; font-size: 0.8rem; background: #1e293b; border-radius: 8px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; white-space: nowrap;">
                                                    <i class="fas fa-print"></i> Cetak
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; endif; ?>
                            </tbody>
                        </table>
                    </div>

                <?php else: ?>
                    <!-- ORIGINAL DEVELOPMENT REPORT PORTAL -->
                <!-- Filter Section -->
                <form action="" method="GET">
                    <div class="filter-section">
                        <div class="grid-filters">
                            <div class="filter-group">
                                <label>Bulan / Tahun</label>
                                <input type="month" name="bulan" class="custom-input" value="<?= $bulan ?>" onchange="this.form.submit()">
                            </div>
                            <div class="filter-group">
                                <label>Pilih Kelas</label>
                                <select name="id_kelas" class="custom-select" onchange="this.form.id_siswa.value=''; this.form.submit()">
                                    <option value="">-- Pilih Kelas --</option>
                                    <?php foreach ($kelas_all as $k): ?>
                                    <option value="<?= $k['id_kelas'] ?>" <?= $id_kelas_selected==$k['id_kelas']?'selected':'' ?>><?= htmlspecialchars($k['nama_kelas']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="filter-group">
                                <label>Nama Siswa</label>
                                <select name="id_siswa" class="custom-select" onchange="this.form.submit()" <?= !$id_kelas_selected?'disabled':'' ?>>
                                    <option value="">-- Pilih Siswa --</option>
                                    <?php foreach ($siswa_in_kelas as $s): ?>
                                    <option value="<?= $s['id'] ?>" <?= $id_siswa_selected==$s['id']?'selected':'' ?>><?= htmlspecialchars($s['nama_siswa']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="filter-group">
                                <label>Minggu (Opsional)</label>
                                <select name="minggu" class="custom-select" onchange="this.form.submit()">
                                    <option value="">Semua Minggu</option>
                                    <option value="1" <?= $minggu=='1'?'selected':'' ?>>Minggu 1</option>
                                    <option value="2" <?= $minggu=='2'?'selected':'' ?>>Minggu 2</option>
                                    <option value="3" <?= $minggu=='3'?'selected':'' ?>>Minggu 3</option>
                                    <option value="4" <?= $minggu=='4'?'selected':'' ?>>Minggu 4</option>
                                    <option value="5" <?= $minggu=='5'?'selected':'' ?>>Minggu 5</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </form>

                <?php if ($student_info && !empty($report_data)): ?>
                    <div style="text-align:right; margin-bottom:15px;">
                        <a href="cetak-laporan.php?id_siswa=<?= $id_siswa_selected ?>&bulan=<?= $bulan ?>&minggu=<?= $minggu ?>" target="_blank" class="btn-print">
                            <i class="fas fa-print"></i> Cetak Laporan
                        </a>
                    </div>
                    
                    <div class="report-card">
                        <div class="report-header">
                            <h2>Laporan Hasil Penilaian Perkembangan Siswa</h2>
                            <p>KB-BA-TPA Restu 2 Malang - Tahun Pelajaran 2025/2026</p>
                        </div>

                        <div class="student-meta-grid">
                            <div class="meta-line"><span class="meta-label">Nama Siswa</span><span class="meta-val">: <?= htmlspecialchars($student_info['nama_siswa']) ?></span></div>
                            <div class="meta-line"><span class="meta-label">Nama Kelas</span><span class="meta-val">: <?= htmlspecialchars($student_info['nama_kelas']) ?></span></div>
                            <div class="meta-line"><span class="meta-label">NIS</span><span class="meta-val">: <?= htmlspecialchars($student_info['nis']) ?></span></div>
                            <div class="meta-line"><span class="meta-label">Wali Kelas</span><span class="meta-val">: <?= htmlspecialchars($student_info['nama_guru'] ?: '-') ?></span></div>
                            <div class="meta-line"><span class="meta-label">Periode</span><span class="meta-val">: <?= $bulan_ind ?> <?= $year ?></span></div>
                        </div>

                        <table class="table-report">
                            <thead>
                                <tr>
                                    <th width="30">No</th>
                                    <th>Indikator Ketercapaian Tujuan Pembelajaran (IKTP)</th>
                                    <th width="100">Status</th>
                                    <th>Catatan Guru / Observasi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($report_data as $m => $rows): ?>
                                    <tr class="week-header">
                                        <td colspan="4">Minggu <?= $m ?> - Bulan <?= $bulan_ind ?></td>
                                    </tr>
                                    <?php $no = 1; foreach ($rows as $r): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= htmlspecialchars($r['nama_iktp']) ?></td>
                                        <td style="text-align:center;">
                                            <?php if($r['muncul'] === '1' || $r['muncul'] === 1): ?>
                                                <span class="status-badge status-muncul">Muncul</span>
                                            <?php elseif($r['muncul'] === '0' || $r['muncul'] === 0): ?>
                                                <span class="status-badge status-tidak">Belum</span>
                                            <?php else: ?>
                                                <span class="status-badge" style="background:#f1f5f9; color:#94a3b8;">N/A</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= nl2br(htmlspecialchars($r['catatan'] ?: '-')) ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        
                        <div style="margin-top: 40px; border-top: 2px solid #f1f5f9; padding-top:30px;">
                            <h4 style="font-weight: 800; color: #1e293b; margin-bottom: 20px;">
                                <i class="fas fa-comment-dots" style="color:#059669;"></i> Kesimpulan Anekdot Siswa (Naratif)
                            </h4>
                            
                            <?php
                            $esc_ind_n = mysqli_real_escape_string($koneksi, $bulan_ind);
                            $res_narative = mysqli_query($koneksi, "
                                SELECT * FROM tb_perkembangan 
                                WHERE id_siswa = '$id_siswa_selected' 
                                  AND bulan = '$esc_ind_n'
                                ORDER BY minggu ASC
                            ");
                            if (mysqli_num_rows($res_narative) == 0):
                            ?>
                                <div style="background: #f8fafc; padding: 20px; border-radius: 12px; border: 1px solid #e2e8f0; color: #64748b;">
                                    Belum ada catatan anekdot naratif untuk periode ini.
                                </div>
                            <?php else: while($cat = mysqli_fetch_assoc($res_narative)): ?>
                                <div style="margin-bottom: 25px; background: #fff; border: 1.5px solid #ecfdf5; border-radius: 12px; overflow: hidden;">
                                    <div style="background: #ecfdf5; padding: 10px 20px; font-weight: 800; color: #047857; font-size: 0.85rem; text-transform: uppercase;">
                                        <?= $cat['minggu'] ? "Minggu Ke-".$cat['minggu'] : "Ringkasan Bulanan" ?>
                                    </div>
                                    <div style="padding: 20px; color: #1e293b; line-height: 1.6; font-size: 0.95rem;">
                                        <div style="margin-bottom: 15px;"><?= nl2br(htmlspecialchars($cat['catatan_umum'])) ?></div>
                                        <?php if (!empty($cat['foto_dokumentasi'])): ?>
                                            <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top: 10px;">
                                                <?php 
                                                $fotos = explode(',', $cat['foto_dokumentasi']);
                                                foreach($fotos as $f):
                                                    $f = trim($f); if(empty($f)) continue;
                                                    $ext = strtolower(pathinfo($f, PATHINFO_EXTENSION));
                                                    if(in_array($ext, ['jpg','jpeg','png','gif'])):
                                                ?>
                                                    <a href="../uploads/dokumentasi/<?= htmlspecialchars($f) ?>" target="_blank" style="display:inline-block; border-radius:8px; overflow:hidden; border:1.5px solid #ecfdf5; width:100px; height:75px;">
                                                        <img src="../uploads/dokumentasi/<?= htmlspecialchars($f) ?>" style="width:100%; height:100%; object-fit:cover;">
                                                    </a>
                                                <?php endif; endforeach; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endwhile; endif; ?>
                        </div>

                        <div style="margin-top:50px; display:flex; justify-content:space-between;">
                            <div style="text-align:center; width:200px;">
                                <p>Orang Tua / Wali</p>
                                <div style="height:80px;"></div>
                                <p>( ................................ )</p>
                            </div>
                            <div style="text-align:center; width:200px;">
                                <p>Malang, <?= date('d F Y') ?></p>
                                <p>Wali Kelas</p>
                                <div style="height:80px;"></div>
                                <p>( <?= htmlspecialchars($student_info['nama_guru'] ?: '................................') ?> )</p>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="report-card">
                        <div class="empty-state">
                            <?php if (!$id_siswa_selected): ?>
                                <i class="fas fa-file-invoice"></i>
                                <p>Silakan pilih <b>Kelas</b> dan <b>Siswa</b> untuk melihat laporan.</p>
                            <?php else: ?>
                                <i class="fas fa-folder-open"></i>
                                <p>Tidak ada data penilaian untuk periode <b><?= $bulan_ind ?> <?= $year ?></b>.</p>
                                <a href="penilaian.php?bulan=<?= $bulan ?>" style="color:#059669; font-weight:700; text-decoration:none;">Input Penilaian Sekarang &rarr;</a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<script src="../js/script.js"></script>
</body>
</html>
