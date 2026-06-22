<?php
include '../includes/cek_login.php';
include '../includes/koneksi.php';

// ============================================================
// Migration Check
// ============================================================
mysqli_query($koneksi, "
CREATE TABLE IF NOT EXISTS `tb_penilaian` (
  `id_penilaian` INT AUTO_INCREMENT PRIMARY KEY,
  `id_siswa`     INT NOT NULL,
  `id_rppm`      INT NOT NULL,
  `iktp_index`   SMALLINT NOT NULL DEFAULT 0,
  `nama_iktp`    VARCHAR(255) DEFAULT NULL,
  `muncul`       TINYINT(1) DEFAULT NULL,
  `catatan`      TEXT DEFAULT NULL,
  `updated_at`   TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `uq_siswa_rppm_iktp` (`id_siswa`,`id_rppm`,`iktp_index`, `nama_iktp`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

$check_col = mysqli_query($koneksi, "SHOW COLUMNS FROM `tb_penilaian` LIKE 'nama_iktp'");
if (mysqli_num_rows($check_col) == 0) {
    mysqli_query($koneksi, "ALTER TABLE `tb_penilaian` ADD `nama_iktp` VARCHAR(255) DEFAULT NULL;");
}
$check_key = mysqli_query($koneksi, "SHOW INDEX FROM `tb_penilaian` WHERE Key_name = 'uq_siswa_rppm_iktp'");
$key_cols = [];
while($row = mysqli_fetch_assoc($check_key)) $key_cols[] = $row['Column_name'];
if(!in_array('nama_iktp', $key_cols)) {
    mysqli_query($koneksi, "ALTER TABLE `tb_penilaian` DROP INDEX `uq_siswa_rppm_iktp` ;");
    mysqli_query($koneksi, "ALTER TABLE `tb_penilaian` ADD UNIQUE KEY `uq_siswa_rppm_iktp` (`id_siswa`,`id_rppm`,`iktp_index`, `nama_iktp`);");
}

// ============================================================
// Params & Helpers
// ============================================================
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
$id_kelas_selected = $_GET['id_kelas'] ?? '';
$id_siswa_selected = $_GET['id_siswa'] ?? '';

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
// 2. Fetch Lists for Filter
// ============================================================
$user_id = $_SESSION['user_id'];
$res_my_kelas = mysqli_query($koneksi, "SELECT * FROM tb_kelas WHERE id_guru = '$user_id'");
$kelas_all = [];
while($k = mysqli_fetch_assoc($res_my_kelas)) $kelas_all[] = $k;

// If only one class, auto-select it
if (count($kelas_all) == 1 && empty($id_kelas_selected)) {
    $id_kelas_selected = $kelas_all[0]['id_kelas'];
}

// Students in selected class
$siswa_in_kelas = [];
if ($id_kelas_selected) {
    $esc_k = mysqli_real_escape_string($koneksi, $id_kelas_selected);
    $res_s = mysqli_query($koneksi, "SELECT id, nama_siswa FROM tb_siswa WHERE id_kelas = '$esc_k' AND status = 'aktif' ORDER BY nama_siswa ASC");
    while($s = mysqli_fetch_assoc($res_s)) $siswa_in_kelas[] = $s;
}

// ============================================================
// 3. Fetch Selected Student & Teacher Info
// ============================================================
$student_info = null;
if ($id_siswa_selected) {
    $esc_s = mysqli_real_escape_string($koneksi, $id_siswa_selected);
    $res_info = mysqli_query($koneksi, "
        SELECT s.nama_siswa, k.nama_kelas, g.nama_guru
        FROM tb_siswa s 
        JOIN tb_kelas k ON s.id_kelas = k.id_kelas
        LEFT JOIN tb_guru g ON k.id_guru = g.id_user
        WHERE s.id = '$esc_s'
    ");
    $student_info = mysqli_fetch_assoc($res_info);
}

// ============================================================
// 4. Fetch Evaluation Results for Selected Student
// ============================================================
$eval_results = [];
if ($id_siswa_selected && $id_rppm) {
    $res_eval = mysqli_query($koneksi, "SELECT * FROM tb_penilaian WHERE id_siswa = '$id_siswa_selected' AND id_rppm = '$id_rppm'");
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
    <title>Penilaian Perkembangan - SIPANDA</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .filter-section { background: #fff; border-radius: 16px; padding: 25px; margin-bottom: 25px; box-shadow: 0 4px 20px rgba(0,0,0,0.06); }
        .grid-filters { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; }
        .filter-group label { display: block; font-size: 0.72rem; font-weight: 700; color: #64748b; text-transform: uppercase; margin-bottom: 8px; }
        .custom-select { width: 100%; padding: 10px 14px; border: 1.5px solid #e2e8f0; border-radius: 10px; font-size: 0.9rem; background: #fff; outline: none; }
        .custom-select:focus { border-color: #059669; }

        .period-info-badge { background: #f1f5f9; border-left: 4px solid #059669; padding: 12px 18px; border-radius: 10px; display: flex; align-items: center; gap: 15px; grid-column: span 2; }
        .period-info-badge label { margin: 0; color: #64748b; font-size: 0.7rem; text-transform: uppercase; font-weight: 700; display: block; }
        .period-info-badge b { color: #1e293b; font-size: 1rem; }

        .btn-create { display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; background: #059669; color: #fff; border: none; border-radius: 10px; font-size: 0.875rem; font-weight: 700; text-decoration: none; box-shadow: 0 4px 12px rgba(5,150,105,0.3); }
        
        .student-hero { background: linear-gradient(135deg, #1e3a5f, #2563eb); color: #fff; border-radius: 16px; padding: 25px 30px; margin-bottom: 25px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 20px rgba(37,99,235,0.25); }
        .student-hero-content { display: flex; align-items: center; gap: 20px; }
        .student-avatar { width: 60px; height: 60px; background: rgba(255,255,255,0.2); border: 2px solid rgba(255,255,255,0.3); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.8rem; }
        .student-info-main h2 { margin: 0; font-size: 1.4rem; font-weight: 800; }
        .student-info-meta { margin-top: 5px; font-size: 0.85rem; display: flex; gap: 15px; opacity: 0.9; }
        .meta-item { display: flex; align-items: center; gap: 6px; }

        .eval-card { background: #fff; border-radius: 16px; box-shadow: 0 4px 25px rgba(0,0,0,0.08); overflow: hidden; }
        .eval-card-header { padding: 20px 25px; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center; background: #f8fafc; }
        .btn-save { background: #2563eb; color: #fff; border: none; padding: 12px 30px; border-radius: 12px; font-weight: 700; font-size: 0.9rem; cursor: pointer; display: flex; align-items: center; gap: 10px; box-shadow: 0 4px 14px rgba(37,99,235,0.4); }

        .iktp-item { padding: 20px 25px; border-bottom: 1px solid #f1f5f9; display: grid; grid-template-columns: 1fr 200px 250px; gap: 30px; align-items: center; }
        .iktp-item:last-child { border-bottom: none; }
        .iktp-text { font-size: 0.95rem; color: #1e293b; font-weight: 700; line-height: 1.5; }
        
        .toggle-group { display: flex; gap: 8px; justify-content: center; }
        .toggle-btn { padding: 8px 16px; border: 1.5px solid #e2e8f0; border-radius: 10px; font-size: 0.75rem; font-weight: 800; cursor: pointer; transition: all 0.2s; width: 90px; }
        .btn-m.active { background: #16a34a; color: #fff; border-color: #16a34a; box-shadow: 0 4px 10px rgba(22,163,74,0.2); }
        .btn-t.active { background: #dc2626; color: #fff; border-color: #dc2626; box-shadow: 0 4px 10px rgba(220,38,38,0.2); }
        
        .catatan-box { width: 100%; padding: 10px 14px; border: 1.5px solid #e2e8f0; border-radius: 10px; font-size: 0.85rem; min-height: 44px; font-family: inherit; }
        .catatan-box:focus { border-color: #059669; background: #f0fdf4; }

        .empty-state { text-align: center; padding: 60px; color: #64748b; }
        .empty-state i { font-size: 4rem; opacity: 0.15; margin-bottom: 20px; }
    </style>
</head>
<body class="sidebar-mini layout-fixed">
<div class="wrapper">
    <?php include '../includes/navbar.php'; ?>

    <?php include '../includes/sidebar.php'; ?>

    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div style="display:flex; justify-content:space-between; align-items:center;">
                    <div>
                        <h1 style="margin:0; font-size:1.4rem; font-weight:800; color:#1e293b;">Penilaian Perkembangan</h1>
                        <p style="margin:4px 0 0; color:#64748b; font-size:0.875rem;">Input Hasil Capaian Pembelajaran Siswa</p>
                    </div>
                    <div>
                        <!-- Guru can manage indicators if they have a class -->
                        <?php if($id_kelas_selected): ?>
                        <a href="tambah-penilaian.php?bulan=<?= $bulan ?>&minggu=<?= $minggu ?>" class="btn-create">
                            <i class="fas fa-edit"></i> Atur Umpan Balik
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="container-fluid">
                <!-- Filter Bar -->
                <form action="" method="GET">
                    <div class="filter-section">
                        <div class="grid-filters">
                            <div class="period-info-badge">
                                <div style="border-right:1px solid #e2e8f0; padding-right:15px;">
                                    <label>Bulan / Tahun</label>
                                    <b><?= htmlspecialchars($bulan_ind) ?> <?= $year ?></b>
                                    <input type="hidden" name="bulan" value="<?= $bulan ?>">
                                </div>
                                <div>
                                    <label>Minggu Ke-</label>
                                    <?php list($sd,$ed) = weekDates($year,$mn,$minggu); ?>
                                    <b>Minggu <?= $minggu ?> (<?= $sd ?>–<?= $ed ?>)</b>
                                    <input type="hidden" name="minggu" value="<?= $minggu ?>">
                                </div>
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
                                <label>Pilih Siswa</label>
                                <select name="id_siswa" class="custom-select" onchange="this.form.submit()" <?= !$id_kelas_selected?'disabled':'' ?>>
                                    <option value="">-- Pilih Siswa --</option>
                                    <?php foreach ($siswa_in_kelas as $s): ?>
                                    <option value="<?= $s['id'] ?>" <?= $id_siswa_selected==$s['id']?'selected':'' ?>><?= htmlspecialchars($s['nama_siswa']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </form>

                <?php if ($student_info): ?>
                    <!-- Student Summary Card -->
                    <div class="student-hero">
                        <div class="student-hero-content">
                            <div class="student-avatar"><i class="fas fa-user-graduate"></i></div>
                            <div class="student-info-main">
                                <h2><?= htmlspecialchars($student_info['nama_siswa']) ?></h2>
                                <div class="student-info-meta">
                                    <div class="meta-item"><i class="fas fa-school"></i> <?= htmlspecialchars($student_info['nama_kelas']) ?></div>
                                    <div class="meta-item"><i class="fas fa-chalkboard-teacher"></i> Wali Kelas: <?= htmlspecialchars($student_info['nama_guru'] ?: 'Belum ditunjuk') ?></div>
                                </div>
                            </div>
                        </div>
                        <div style="text-align:right;">
                            <div style="font-size:0.75rem; opacity:0.8; text-transform:uppercase; font-weight:700;">Periode Aktif</div>
                            <div style="font-size:1rem; font-weight:800;"><?= $bulan_ind ?>, Minggu <?= $minggu ?></div>
                        </div>
                    </div>

                    <!-- Evaluation Table -->
                    <form action="proses_aksi_penilaian.php" method="POST">
                        <input type="hidden" name="id_siswa" value="<?= $id_siswa_selected ?>">
                        <input type="hidden" name="id_rppm" value="<?= $id_rppm ?>">
                        <input type="hidden" name="id_kelas" value="<?= $id_kelas_selected ?>">
                        <input type="hidden" name="bulan" value="<?= $bulan ?>">
                        <input type="hidden" name="minggu" value="<?= $minggu ?>">

                        <div class="eval-card">
                            <div class="eval-card-header">
                                <h3 style="margin:0; font-size:1.1rem; font-weight:700;"><i class="fas fa-clipboard-check"></i> Lembar Penilaian Harian Siswa</h3>
                                <button type="submit" class="btn-save"><i class="fas fa-save"></i> Simpan Hasil Penilaian</button>
                            </div>
                            
                            <?php if (empty($iktp_list)): ?>
                                <div class="empty-state">
                                    <i class="fas fa-file-signature"></i>
                                    <p>Umpan balik belum dibuat untuk periode ini.<br>
                                    <a href="tambah-penilaian.php?bulan=<?= $bulan ?>&minggu=<?= $minggu ?>" style="color:#2563eb; font-weight:800; text-decoration:none;">Buat Sekarang &rarr;</a></p>
                                </div>
                            <?php else: ?>
                                <?php foreach ($iktp_list as $iktp): 
                                    $res = $eval_results[$iktp] ?? [];
                                    $muncul = $res['muncul'] ?? null;
                                ?>
                                <div class="iktp-item">
                                    <div class="iktp-text"><?= htmlspecialchars($iktp) ?></div>
                                    <div class="toggle-group">
                                        <input type="hidden" name="muncul[<?= $id_siswa_selected ?>][<?= htmlspecialchars($iktp) ?>]" value="<?= $muncul ?>" id="m_<?= $id_siswa_selected ?>_<?= md5($iktp) ?>">
                                        <button type="button" class="toggle-btn btn-m <?= ($muncul === '1' || $muncul === 1)?'active':'' ?>" onclick="setVal('<?= $id_siswa_selected ?>', '<?= md5($iktp) ?>', 1, this)">✓ Muncul</button>
                                        <button type="button" class="toggle-btn btn-t <?= ($muncul === '0' || $muncul === 0)?'active':'' ?>" onclick="setVal('<?= $id_siswa_selected ?>', '<?= md5($iktp) ?>', 0, this)">✗ Tidak</button>
                                    </div>
                                    <textarea name="catatan[<?= $id_siswa_selected ?>][<?= htmlspecialchars($iktp) ?>]" class="catatan-box" placeholder="Ketik catatan observasi..."><?= htmlspecialchars($res['catatan']??'') ?></textarea>
                                </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </form>
                <?php else: ?>
                    <div class="eval-card">
                        <div class="empty-state">
                            <i class="fas fa-user-check"></i>
                            <p>Silakan pilih <strong>Kelas</strong> dan <strong>Nama Siswa</strong> <br> untuk mulai melakukan penilaian.</p>
                        </div>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
    <footer class="main-footer"><strong>Copyright &copy; 2026 SIPANDA.</strong></footer>
</div>

<script>
function setVal(sid, iktp_hash, val, btn) {
    const input = document.getElementById('m_' + sid + '_' + iktp_hash);
    const group = btn.parentElement;
    
    if (btn.classList.contains('active')) {
        btn.classList.remove('active');
        input.value = '';
    } else {
        group.querySelectorAll('.toggle-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        input.value = val;
    }
}
</script>
<script src="../js/script.js"></script>
</body>
</html>
