<?php
include '../includes/cek_login.php';
include '../includes/koneksi.php';

// =============================================
// Helper Functions
// =============================================
function getWeekDates($year, $month, $week_number) {
    if (empty($year) || empty($month)) return ['start' => '', 'end' => '', 'start_display' => '?', 'end_display' => '?'];
    $first_day = mktime(0,0,0,(int)$month,1,(int)$year);
    $dow = date('N', $first_day); // 1=Mon, 7=Sun
    $first_monday = $first_day - (($dow - 1) * 86400);

    $start_ts = $first_monday + (($week_number - 1) * 7 * 86400);
    $end_ts = $start_ts + (6 * 86400);

    $ind_months = ['01'=>'Jan','02'=>'Feb','03'=>'Mar','04'=>'Apr','05'=>'Mei','06'=>'Jun',
                   '07'=>'Jul','08'=>'Agu','09'=>'Sep','10'=>'Okt','11'=>'Nov','12'=>'Des'];
    return [
        'start' => date('Y-m-d', $start_ts),
        'end'   => date('Y-m-d', $end_ts),
        'start_display' => date('j', $start_ts) . ' ' . $ind_months[date('m', $start_ts)],
        'end_display'   => date('j', $end_ts)   . ' ' . $ind_months[date('m', $end_ts)] . ' ' . date('Y', $end_ts),
    ];
}

// =============================================
// Normalize Input Parameters
// =============================================
$bulan_param = isset($_GET['bulan']) ? trim($_GET['bulan']) : date('Y-m');

$ind_month_names = [
    '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
    '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
    '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
];

// Support both "2026-02" and "Februari" formats
if (preg_match('/^\d{4}-\d{2}$/', $bulan_param)) {
    $year = substr($bulan_param, 0, 4);
    $month_num = substr($bulan_param, 5, 2);
    $bulan_norm = $ind_month_names[$month_num]; // e.g. "Februari"
    $bulan = $bulan_param; // for form input[type=month]
} else {
    // Legacy string format
    $name_to_num = array_flip($ind_month_names);
    $month_num = $name_to_num[$bulan_param] ?? date('m');
    $year = date('Y');
    $bulan_norm = $bulan_param;
    $bulan = $year . '-' . $month_num;
}

$minggu          = max(1, min(4, (int)($_GET['minggu'] ?? 1)));
$id_kelas_filter = $_GET['id_kelas'] ?? '';

$week_info = getWeekDates($year, $month_num, $minggu);

