<?php
include '../includes/cek_login.php';
include '../includes/koneksi.php';

$id_rppm = $_GET['id'] ?? 0;
if (!$id_rppm) { header("Location: laporan.php?tab=agenda"); exit; }

$res_rppm = mysqli_query($koneksi, "
    SELECT r.*, k.nama_kelas, g.nama_guru 
    FROM tb_rppm r
    JOIN tb_kelas k ON r.id_kelas = k.id_kelas
    LEFT JOIN tb_guru g ON k.id_guru = g.id_user
    WHERE r.id_rppm = '$id_rppm'
");
$rppm = mysqli_fetch_assoc($res_rppm);
if (!$rppm) { die("Data RPPM tidak ditemukan."); }

$res_agenda = mysqli_query($koneksi, "
    SELECT a.*, k.nama_kelas, g.nama_guru
    FROM tb_agenda a
    LEFT JOIN tb_kelas k ON a.id_kelas = k.id_kelas
    LEFT JOIN tb_guru g ON a.id_guru = g.id_user
    WHERE a.id_rppm = '$id_rppm'
    ORDER BY a.tanggal ASC, a.id_agenda ASC
");
$agendas = [];
while ($row = mysqli_fetch_assoc($res_agenda)) {
    $agendas[$row['tanggal']][] = $row;
}

$id_days = ['Sunday'=>'Min','Monday'=>'Sen','Tuesday'=>'Sel','Wednesday'=>'Rab','Thursday'=>'Kam','Friday'=>'Jum','Saturday'=>'Sab'];
$id_months = ['01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April','05'=>'Mei','06'=>'Juni',
              '07'=>'Juli','08'=>'Agustus','09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Agenda - SIPANDA</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        /* Premium Design Sync from Teacher View */
        .rpp-card {
            background: #fff;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            margin-bottom: 28px;
        }
        .rpp-card-header {
            background: linear-gradient(135deg, #064e3b 0%, #065f46 50%, #047857 100%);
            color: #fff;
            padding: 24px 28px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 16px;
        }
        .rpp-header-left .rpp-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255,255,255,0.15);
            border-radius: 8px;
            padding: 5px 12px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-bottom: 12px;
            letter-spacing: 0.5px;
        }
        .rpp-header-left h2 { font-size: 1.5rem; font-weight: 800; margin: 0 0 4px 0; line-height: 1.3; }
        .rpp-header-left p { margin: 0; opacity: 0.8; font-size: 0.9rem; }
        
        .status-pill-header {
            background: rgba(255,255,255,0.2);
            color: #fff;
            padding: 8px 16px;
            border-radius: 12px;
            font-weight: 800;
            font-size: 0.85rem;
            border: 1px solid rgba(255,255,255,0.3);
        }

        .rpp-meta { display: grid; grid-template-columns: repeat(4, 1fr); gap: 0; }
        .rpp-meta-item { padding: 18px 24px; border-right: 1px solid #f1f5f9; }
        .rpp-meta-item:last-child { border-right: none; }
        .rpp-meta-item label { display: block; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 1px; color: #94a3b8; font-weight: 700; margin-bottom: 5px; }
        .rpp-meta-item span { display: block; font-size: 0.9rem; font-weight: 600; color: #1e293b; }
        .rpp-meta-item .icon { display: inline-flex; align-items: center; justify-content: center; width: 30px; height: 30px; border-radius: 8px; margin-bottom: 8px; font-size: 0.9rem; }
        .icon-green { background: #ecfdf5; color: #059669; }
        .icon-blue  { background: #eff6ff; color: #3b82f6; }
        .icon-amber { background: #fffbeb; color: #d97706; }
        .icon-purple{ background: #f5f3ff; color: #7c3aed; }

        .rpp-detail-content { padding: 28px; display: grid; grid-template-columns: 1fr 1fr; gap: 28px; border-top: 1px solid #f1f5f9; }
        .rpp-detail-section h6 { font-size: 0.72rem; text-transform: uppercase; letter-spacing: 1px; color: #059669; font-weight: 700; margin: 0 0 12px 0; display: flex; align-items: center; gap: 7px; }
        .rpp-detail-list { margin: 0; padding-left: 20px; }
        .rpp-detail-list li { font-size: 0.875rem; color: #475569; line-height: 1.7; margin-bottom: 2px; }
        
        .rpp-detail-3col { grid-column: 1 / -1; display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
        .rpp-sub-section { background: #f8fafc; border-radius: 10px; padding: 16px; }
        .rpp-sub-section h6 { font-size: 0.7rem; text-transform: uppercase; letter-spacing: 1px; color: #64748b; font-weight: 700; margin: 0 0 10px 0; }
        .rpp-sub-section p { font-size: 0.82rem; color: #475569; margin: 0; line-height: 1.65; }

        .agenda-list-card { background: #fff; border-radius: 18px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); overflow: hidden; }
        .agenda-list-header { padding: 20px 28px; border-bottom: 1px solid #f1f5f9; }
        .agenda-list-header h3 { margin: 0; font-size: 1.05rem; font-weight: 700; color: #1e293b; display: flex; align-items: center; gap: 10px; }
        
        .day-block { border-bottom: 1px solid #f1f5f9; }
        .day-header { display: flex; align-items: center; gap: 16px; padding: 20px 28px 12px; }
        .day-circle { width: 52px; height: 52px; flex-shrink: 0; border-radius: 14px; background: linear-gradient(135deg, #ecfdf5, #d1fae5); color: #059669; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 1.05rem; }
        .day-info h5 { margin: 0; font-size: 1.05rem; font-weight: 700; color: #1e293b; }
        
        .activity-list { padding: 0 28px 16px; }
        .activity-item { display: flex; align-items: flex-start; gap: 14px; padding: 14px 18px; background: #fafafa; border-radius: 12px; border: 1px solid #f1f5f9; border-left: 4px solid #059669; margin-bottom: 10px; }
        .activity-item-icon { width: 38px; height: 38px; flex-shrink: 0; border-radius: 10px; background: #ecfdf5; color: #059669; display: flex; align-items: center; justify-content: center; }
        .activity-item-body h6 { margin: 0 0 5px 0; font-size: 0.95rem; font-weight: 700; color: #1e293b; }
        .activity-item-body p { margin: 0; font-size: 0.85rem; color: #64748b; line-height: 1.6; }

        @media (max-width: 900px) {
            .rpp-meta { grid-template-columns: repeat(2, 1fr); }
            .rpp-detail-content { grid-template-columns: 1fr; }
            .rpp-detail-3col { grid-template-columns: 1fr; }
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
                <a href="laporan.php?tab=agenda" style="color:#059669; font-weight:700; text-decoration:none;"><i class="fas fa-arrow-left"></i> Kembali ke Daftar Laporan</a>
                <h1 style="margin:10px 0 0; font-size:1.4rem; font-weight:800; color:#1e293b;">Peninjauan Rencana Pembelajaran</h1>
            </div>
        </div>

        <div class="content">
            <div class="container-fluid" style="max-width: 1080px; margin: 0 auto;">
                
                <!-- RPP PREMIUM CARD -->
                <div class="rpp-card">
                    <div class="rpp-card-header">
                        <div class="rpp-header-left">
                            <div class="rpp-badge">
                                <i class="fas fa-book-open"></i>
                                Modul Ajar · Minggu <?= $rppm['minggu'] ?> · <?= $rppm['bulan'] ?>
                            </div>
                            <h2><?= htmlspecialchars($rppm['topik'] ?: $rppm['tema']) ?></h2>
                            <p><?= htmlspecialchars($rppm['sub_topik'] ?? '') ?><?= !empty($rppm['sentra']) ? ' &nbsp;·&nbsp; Sentra: ' . htmlspecialchars($rppm['sentra']) : '' ?></p>
                        </div>
                        <div class="status-pill-header">
                            Status: <?= strtoupper($rppm['status']) ?>
                        </div>
                    </div>

                    <div class="rpp-meta">
                        <div class="rpp-meta-item">
                            <div class="icon icon-green"><i class="fas fa-school"></i></div>
                            <label>Instansi</label>
                            <span><?= htmlspecialchars($rppm['instansi'] ?: 'KB-BA-TPA Restu 2 Malang') ?></span>
                        </div>
                        <div class="rpp-meta-item">
                            <div class="icon icon-blue"><i class="fas fa-users"></i></div>
                            <label>Fase / Kelompok</label>
                            <span><?= htmlspecialchars($rppm['fase_kelompok']) ?></span>
                        </div>
                        <div class="rpp-meta-item">
                            <div class="icon icon-purple"><i class="fas fa-chalkboard-teacher"></i></div>
                            <label>Guru / Kelas</label>
                            <span><?= htmlspecialchars($rppm['nama_guru']) ?> (<?= htmlspecialchars($rppm['nama_kelas']) ?>)</span>
                        </div>
                        <div class="rpp-meta-item">
                            <div class="icon icon-amber"><i class="fas fa-clock"></i></div>
                            <label>Estimasi Waktu</label>
                            <span><?= htmlspecialchars($rppm['estimasi_waktu']) ?></span>
                        </div>
                    </div>

                    <div class="rpp-detail-content">
                        <!-- Tujuan Pembelajaran -->
                        <div class="rpp-detail-section">
                            <h6><i class="fas fa-bullseye"></i> Tujuan Pembelajaran</h6>
                            <ol class="rpp-detail-list">
                                <?php
                                $lines = explode("\n", $rppm['tujuan_pembelajaran'] ?? '');
                                foreach ($lines as $l) { $l = preg_replace('/^\d+\.\s*/', '', trim($l)); if ($l) echo '<li>' . htmlspecialchars($l) . '</li>'; }
                                if (!array_filter($lines)) echo '<li style="color:#cbd5e1">Belum ada tujuan</li>';
                                ?>
                            </ol>
                        </div>
                        <!-- IKTP -->
                        <div class="rpp-detail-section">
                            <h6><i class="fas fa-check-circle"></i> Indikator Ketercapaian (IKTP)</h6>
                            <ol class="rpp-detail-list">
                                <?php
                                $lines2 = explode("\n", $rppm['iktp'] ?? '');
                                foreach ($lines2 as $l) { $l = preg_replace('/^\d+\.\s*/', '', trim($l)); if ($l) echo '<li>' . htmlspecialchars($l) . '</li>'; }
                                if (!array_filter($lines2)) echo '<li style="color:#cbd5e1">Belum ada indikator</li>';
                                ?>
                            </ol>
                        </div>
                        
                        <!-- Premium Bottom 3-Col -->
                        <div class="rpp-detail-3col">
                            <div class="rpp-sub-section">
                                <h6><i class="fas fa-graduation-cap" style="color:#7c3aed;margin-right:6px;"></i>Profil Lulusan</h6>
                                <p><?= nl2br(htmlspecialchars($rppm['profil_lulusan'] ?: '—')) ?></p>
                            </div>
                            <div class="rpp-sub-section">
                                <h6><i class="fas fa-heart" style="color:#e11d48;margin-right:6px;"></i>Nilai Cinta</h6>
                                <p><?= nl2br(htmlspecialchars($rppm['nilai_cinta'] ?: '—')) ?></p>
                            </div>
                            <div class="rpp-sub-section">
                                <h6><i class="fas fa-puzzle-piece" style="color:#d97706;margin-right:6px;"></i>Materi Insersi</h6>
                                <p><?= nl2br(htmlspecialchars($rppm['materi_insersi'] ?: '—')) ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- DAILY AGENDA LIST -->
                <div class="agenda-list-card">
                    <div class="agenda-list-header">
                        <h3><i class="fas fa-calendar-alt"></i> Rencana Kegiatan Harian</h3>
                    </div>

                    <?php if (empty($agendas)): ?>
                        <div style="text-align:center; padding:40px; color:#94a3b8;">
                            <i class="fas fa-calendar-minus" style="font-size:3rem; opacity:0.2; margin-bottom:15px; display:block;"></i>
                            Belum ada rencana kegiatan harian.
                        </div>
                    <?php else: ?>
                        <?php foreach ($agendas as $tanggal => $items): 
                            $ts = strtotime($tanggal);
                            $day_label = $id_days[date('l', $ts)];
                            $date_label = date('j', $ts) . ' ' . $id_months[date('m', $ts)] . ' ' . date('Y', $ts);
                        ?>
                            <div class="day-block">
                                <div class="day-header">
                                    <div class="day-circle"><?= $day_label ?></div>
                                    <div class="day-info">
                                        <h5><?= $date_label ?></h5>
                                    </div>
                                </div>
                                <div class="activity-list">
                                    <?php foreach ($items as $a): ?>
                                        <div class="activity-item">
                                            <div class="activity-item-icon"><i class="fas fa-chalkboard"></i></div>
                                            <div class="activity-item-body">
                                                <h6><?= htmlspecialchars($a['nama_kegiatan']) ?></h6>
                                                <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap:15px; margin-top:10px;">
                                                    <div>
                                                        <small style="text-transform:uppercase; font-weight:800; color:#059669; font-size:0.65rem; display:block; margin-bottom:4px;">Bahan & Alat</small>
                                                        <p><?= nl2br(htmlspecialchars($a['bahan_alat'] ?: '-')) ?></p>
                                                    </div>
                                                    <div>
                                                        <small style="text-transform:uppercase; font-weight:800; color:#e11d48; font-size:0.65rem; display:block; margin-bottom:4px;">Kalimat Pemantik</small>
                                                        <p><?= nl2br(htmlspecialchars($a['kalimat_pemantik'] ?: '-')) ?></p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <div style="text-align:center; margin-top:30px; margin-bottom:50px;">
                    <a href="../cetak-agenda.php?bulan=<?= urlencode($rppm['bulan']) ?>&minggu=<?= $rppm['minggu'] ?>&id_kelas=<?= $rppm['id_kelas'] ?>" target="_blank" class="btn-print" style="background:#1e293b; color:#fff; padding:12px 25px; border-radius:12px; font-weight:700; text-decoration:none; display:inline-flex; align-items:center; gap:10px; box-shadow:0 10px 15px -3px rgba(0,0,0,0.1);">
                        <i class="fas fa-print"></i> Cetak Dokumen RPP
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>
<script src="../js/script.js"></script>
</body>
</html>
