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
    $bulan_ind = $ind_months[$mn];
    $bulan = $year . '-' . $mn;
}
$minggu = $_GET['minggu'] ?? ''; // Empty means show all
// ============================================================
// 1. Fetch Selected Student Info
// ============================================================
$esc_s = mysqli_real_escape_string($koneksi, $id_siswa_selected);
$esc_ind = mysqli_real_escape_string($koneksi, $bulan_ind);

$res_info = mysqli_query($koneksi, "
    SELECT s.nama_siswa, k.nama_kelas, g.nama_guru
    FROM tb_siswa s 
    JOIN tb_kelas k ON s.id_kelas = k.id_kelas
    LEFT JOIN tb_guru g ON k.id_guru = g.id_user
    WHERE s.id = '$esc_s'
");
$student_info = mysqli_fetch_assoc($res_info);

// ============================================================
// 2. Fetch ALL catatan for the selected month (semua minggu + bulanan)
// ============================================================
$esc_ind = mysqli_real_escape_string($koneksi, $bulan_ind);

$cond_minggu = "";
if ($minggu !== '') {
    $cond_minggu = " AND minggu = '" . mysqli_real_escape_string($koneksi, $minggu) . "'";
}

$q_all = "SELECT catatan_umum, minggu, foto_dokumentasi 
          FROM tb_perkembangan 
          WHERE id_siswa = '$esc_s' 
            AND bulan = '$esc_ind'
            $cond_minggu
          ORDER BY CASE WHEN minggu IS NULL THEN 99 ELSE minggu END ASC";

$res_all = mysqli_query($koneksi, $q_all);
$all_catatan = [];
if ($res_all) {
    while ($r = mysqli_fetch_assoc($res_all)) {
        $all_catatan[] = $r;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catatan Anekdot Anak - SIPANDA</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .filter-section { background: #fff; border-radius: 16px; padding: 20px 25px; margin-bottom: 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.06); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 15px; }
        .periode-badge { background: #f0fdf4; border-left: 4px solid #10b981; padding: 10px 18px; border-radius: 10px; }
        .periode-badge label { display: block; color: #065f46; font-size: 0.7rem; text-transform: uppercase; font-weight: 700; margin: 0 0 2px; }
        .periode-badge b { color: #065f46; font-size: 1rem; }
        .custom-input { padding: 10px 14px; border: 1.5px solid #e2e8f0; border-radius: 10px; font-size: 0.9rem; background: #fff; outline: none; }

        .student-header { display: flex; align-items: center; gap: 15px; padding: 25px 30px; background: #fff; border-radius: 16px; margin-bottom: 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.06); }
        .student-header .icon { font-size: 2rem; color: #10b981; background: #f0fdf4; padding: 15px; border-radius: 12px; }
        .student-header h2 { margin: 0; font-size: 1.3rem; font-weight: 800; color: #1e293b; }
        .student-header p { margin: 4px 0 0; color: #64748b; font-size: 0.85rem; font-weight: 600; }

        .catatan-timeline { display: flex; flex-direction: column; gap: 20px; }
        .catatan-entry { background: #fff; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.06); overflow: hidden; }
        .catatan-entry-header { padding: 15px 25px; display: flex; align-items: center; gap: 12px; border-bottom: 1px solid #f1f5f9; }
        .catatan-entry-header .period-icon { width: 36px; height: 36px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 0.8rem; font-weight: 800; }
        .catatan-entry-header h4 { margin: 0; font-size: 0.95rem; font-weight: 800; color: #1e293b; }
        .catatan-entry-body { padding: 20px 25px; font-size: 1rem; color: #334155; line-height: 1.8; white-space: pre-wrap; }

        .empty-state { background: #fff; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.06); text-align: center; padding: 60px; color: #94a3b8; }
        @media (max-width: 768px) {
            .filter-section { padding: 15px; flex-direction: column; align-items: stretch; }
            .periode-badge { margin-bottom: 10px; }
            .student-header { padding: 15px 20px; flex-direction: column; text-align: center; }
            .student-header .icon { margin-bottom: 10px; padding: 12px; }
            .catatan-entry-header { padding: 12px 15px; }
            .catatan-entry-body { padding: 15px; font-size: 0.95rem; }
            .doc-thumb { width: 100% !important; height: 140px !important; }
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
                <h1 style="margin:0; font-size:1.4rem; font-weight:800; color:#1e293b;">Catatan Anekdot Anak</h1>
                <p style="margin:4px 0 0; color:#64748b; font-size:0.875rem;">Pantau catatan anekdot perkembangan anak dari guru.</p>
            </div>
        </div>

        <div class="content">
            <div class="container-fluid">

                <!-- Period Filter -->
                <form action="" method="GET">
                    <div class="filter-section">
                        <div class="periode-badge">
                            <label>Menampilkan Catatan:</label>
                            <b><?= $bulan_ind ?> <?= $year ?> <?= $minggu ? ' - Minggu ' . $minggu : '' ?></b>
                        </div>
                        <div style="display:flex; gap:10px; align-items:flex-end;">
                            <div>
                                <label style="display:block; font-size:0.7rem; font-weight:700; color:#64748b; text-transform:uppercase; margin-bottom:5px;">Pilih Bulan</label>
                                <input type="month" name="bulan" class="custom-input" value="<?= $bulan ?>" onchange="this.form.submit()">
                            </div>
                            <div>
                                <label style="display:block; font-size:0.7rem; font-weight:700; color:#64748b; text-transform:uppercase; margin-bottom:5px;">Pilih Minggu</label>
                                <select name="minggu" class="custom-input" onchange="this.form.submit()">
                                    <option value="">-- Semua Catatan --</option>
                                    <option value="1" <?= $minggu=='1'?'selected':'' ?>>Minggu 1</option>
                                    <option value="2" <?= $minggu=='2'?'selected':'' ?>>Minggu 2</option>
                                    <option value="3" <?= $minggu=='3'?'selected':'' ?>>Minggu 3</option>
                                    <option value="4" <?= $minggu=='4'?'selected':'' ?>>Minggu 4</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </form>

                <!-- Student Header -->
                <div class="student-header">
                    <div class="icon"><i class="fas fa-child"></i></div>
                    <div>
                        <h2><?= htmlspecialchars($student_info['nama_siswa'] ?? '-') ?></h2>
                        <p>Kelas: <?= htmlspecialchars($student_info['nama_kelas'] ?? '-') ?> &nbsp;·&nbsp; Wali Kelas: <?= htmlspecialchars($student_info['nama_guru'] ?? '-') ?></p>
                    </div>
                </div>

                <!-- Catatan Timeline -->
                <?php if (count($all_catatan) > 0): ?>
                <div class="catatan-timeline">
                    <?php foreach ($all_catatan as $catatan):
                        $is_bulanan = ($catatan['minggu'] === null || $catatan['minggu'] === '');
                        $label = $is_bulanan ? 'Ringkasan Bulanan' : 'Minggu ' . $catatan['minggu'];
                        $icon_bg = $is_bulanan ? '#ecfdf5' : '#eff6ff';
                        $icon_color = $is_bulanan ? '#059669' : '#2563eb';
                        $icon_class = $is_bulanan ? 'fa-calendar-check' : 'fa-calendar-week';
                    ?>
                    <div class="catatan-entry">
                        <div class="catatan-entry-header">
                            <div class="period-icon" style="background:<?= $icon_bg ?>; color:<?= $icon_color ?>;">
                                <i class="fas <?= $icon_class ?>"></i>
                            </div>
                            <h4><?= $label ?> &mdash; <?= $bulan_ind ?> <?= $year ?></h4>
                        </div>
                        <div class="catatan-entry-body">
                            <?= nl2br(htmlspecialchars($catatan['catatan_umum'])) ?>
                            <?php if (!empty($catatan['foto_dokumentasi'])): ?>
                                <div style="margin-top: 15px; display:flex; gap:12px; flex-wrap:wrap;">
                                    <?php 
                                    $fotos = explode(',', $catatan['foto_dokumentasi']);
                                    foreach($fotos as $f):
                                        $f = trim($f); if(empty($f)) continue;
                                        $ext = strtolower(pathinfo($f, PATHINFO_EXTENSION));
                                        $is_img = in_array($ext, ['jpg','jpeg','png','gif']);
                                    ?>
                                        <?php if ($is_img): ?>
                                            <a href="../uploads/dokumentasi/<?= htmlspecialchars($f) ?>" target="_blank" class="doc-thumb" style="display:inline-block; border-radius:12px; overflow:hidden; border:1px solid #e2e8f0; box-shadow: 0 4px 10px rgba(0,0,0,0.05); width:150px; height:110px;">
                                                <img src="../uploads/dokumentasi/<?= htmlspecialchars($f) ?>" alt="Dokumentasi" style="width:100%; height:100%; display:block; object-fit:cover;">
                                            </a>
                                        <?php else: ?>
                                            <a href="../uploads/dokumentasi/<?= htmlspecialchars($f) ?>" target="_blank" class="badge badge-info doc-thumb" style="font-size: 0.85rem; padding: 8px 12px; text-decoration:none; display:inline-flex; align-items:center; gap:8px; background-color:#3b82f6; color:#fff; border-radius:8px; height:110px; width:150px; justify-content:center; flex-direction:column;">
                                                <i class="fas fa-file-alt" style="font-size:1.2rem;"></i> 
                                                <span>Dokumen</span>
                                            </a>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-comment-slash"></i>
                    <p style="margin:0; font-size:1rem; font-weight:600;">Belum ada catatan untuk bulan <b><?= $bulan_ind ?> <?= $year ?></b>.</p>
                    <p style="margin:8px 0 0; font-size:0.85rem;">Guru belum menuliskan catatan anekdot untuk periode ini.</p>
                </div>
                <?php endif; ?>



            </div>
        </div>
    </div>
</div>
<script src="../js/script.js"></script>
</body>
</html>