// =============================================
// Migration & Database Mapping (Visibility Control)
// =============================================
mysqli_query($koneksi, "
CREATE TABLE IF NOT EXISTS `tb_rppm_kirim` (
  `id_kirim` INT AUTO_INCREMENT PRIMARY KEY,
  `id_rppm`  INT NOT NULL,
  `id_siswa` INT NOT NULL,
  `sent_at`  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `uq_rppm_siswa` (`id_rppm`, `id_siswa`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

// 0. Fetch Current Teacher's Class & Students
$id_user = $_SESSION['user_id'];
$res_my_kelas = mysqli_query($koneksi, "SELECT id_kelas, nama_kelas FROM tb_kelas WHERE id_guru = '$id_user' LIMIT 1");
$my_kelas = mysqli_fetch_assoc($res_my_kelas);
$id_kelas_own = $my_kelas['id_kelas'] ?? 0;
$nama_kelas_own = $my_kelas['nama_kelas'] ?? '-';

// Fetch all students in this class
$siswa_list = [];
if ($id_kelas_own) {
    $res_s = mysqli_query($koneksi, "SELECT id, nama_siswa FROM tb_siswa WHERE id_kelas = '$id_kelas_own' AND status = 'aktif' ORDER BY nama_siswa ASC");
    while($s = mysqli_fetch_assoc($res_s)) $siswa_list[] = $s;
}

$bulan_esc = mysqli_real_escape_string($koneksi, $bulan_norm);

// 1. Fetch RPPM for this week & class
$res_rppm  = mysqli_query($koneksi, "SELECT * FROM tb_rppm WHERE bulan='$bulan_esc' AND minggu='$minggu' AND id_kelas='$id_kelas_own' LIMIT 1");
$data_rppm = mysqli_fetch_assoc($res_rppm) ?? [];
$id_rppm   = $data_rppm['id_rppm'] ?? 0;
$tema      = $data_rppm['tema'] ?? '';
$status    = $data_rppm['status'] ?? 'menunggu';

// Check who has already been sent this RPPM
$rppm_sent_to = [];
if ($id_rppm) {
    $res_sent = mysqli_query($koneksi, "SELECT id_siswa FROM tb_rppm_kirim WHERE id_rppm = '$id_rppm'");
    while($sk = mysqli_fetch_assoc($res_sent)) $rppm_sent_to[] = $sk['id_siswa'];
}

// Agenda items
$where_kelas  = $id_kelas_filter ? " AND a.id_kelas = '" . mysqli_real_escape_string($koneksi, $id_kelas_filter) . "'" : "";
$res_agenda   = mysqli_query($koneksi,
    "SELECT a.*, k.nama_kelas, g.nama_guru
     FROM tb_agenda a
     LEFT JOIN tb_kelas k ON a.id_kelas = k.id_kelas
     LEFT JOIN tb_guru g ON a.id_guru = g.id_user
     WHERE a.id_rppm = '$id_rppm' $where_kelas
     ORDER BY a.tanggal ASC, a.id_agenda ASC");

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
    <title>Agenda Pembelajaran - SIPANDA</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        /* =========================================
           AGENDA PAGE — SCOPED STYLES
           ========================================= */

        /* Week Tabs */
        .week-tabs {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-bottom: 28px;
        }
        .week-tab {
            display: block;
            padding: 14px 10px;
            background: #fff;
            border: 2px solid var(--border-color, #e2e8f0);
            border-radius: 14px;
            text-align: center;
            text-decoration: none;
            color: var(--text-primary, #1e293b);
            transition: all 0.2s;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
        }
        .week-tab:hover { border-color: #059669; transform: translateY(-2px); color: inherit; }
        .week-tab.active {
            background: linear-gradient(135deg, #065f46, #059669);
            border-color: transparent;
            color: #fff;
            box-shadow: 0 8px 20px rgba(5,150,105,0.3);
            transform: translateY(-2px);
        }
        .week-tab strong { display: block; font-size: 1rem; font-weight: 700; margin-bottom: 4px; }
        .week-tab small { font-size: 0.78rem; opacity: 0.75; }
        .week-tab.active small { opacity: 0.9; color: #fff; }

        /* RPP Summary Card */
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
        .rpp-header-left h2 {
            font-size: 1.5rem;
            font-weight: 800;
            margin: 0 0 4px 0;
            line-height: 1.3;
        }
        .rpp-header-left p { margin: 0; opacity: 0.8; font-size: 0.9rem; }
        .rpp-header-right { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }
        .rpp-header-right a,
        .rpp-header-right button {
            padding: 9px 18px;
            border-radius: 10px;
            font-size: 0.875rem;
            font-weight: 600;
            cursor: pointer;
            border: none;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            text-decoration: none;
        }
        .btn-rpp-add {
            background: #fff;
            color: #059669;
        }
        .btn-rpp-add:hover { background: #ecfdf5; color: #047857; }
        .btn-rpp-detail {
            background: rgba(255,255,255,0.15);
            color: #fff;
            border: 1px solid rgba(255,255,255,0.3) !important;
        }
        .btn-rpp-detail:hover { background: rgba(255,255,255,0.25); }

        /* RPP Meta Grid */
        .rpp-meta {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 0;
        }
        .rpp-meta-item {
            padding: 18px 24px;
            border-right: 1px solid #f1f5f9;
        }
        .rpp-meta-item:last-child { border-right: none; }
        .rpp-meta-item label {
            display: block;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #94a3b8;
            font-weight: 700;
            margin-bottom: 5px;
        }
        .rpp-meta-item span {
            display: block;
            font-size: 0.9rem;
            font-weight: 600;
            color: #1e293b;
        }
        .rpp-meta-item .icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            border-radius: 8px;
            margin-bottom: 8px;
            font-size: 0.9rem;
        }
        .icon-green { background: #ecfdf5; color: #059669; }
        .icon-blue  { background: #eff6ff; color: #3b82f6; }
        .icon-amber { background: #fffbeb; color: #d97706; }
        .icon-purple{ background: #f5f3ff; color: #7c3aed; }

        /* Collapsible Detail */
        .rpp-detail-panel {
            border-top: 1px solid #f1f5f9;
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.4s ease;
        }
        .rpp-detail-panel.open { max-height: 2000px; }
        .rpp-detail-inner {
            padding: 28px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 28px;
        }
        .rpp-detail-section h6 {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #059669;
            font-weight: 700;
            margin: 0 0 12px 0;
            display: flex;
            align-items: center;
            gap: 7px;
        }
        .rpp-detail-section h6 i { font-size: 0.9rem; }
        .rpp-detail-list {
            margin: 0;
            padding-left: 20px;
        }
        .rpp-detail-list li {
            font-size: 0.875rem;
            color: #475569;
            line-height: 1.7;
            margin-bottom: 2px;
        }
        .rpp-detail-full { grid-column: 1 / -1; }
        .rpp-detail-3col {
            grid-column: 1 / -1;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }
        .rpp-sub-section {
            background: #f8fafc;
            border-radius: 10px;
            padding: 16px;
        }
        .rpp-sub-section h6 {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #64748b;
            font-weight: 700;
            margin: 0 0 10px 0;
        }
        .rpp-sub-section p {
            font-size: 0.82rem;
            color: #475569;
            margin: 0;
            line-height: 1.65;
        }

        /* Agenda List Header */
        .agenda-list-card {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            overflow: hidden;
        }
        .agenda-list-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 28px;
            border-bottom: 1px solid #f1f5f9;
        }
        .agenda-list-header h3 {
            margin: 0;
            font-size: 1.05rem;
            font-weight: 700;
            color: #1e293b;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .agenda-list-header h3 i { color: #059669; }
        .filter-select {
            padding: 8px 12px;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            font-size: 0.875rem;
            color: #475569;
            background: #fff;
            cursor: pointer;
            outline: none;
        }
        .filter-select:focus { border-color: #059669; }

        /* Empty State */
        .empty-agenda {
            text-align: center;
            padding: 60px 20px;
        }
        .empty-agenda-icon {
            width: 80px;
            height: 80px;
            background: #f0fdf4;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: #059669;
            margin-bottom: 16px;
        }
        .empty-agenda h5 {
            color: #374151;
            font-weight: 700;
            margin-bottom: 6px;
        }
        .empty-agenda p { color: #9ca3af; font-size: 0.9rem; margin-bottom: 20px; }

        /* Day Block */
        .day-block {
            border-bottom: 1px solid #f1f5f9;
        }
        .day-block:last-child { border-bottom: none; }
        .day-header {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 20px 28px 12px;
        }
        .day-circle {
            width: 52px;
            height: 52px;
            flex-shrink: 0;
            border-radius: 14px;
            background: linear-gradient(135deg, #ecfdf5, #d1fae5);
            color: #059669;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 1.05rem;
            box-shadow: 0 2px 8px rgba(5,150,105,0.15);
        }
        .day-info h5 {
            margin: 0 0 3px 0;
            font-size: 1.05rem;
            font-weight: 700;
            color: #1e293b;
        }
        .day-info .day-focus {
            font-size: 0.82rem;
            color: #64748b;
            font-weight: 500;
        }
        .day-focus-pill {
            display: inline-block;
            background: #f0fdf4;
            color: #059669;
            border-radius: 20px;
            padding: 2px 10px;
            font-size: 0.78rem;
            font-weight: 600;
            border: 1px solid #d1fae5;
        }

        /* Activity Item */
        .activity-list { padding: 0 28px 16px; }
        .activity-item {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 14px 18px;
            background: #fafafa;
            border-radius: 12px;
            border: 1px solid #f1f5f9;
            border-left: 4px solid #059669;
            margin-bottom: 10px;
            transition: all 0.18s;
        }
        .activity-item:last-child { margin-bottom: 0; }
        .activity-item:hover {
            box-shadow: 0 4px 16px rgba(0,0,0,0.07);
            transform: translateX(3px);
            background: #fff;
        }
        .activity-item-icon {
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            border-radius: 10px;
            background: #ecfdf5;
            color: #059669;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
        }
        .activity-item-body { flex: 1; min-width: 0; }
        .activity-item-body h6 {
            margin: 0 0 5px 0;
            font-size: 0.95rem;
            font-weight: 700;
            color: #1e293b;
        }
        .activity-item-body p {
            margin: 0 0 8px 0;
            font-size: 0.84rem;
            color: #64748b;
            line-height: 1.55;
        }
        .activity-meta {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        .meta-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 3px 10px;
            border-radius: 20px;
        }
        .pill-kelas { background: #ecfdf5; color: #059669; border: 1px solid #d1fae5; }
        .pill-guru  { background: #eff6ff; color: #3b82f6; border: 1px solid #dbeafe; }
        .activity-actions {
            display: flex;
            gap: 6px;
            flex-shrink: 0;
        }
        .btn-icon {
            width: 34px;
            height: 34px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            transition: all 0.15s;
            text-decoration: none;
        }
        .btn-edit  { background: #f8fafc; color: #64748b; border: 1px solid #e2e8f0; }
        .btn-edit:hover  { background: #e2e8f0; color: #334155; }
        .btn-del   { background: #fff1f2; color: #e11d48; border: 1px solid #fecdd3; }
        .btn-del:hover   { background: #ffe4e6; }
        /* Modals */
        .custom-modal {
            display: none;
            position: fixed;
            z-index: 1050;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.5);
            backdrop-filter: blur(4px);
        }
        .modal-content {
            background-color: #fff;
            margin: 5% auto;
            border-radius: 18px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04);
            animation: modalSlide 0.3s ease;
        }
        @keyframes modalSlide {
            from { transform: translateY(-30px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        .modal-header {
            padding: 20px 24px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .modal-header h4 { margin: 0; font-weight: 800; color: #1e293b; }
        .modal-body {
            padding: 24px;
            max-height: 400px;
            overflow-y: auto;
        }
        .student-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            border-radius: 10px;
            transition: background 0.2s;
            cursor: pointer;
        }
        .student-item:hover { background: #f8fafc; }
        .student-item input[type="checkbox"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
            accent-color: #059669;
        }
        .student-item label {
            flex: 1;
            margin: 0;
            font-size: 0.9rem;
            color: #334155;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .sent-badge {
            font-size: 0.7rem;
            background: #ecfdf5;
            color: #059669;
            padding: 2px 8px;
            border-radius: 6px;
            font-weight: 700;
        }
        .modal-footer {
            padding: 16px 24px;
            border-top: 1px solid #f1f5f9;
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            background: #f8fafc;
            border-bottom-left-radius: 18px;
            border-bottom-right-radius: 18px;
        }
        .btn-cancel {
            padding: 9px 18px;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            font-weight: 600;
            color: #64748b;
            cursor: pointer;
        }
        .btn-confirm {
            padding: 9px 24px;
            background: #059669;
            border: none;
            border-radius: 10px;
            font-weight: 700;
            color: #fff;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(5,150,105,0.2);
        }
        .btn-confirm:hover { background: #047857; }

        @media (max-width: 900px) {
            .week-tabs { grid-template-columns: repeat(2, 1fr); }
            .rpp-meta  { grid-template-columns: repeat(2, 1fr); }
            .rpp-detail-inner { grid-template-columns: 1fr; }
            .rpp-detail-3col { grid-template-columns: 1fr; }
        }
        @media (max-width: 600px) {
            .week-tabs { grid-template-columns: repeat(2, 1fr); gap: 8px; }
            .rpp-card-header { padding: 18px; }
            .rpp-meta { grid-template-columns: repeat(2, 1fr); }
            .rpp-meta-item { padding: 14px 16px; }
            .agenda-list-header { flex-direction: column; gap: 10px; align-items: flex-start; }
            .day-header { padding: 14px 16px 10px; }
            .activity-list { padding: 0 16px 14px; }
        }
    </style>
</head>
<body class="sidebar-mini layout-fixed">
<div class="wrapper">
    <?php include '../includes/navbar.php'; ?>

    <?php include '../includes/sidebar.php'; ?>

    <!-- Content Wrapper -->
    <div class="content-wrapper">
        <!-- Page Header -->
        <div class="content-header">
            <div class="container-fluid">
                <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
                    <div>
                        <h1 style="margin:0; font-size:1.5rem; font-weight:800; color:#1e293b;">Agenda Pembelajaran</h1>
                        <p style="margin:4px 0 0; color:#64748b; font-size:0.875rem;">Rencana Pelaksanaan Pembelajaran (RPP) Mingguan</p>
                    </div>
                    <form action="" method="GET" style="display:flex; align-items:center; gap:10px;">
                        <label style="font-size:0.875rem; color:#64748b; font-weight:600; white-space:nowrap;">Pilih Periode:</label>
                        <input type="month" name="bulan" class="filter-select" value="<?= htmlspecialchars($bulan) ?>" onchange="this.form.submit()" style="width:160px;">
                        <input type="hidden" name="minggu" value="<?= $minggu ?>">
                    </form>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="content">
            <div class="container-fluid">
                <div style="max-width: 1080px; margin: 0 auto;">

                    <!-- WEEK TABS -->
                    <div class="week-tabs">
                        <?php for ($i = 1; $i <= 4; $i++):
                            $wi = getWeekDates($year, $month_num, $i);
                            $isActive = ($minggu == $i);
                        ?>
                        <a href="?bulan=<?= urlencode($bulan) ?>&minggu=<?= $i ?>" class="week-tab <?= $isActive ? 'active' : '' ?>">
                            <strong>Minggu <?= $i ?></strong>
                            <small><?= $wi['start_display'] ?> – <?= $wi['end_display'] ?></small>
                        </a>
                        <?php endfor; ?>
                    </div>

                    <!-- REVAL STATUS BANNER -->
                    <?php if ($id_rppm): 
                        $status = $data_rppm['status'] ?? 'menunggu';
                        $catatan = $data_rppm['catatan_kepsek'] ?? '';
                        $banner_style = '';
                        $banner_icon = '';
                        $status_label = '';

                        if ($status == 'disetujui') {
                            $banner_style = 'background:#ecfdf5; border-left:5px solid #059669; color:#065f46;';
                            $banner_icon  = 'fa-check-circle';
                            $status_label = 'Agenda Terverifikasi (Disetujui)';
                        } elseif ($status == 'revisi') {
                            $banner_style = 'background:#fff1f2; border-left:5px solid #e11d48; color:#9f1239;';
                            $banner_icon  = 'fa-exclamation-triangle';
                            $status_label = 'Terdapat Catatan Revisi';
                        } else {
                            $banner_style = 'background:#fef3c7; border-left:5px solid #d97706; color:#92400e;';
                            $banner_icon  = 'fa-history';
                            $status_label = 'Menunggu Review Kepala Sekolah';
                        }
                    ?>
                    <div style="padding:15px 20px; border-radius:12px; margin-bottom:20px; display:flex; gap:15px; align-items:center; <?= $banner_style ?>">
                        <i class="fas <?= $banner_icon ?> shadow-sm" style="font-size:1.4rem;"></i>
                        <div style="flex:1;">
                            <div style="font-weight:800; font-size:0.95rem;"><?= $status_label ?></div>
                            <?php if ($catatan && ($status == 'revisi' || $status == 'disetujui')): ?>
                                <div style="font-size:0.82rem; margin-top:4px; opacity:0.9;">
                                    <strong>Catatan Kepala Sekolah:</strong> "<?= htmlspecialchars($catatan) ?>"
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($status == 'revisi'): ?>
                                <form action="proses_revisi_rppm.php" method="POST" style="margin-top:12px; display:flex; gap:10px; max-width:600px;">
                                    <input type="hidden" name="id_rppm" value="<?= $id_rppm ?>">
                                    <input type="hidden" name="bulan" value="<?= htmlspecialchars($bulan) ?>">
                                    <input type="hidden" name="minggu" value="<?= $minggu ?>">
                                    <input type="text" name="balasan_guru" class="form-control" placeholder="Tulis pesan ke Kepala Sekolah (Contoh: Sudah diperbaiki)..." style="flex:1; border-radius:8px; border:1px solid #fda4af; padding:8px 12px; font-size:0.85rem;" required>
                                    <button type="submit" class="btn btn-danger" style="border-radius:8px; font-size:0.85rem; font-weight:700; white-space:nowrap; padding:8px 16px;">
                                        <i class="fas fa-paper-plane mr-1"></i> Kirim & Tandai Direvisi
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- RPP SUMMARY CARD -->
                    <div class="rpp-card">
                        <!-- Header -->
                        <div class="rpp-card-header">
                            <div class="rpp-header-left">
                                <div class="rpp-badge">
                                    <i class="fas fa-book-open"></i>
                                    Modul Ajar · Minggu <?= $minggu ?> · <?= $id_months[$month_num] ?> <?= $year ?>
                                </div>
                                <?php if ($tema || !empty($data_rppm['topik'])): ?>
                                <h2><?= htmlspecialchars($data_rppm['topik'] ?: $tema) ?></h2>
                                <p><?= htmlspecialchars($data_rppm['sub_topik'] ?? '') ?><?= !empty($data_rppm['sentra']) ? ' &nbsp;·&nbsp; Sentra: ' . htmlspecialchars($data_rppm['sentra']) : '' ?></p>
                                <?php else: ?>
                                <h2 style="opacity:0.6; font-style:italic;">Tema belum diatur</h2>
                                <p style="opacity:0.6;">Klik + Tambah Kegiatan untuk memulai RPP minggu ini</p>
                                <?php endif; ?>
                            </div>
                            <div class="rpp-header-right">
                                <?php 
                                $has_detail = !empty($data_rppm['tujuan_pembelajaran']) || 
                                              !empty($data_rppm['iktp']) || 
                                              !empty($data_rppm['profil_lulusan']) || 
                                              !empty($data_rppm['nilai_cinta']) || 
                                              !empty($data_rppm['materi_insersi']);
                                if ($has_detail): 
                                ?>
                                <button class="btn-rpp-detail" onclick="toggleDetail()" id="detailBtn">
                                    <i class="fas <?= $has_detail ? 'fa-times' : 'fa-info-circle' ?>"></i> <?= $has_detail ? 'Tutup Detail' : 'Detail RPP' ?>
                                </button>
                                <?php endif; ?>
                             <?php if ($status == 'disetujui'): ?>
                                <button type="button" class="btn-rpp-add" onclick="openKirimModal()" style="background:#fef3c7; color:#92400e; border:1px solid #fcd34d !important;">
                                    <i class="fas fa-paper-plane"></i> Kirim ke Siswa
                                </button>
                                <?php endif; ?>
                                <a href="tambah-agenda.php?bulan=<?= urlencode($bulan) ?>&minggu=<?= $minggu ?>" class="btn-rpp-add">
                                    <i class="fas fa-plus"></i> Tambah Kegiatan
                                </a>
                            </div>
                        </div>

                        <!-- Meta Info Row -->
                        <div class="rpp-meta">
                            <div class="rpp-meta-item">
                                <div class="icon icon-green"><i class="fas fa-school"></i></div>
                                <label>Instansi</label>
                                <span><?= htmlspecialchars($data_rppm['instansi'] ?? 'KB-BA-TPA Restu 2 Malang') ?></span>
                            </div>
                            <div class="rpp-meta-item">
                                <div class="icon icon-blue"><i class="fas fa-users"></i></div>
                                <label>Fase / Kelompok</label>
                                <span><?= htmlspecialchars($data_rppm['fase_kelompok'] ?? 'Fondasi 4–5 tahun') ?></span>
                            </div>
                            <div class="rpp-meta-item">
                                <div class="icon icon-purple"><i class="fas fa-theater-masks"></i></div>
                                <label>Sentra</label>
                                <span><?= htmlspecialchars($data_rppm['sentra'] ?? '—') ?></span>
                            </div>
                            <div class="rpp-meta-item">
                                <div class="icon icon-amber"><i class="fas fa-clock"></i></div>
                                <label>Estimasi Waktu</label>
                                <span><?= htmlspecialchars($data_rppm['estimasi_waktu'] ?? '4 Hari') ?></span>
                            </div>
                        </div>

                        <!-- Collapsible Detail (Open by default if data exists) -->
                        <div class="rpp-detail-panel <?= $has_detail ? 'open' : '' ?>" id="detailPanel">
                            <div class="rpp-detail-inner">
                                <!-- Tujuan Pembelajaran -->
                                <div class="rpp-detail-section">
                                    <h6><i class="fas fa-bullseye"></i> Tujuan Pembelajaran</h6>
                                    <ol class="rpp-detail-list">
                                        <?php
                                        $lines = explode("\n", $data_rppm['tujuan_pembelajaran'] ?? '');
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
                                        $lines2 = explode("\n", $data_rppm['iktp'] ?? '');
                                        foreach ($lines2 as $l) { $l = preg_replace('/^\d+\.\s*/', '', trim($l)); if ($l) echo '<li>' . htmlspecialchars($l) . '</li>'; }
                                        if (!array_filter($lines2)) echo '<li style="color:#cbd5e1">Belum ada indikator</li>';
                                        ?>
                                    </ol>
                                </div>
                                <!-- Bottom 3 columns -->
                                <div class="rpp-detail-3col">
                                    <div class="rpp-sub-section">
                                        <h6><i class="fas fa-graduation-cap" style="color:#7c3aed;margin-right:6px;"></i>Dimensi Profil Lulusan</h6>
                                        <p><?= nl2br(htmlspecialchars($data_rppm['profil_lulusan'] ?? '—')) ?></p>
                                    </div>
                                    <div class="rpp-sub-section">
                                        <h6><i class="fas fa-heart" style="color:#e11d48;margin-right:6px;"></i>Nilai Cinta</h6>
                                        <p><?= nl2br(htmlspecialchars($data_rppm['nilai_cinta'] ?? '—')) ?></p>
                                    </div>
                                    <div class="rpp-sub-section">
                                        <h6><i class="fas fa-puzzle-piece" style="color:#d97706;margin-right:6px;"></i>Materi Insersi</h6>
                                        <p><?= nl2br(htmlspecialchars($data_rppm['materi_insersi'] ?? '—')) ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- DAILY AGENDA LIST -->
                    <div class="agenda-list-card">
                        <div class="agenda-list-header">
                            <h3><i class="fas fa-calendar-week"></i> Rencana Kegiatan Harian</h3>
                            <form action="" method="GET">
                                <input type="hidden" name="bulan" value="<?= htmlspecialchars($bulan) ?>">
                                <input type="hidden" name="minggu" value="<?= $minggu ?>">
                                <select name="id_kelas" class="filter-select" onchange="this.form.submit()">
                                    <?php
                                    $id_user = $_SESSION['user_id'];
                                    $rk = mysqli_query($koneksi, "SELECT * FROM tb_kelas WHERE id_guru = '$id_user' ORDER BY nama_kelas ASC");
                                    if(mysqli_num_rows($rk) > 1): ?>
                                        <option value="">Semua Kelas</option>
                                    <?php endif; ?>
                                    <?php while ($k = mysqli_fetch_assoc($rk)): ?>
                                        <option value="<?= $k['id_kelas'] ?>" <?= $id_kelas_filter == $k['id_kelas'] ? 'selected' : '' ?>><?= htmlspecialchars($k['nama_kelas']) ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </form>
                        </div>

                        <?php if (empty($agendas)): ?>
                        <div class="empty-agenda">
                            <div class="empty-agenda-icon"><i class="fas fa-calendar-plus"></i></div>
                            <h5>Belum ada kegiatan untuk minggu ini</h5>
                            <p>Tambahkan rencana kegiatan harian sesuai dengan RPP yang telah disiapkan.</p>
                            <a href="tambah-agenda.php?bulan=<?= urlencode($bulan) ?>&minggu=<?= $minggu ?>"
                               style="display:inline-flex; align-items:center; gap:8px; background:linear-gradient(135deg,#065f46,#059669); color:#fff; padding:11px 22px; border-radius:12px; font-weight:600; font-size:0.875rem; text-decoration:none;">
                               <i class="fas fa-plus"></i> Tambah Kegiatan Pertama
                            </a>
                        </div>
                        <?php else: ?>
                        <?php foreach ($agendas as $tanggal => $items):
                            $ts   = strtotime($tanggal);
                            $day  = $id_days[date('l', $ts)] ?? date('D', $ts);
                            $date = date('j', $ts) . ' ' . ($id_months[date('m', $ts)] ?? date('M', $ts)) . ' ' . date('Y', $ts);
                            $focus = $items[0]['fokus'] ?? '';
                        ?>
                        <div class="day-block">
                            <div class="day-header">
                                <div class="day-circle"><?= $day ?></div>
                                <div class="day-info">
                                    <h5><?= $date ?></h5>
                                    <?php if ($focus): ?>
                                    <span class="day-focus-pill"><i class="fas fa-star" style="font-size:0.65rem;"></i> <?= htmlspecialchars($focus) ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="activity-list">
                                <?php foreach ($items as $a): ?>
                                <div class="activity-item">
                                    <div class="activity-item-icon"><i class="fas fa-chalkboard"></i></div>
                                    <div class="activity-item-body">
                                        <h6><?= htmlspecialchars($a['nama_kegiatan']) ?></h6>
                                        <div style="font-size:0.85rem; color:#475569; margin-top:8px; line-height:1.6;">
                                            <?php if (!empty($a['bahan_alat'])): ?>
                                            <div style="margin-bottom:6px;"><strong style="color:#059669;">Bahan & Alat:</strong><br><?= nl2br(htmlspecialchars($a['bahan_alat'])) ?></div>
                                            <?php endif; ?>
                                            <?php if (!empty($a['kalimat_pemantik'])): ?>
                                            <div><strong style="color:#e11d48;">Kalimat Pemantik:</strong><br><?= nl2br(htmlspecialchars($a['kalimat_pemantik'])) ?></div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="activity-actions">
                                        <a href="edit-agenda.php?id=<?= $a['id_agenda'] ?>" class="btn-icon btn-edit" title="Edit"><i class="fas fa-pencil-alt"></i></a>
                                        <a href="proses_aksi_agenda.php?aksi=hapus&id=<?= $a['id_agenda'] ?>&bulan=<?= urlencode($bulan) ?>" class="btn-icon btn-del" title="Hapus" onclick="return confirm('Yakin hapus kegiatan ini?')"><i class="fas fa-trash-alt"></i></a>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </div>

                    <!-- PRINT BUTTON (BOTTOM) -->
                    <div style="text-align:center; margin: 40px 0 20px;">
                        <a href="../cetak-agenda.php?bulan=<?= urlencode($bulan) ?>&minggu=<?= $minggu ?>&id_kelas=<?= $id_kelas_own ?>" 
                           target="_blank" 
                           style="display:inline-flex; align-items:center; gap:12px; background:#1e293b; color:#fff; padding:14px 30px; border-radius:15px; font-weight:700; text-decoration:none; transition:all 0.3s; box-shadow:0 10px 25px rgba(30,41,59,0.2);">
                            <i class="fas fa-print" style="font-size:1.1rem;"></i>
                            Cetak Laporan Agenda Pembelajaran (PDF)
                        </a>
                        <p style="margin-top:10px; color:#94a3b8; font-size:0.85rem;">Klik untuk membuka jendela cetak versi profesional.</p>
                    </div>

                </div><!-- /max-width -->
            </div>
        </div>
    </div>

    <footer class="main-footer"><strong>Copyright &copy; 2026 SIPANDA-KB-BA-TPA Restu 2 Malang.</strong> All rights reserved.</footer>
</div>

<script src="../js/script.js"></script>
<script>
function toggleDetail() {
    const panel = document.getElementById('detailPanel');
    const btn   = document.getElementById('detailBtn');
    if(!panel || !btn) return;
    const isOpen = panel.classList.toggle('open');
    btn.innerHTML = isOpen
        ? '<i class="fas fa-times"></i> Tutup Detail'
        : '<i class="fas fa-info-circle"></i> Detail RPP';
}

function openKirimModal() {
    document.getElementById('kirimModal').style.display = 'block';
}

function closeKirimModal() {
    document.getElementById('kirimModal').style.display = 'none';
}

function openResetModal() {
    document.getElementById('resetKirimModal').style.display = 'block';
}

function closeResetModal() {
    document.getElementById('resetKirimModal').style.display = 'none';
}

function selectAllStudents(source) {
    checkboxes = document.getElementsByName('student_ids[]');
    for(var i=0, n=checkboxes.length;i<n;i++) {
        checkboxes[i].checked = source.checked;
    }
}

window.onclick = function(event) {
    if (event.target == document.getElementById('kirimModal')) {
        closeKirimModal();
    }
    if (event.target == document.getElementById('resetKirimModal')) {
        closeResetModal();
    }
}
</script>

<!-- KIRIM MODAL -->
<div id="kirimModal" class="custom-modal">
    <div class="modal-content">
        <form action="proses_kirim_agenda.php" method="POST">
            <input type="hidden" name="id_rppm" value="<?= $id_rppm ?>">
            <input type="hidden" name="bulan" value="<?= htmlspecialchars($bulan) ?>">
            <input type="hidden" name="minggu" value="<?= $minggu ?>">
            
            <div class="modal-header">
                <h4><i class="fas fa-paper-plane" style="color:#059669; margin-right:8px;"></i> Kirim ke Siswa</h4>
                <button type="button" onclick="closeKirimModal()" style="background:none; border:none; font-size:1.2rem; color:#94a3b8; cursor:pointer;">&times;</button>
            </div>
            
            <div class="modal-body">
                <p style="font-size:0.875rem; color:#64748b; margin-bottom:15px;">Pilih siswa yang akan dikirimi agenda minggu ini (Kelas <?= htmlspecialchars($nama_kelas_own) ?>):</p>
                
                <div class="student-item" style="border-bottom:1px solid #f1f5f9; margin-bottom:10px; background:#f8fafc;">
                    <input type="checkbox" id="selectAll" onclick="selectAllStudents(this)">
                    <label for="selectAll" style="font-weight:700; color:#059669;">Pilih Semua Siswa</label>
                </div>
                
                <?php if (empty($siswa_list)): ?>
                    <p style="text-align:center; padding:20px; color:#94a3b8;">Tidak ada data siswa aktif di kelas ini.</p>
                <?php else: ?>
                    <?php foreach ($siswa_list as $s): 
                        $isSent = in_array($s['id'], $rppm_sent_to);
                    ?>
                    <div class="student-item">
                        <input type="checkbox" name="student_ids[]" value="<?= $s['id'] ?>" id="s_<?= $s['id'] ?>" <?= $isSent ? 'checked' : '' ?>>
                        <label for="s_<?= $s['id'] ?>">
                            <?= htmlspecialchars($s['nama_siswa']) ?>
                            <?php if ($isSent): ?>
                                <span class="sent-badge"><i class="fas fa-check"></i> Sudah Terkirim</span>
                            <?php endif; ?>
                        </label>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            

            <div class="modal-footer" style="justify-content:space-between;">
                <button type="button" onclick="openResetModal()" style="padding:9px 16px; background:#fff1f2; color:#e11d48; border:1px solid #fecdd3; border-radius:10px; font-weight:700; cursor:pointer; display:inline-flex; align-items:center; gap:7px; font-size:0.85rem;" <?= empty($rppm_sent_to)?'disabled title=\"Belum ada yang dikirim\"':'' ?>>
                    <i class="fas fa-undo-alt"></i> Reset Pengiriman
                </button>
                <div style="display:flex; gap:10px;">
                    <button type="button" class="btn-cancel" onclick="closeKirimModal()">Batal</button>
                    <button type="submit" class="btn-confirm" <?= empty($siswa_list)?'disabled':'' ?>>Kirim Sekarang</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- RESET PENGIRIMAN MODAL -->
<div id="resetKirimModal" class="custom-modal">
    <div class="modal-content" style="max-width:420px;">
        <div class="modal-header">
            <h4><i class="fas fa-exclamation-triangle" style="color:#e11d48; margin-right:8px;"></i> Reset Pengiriman</h4>
            <button type="button" onclick="closeResetModal()" style="background:none; border:none; font-size:1.2rem; color:#94a3b8; cursor:pointer;">&times;</button>
        </div>
        <div class="modal-body" style="max-height:auto; overflow:visible;">
            <p style="font-size:0.9rem; color:#475569; line-height:1.65; margin:0;">
                Apakah kamu yakin ingin <strong style="color:#e11d48;">mereset status pengiriman</strong> agenda minggu ini?
            </p>
            <p style="font-size:0.85rem; color:#94a3b8; margin-top:10px; padding:12px; background:#fff1f2; border-radius:10px; border-left:3px solid #e11d48;">
                <i class="fas fa-info-circle" style="margin-right:6px;"></i>
                Setelah direset, agenda <strong>tidak akan muncul</strong> di halaman orang tua — sampai kamu kirim ulang. Rencana kegiatan tidak akan terhapus.
            </p>
        </div>
        <div class="modal-footer">
            <form action="proses_reset_kirim_agenda.php" method="POST" style="display:contents;">
                <input type="hidden" name="id_rppm" value="<?= $id_rppm ?>">
                <input type="hidden" name="bulan" value="<?= htmlspecialchars($bulan) ?>">
                <input type="hidden" name="minggu" value="<?= $minggu ?>">
                <button type="button" class="btn-cancel" onclick="closeResetModal()">Batal</button>
                <button type="submit" style="padding:9px 20px; background:#e11d48; border:none; border-radius:10px; font-weight:700; color:#fff; cursor:pointer; box-shadow:0 4px 12px rgba(225,29,72,0.25);">
                    <i class="fas fa-undo-alt"></i> Ya, Reset Sekarang
                </button>
            </form>
        </div>
    </div>
</div>

</body>
</html>
