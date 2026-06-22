<?php
include '../includes/cek_login.php';
include '../includes/koneksi.php';

// ============================================================
// Params & Helpers
// ============================================================
$ind_months = [
    '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April', '05' => 'Mei', '06' => 'Juni',
    '07' => 'Juli', '08' => 'Agustus', '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
];

$bulan_param = $_GET['bulan'] ?? date('Y-m');
if (preg_match('/^\d{4}-\d{2}$/', $bulan_param)) {
    $year = substr($bulan_param, 0, 4);
    $mn = substr($bulan_param, 5, 2);
    $bulan_ind = $ind_months[$mn];
    $bulan = $bulan_param;
} else {
    $mn = date('m'); $year = date('Y');
    $bulan_ind = $_GET['bulan'] ?? $ind_months[$mn];
    $bulan = $year . '-' . $mn;
}
$minggu = $_GET['minggu'] ?? '1';
$id_kelas_selected = $_GET['id_kelas'] ?? '';
$id_siswa_selected = $_GET['id_siswa'] ?? '';
$tanggal_filter = $_GET['tanggal_filter'] ?? '';

// ============================================================
// 1. Fetch Lists for Filter
// ============================================================
$user_id = $_SESSION['user_id'];
$res_my_kelas = mysqli_query($koneksi, "SELECT * FROM tb_kelas WHERE id_guru = '$user_id'");
$kelas_all = [];
while ($k = mysqli_fetch_assoc($res_my_kelas)) $kelas_all[] = $k;

if (count($kelas_all) == 1 && empty($id_kelas_selected)) {
    $id_kelas_selected = $kelas_all[0]['id_kelas'];
}

$siswa_in_kelas = [];
if ($id_kelas_selected) {
    $esc_k = mysqli_real_escape_string($koneksi, $id_kelas_selected);
    $res_s = mysqli_query($koneksi, "SELECT id, nama_siswa FROM tb_siswa WHERE id_kelas = '$esc_k' AND status = 'aktif' ORDER BY nama_siswa ASC");
    while ($s = mysqli_fetch_assoc($res_s)) $siswa_in_kelas[] = $s;
}

// ============================================================
// 2. Fetch Selected Student Info
// ============================================================
$student_info = null;
if ($id_siswa_selected) {
    $esc_s = mysqli_real_escape_string($koneksi, $id_siswa_selected);
    $res_info = mysqli_query($koneksi, "
        SELECT s.nama_siswa, k.nama_kelas
        FROM tb_siswa s 
        JOIN tb_kelas k ON s.id_kelas = k.id_kelas
        WHERE s.id = '$esc_s'
    ");
    $student_info = mysqli_fetch_assoc($res_info);
}

// ============================================================
// 3. Fetch History Catatan
// ============================================================
$history_catatan = [];
if ($id_siswa_selected) {
    $esc_ind = mysqli_real_escape_string($koneksi, $bulan_ind);
    $q_hist = "SELECT * FROM tb_perkembangan WHERE id_siswa = '$id_siswa_selected' AND bulan = '$esc_ind'";
    if (!empty($tanggal_filter)) {
        $esc_tgl = mysqli_real_escape_string($koneksi, $tanggal_filter);
        $q_hist .= " AND tanggal = '$esc_tgl'";
    }
    $q_hist .= " ORDER BY CASE WHEN minggu IS NULL THEN 99 ELSE minggu END ASC, tanggal ASC, id_perkembangan DESC";
    $res_hist = mysqli_query($koneksi, $q_hist);
    while ($r = mysqli_fetch_assoc($res_hist)) $history_catatan[] = $r;
}

function getIndoDay($date) {
    if (!$date) return '';
    $days = ['Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'];
    return $days[date('l', strtotime($date))];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catatan Anekdot - SIPANDA</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .filter-section { background: #fff; border-radius: 16px; padding: 25px; margin-bottom: 25px; box-shadow: 0 4px 20px rgba(0,0,0,0.06); }
        .grid-filters { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 15px; }
        .filter-group label { display: block; font-size: 0.72rem; font-weight: 700; color: #64748b; text-transform: uppercase; margin-bottom: 8px; }
        .custom-select, .custom-input { width: 100%; padding: 10px 14px; border: 1.5px solid #e2e8f0; border-radius: 10px; font-size: 0.9rem; background: #fff; outline: none; }
        .narrative-card { background: #fff; border-radius: 16px; box-shadow: 0 4px 25px rgba(0,0,0,0.08); padding: 30px; }
        .narrative-textarea { width: 100%; border: 1.5px solid #e2e8f0; border-radius: 12px; padding: 20px; font-size: 1rem; min-height: 250px; font-family: inherit; line-height: 1.6; resize: vertical; }
        .narrative-textarea:focus { border-color: #059669; background: #f0fdf4; outline: none; }
        .btn-save { background: #059669; color: #fff; border: none; padding: 12px 30px; border-radius: 12px; font-weight: 700; cursor: pointer; display: flex; align-items: center; gap: 10px; font-size: 1rem; transition: all 0.2s; }
        .btn-save:hover { background: #047857; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(5,150,105,0.3); }
        .student-header { display: flex; align-items: center; gap: 15px; margin-bottom: 20px; }
        .student-header i { font-size: 2rem; color: #059669; background: #ecfdf5; padding: 15px; border-radius: 12px; }
        .student-header h2 { margin: 0; font-size: 1.4rem; font-weight: 800; color: #1e293b; }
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
                <h1 style="margin:0; font-size:1.4rem; font-weight:800; color:#1e293b;">Catatan Anekdot Siswa</h1>
                <p style="margin:4px 0 0; color:#64748b; font-size:0.875rem;">Berikan kesimpulan naratif atas catatan anekdot anak.</p>
            </div>
        </div>

        <div class="content">
            <div class="container-fluid">
                <form action="" method="GET">
                    <div class="filter-section">
                        <div class="grid-filters">
                            <div class="filter-group">
                                <label>Bulan / Tahun</label>
                                <input type="month" name="bulan" class="custom-input" value="<?= $bulan ?>" onchange="this.form.submit()">
                            </div>
                            <div class="filter-group">
                                <label>Minggu (Opsional)</label>
                                <select name="minggu" class="custom-select" onchange="this.form.submit()">
                                    <option value="1" <?= $minggu=='1'?'selected':'' ?>>Minggu 1</option>
                                    <option value="2" <?= $minggu=='2'?'selected':'' ?>>Minggu 2</option>
                                    <option value="3" <?= $minggu=='3'?'selected':'' ?>>Minggu 3</option>
                                    <option value="4" <?= $minggu=='4'?'selected':'' ?>>Minggu 4</option>
                                </select>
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
                            <div class="filter-group">
                                <label>Cari Per Hari (Opsional)</label>
                                <div style="position:relative;">
                                    <input type="date" name="tanggal_filter" class="custom-input" value="<?= $tanggal_filter ?>" onchange="this.form.submit()">
                                    <?php if(!empty($tanggal_filter)): ?>
                                        <button type="button" onclick="this.previousElementSibling.value=''; this.form.submit()" style="position:absolute; right:10px; top:50%; transform:translateY(-50%); background:none; border:none; color:#94a3b8; cursor:pointer;"><i class="fas fa-times-circle"></i></button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

                <?php if ($student_info): ?>
                    <form action="proses_aksi_perkembangan.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="id_siswa" value="<?= $id_siswa_selected ?>">
                        <input type="hidden" name="id_kelas" value="<?= $id_kelas_selected ?>">
                        <input type="hidden" name="bulan" value="<?= $bulan_ind ?>">
                        <input type="hidden" name="bulan_raw" value="<?= $bulan ?>">
                        <input type="hidden" name="minggu" value="<?= $minggu ?>">

                        <div class="narrative-card">
                            <?php if(isset($_GET['status']) && $_GET['status'] == 'success'): ?>
                                <div style="background:#ecfdf5; color:#059669; padding:12px 20px; border-radius:12px; margin-bottom:20px; font-weight:600; border:1px solid #10b981;">
                                    <i class="fas fa-check-circle"></i> Catatan berhasil disimpan!
                                </div>
                            <?php endif; ?>

                            <div class="student-header">
                                <i class="fas fa-user-edit"></i>
                                <div>
                                    <h2><?= htmlspecialchars($student_info['nama_siswa']) ?></h2>
                                    <p style="margin:0; color:#64748b; font-size:1rem; font-weight:600;">
                                        <?= $bulan_ind ?> <?= $year ?> &nbsp;·&nbsp; Minggu <?= htmlspecialchars($minggu) ?>
                                    </p>
                                </div>
                            </div>

                            <div style="margin-bottom: 25px; display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                                <div class="filter-group">
                                    <label style="color:#475569;">Tanggal Kejadian (Opsional)</label>
                                    <input type="date" name="tanggal" class="custom-input" id="input-tanggal">
                                </div>
                            </div>

                            <!-- AI Narrative Assistant -->
                            <div class="ai-assistant-container" style="background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); border: 1.5px dashed #059669; border-radius: 12px; padding: 20px; margin-bottom: 25px;">
                                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 12px;">
                                    <i class="fas fa-wand-magic-sparkles" style="color: #059669; font-size: 1.2rem;"></i>
                                    <span style="font-weight: 800; color: #065f46; font-size: 0.95rem;">Bantuan Narasi AI (Beta)</span>
                                </div>
                                <div style="display: flex; gap: 10px;">
                                    <input type="text" id="ai-keywords" class="custom-input" placeholder="Contoh: aktif bertanya, mandiri makan..." style="flex: 1; border-color: #059669;">
                                    <button type="button" id="btn-generate-ai" class="btn-save" style="padding: 10px 20px; font-size: 0.9rem; white-space: nowrap;">
                                        <i class="fas fa-robot"></i> Generate AI
                                    </button>
                                </div>
                                <div id="ai-loading" style="display: none; margin-top: 10px; font-size: 0.85rem; color: #059669; align-items: center; gap: 8px;">
                                    <i class="fas fa-spinner fa-spin"></i> Merancang narasi terbaik...
                                </div>
                            </div>

                            <label style="display:block; font-size:0.85rem; font-weight:700; color:#475569; margin-bottom:12px;">Catatan Anekdot & Capaian Belajar:</label>
                            <textarea name="catatan" class="narrative-textarea" placeholder="Tuliskan catatan anekdot anak di sini..."></textarea>
                            
                            <div style="margin-top:20px;">
                                <label style="display:block; font-size:0.85rem; font-weight:700; color:#475569; margin-bottom:12px;">Foto Dokumentasi (Opsional):</label>
                                <input type="file" name="foto_dokumentasi[]" class="custom-input" accept="image/*, .pdf, .doc, .docx" multiple>
                                <small style="color: #64748b; margin-top:5px; display:block;">Format: JPG, PNG, PDF, DOC, DOCX. Maks: 5MB per file.</small>
                            </div>
                            
                            <div style="margin-top:25px; display:flex; justify-content:flex-end;">
                                <button type="submit" class="btn-save">
                                    <i class="fas fa-save"></i> Simpan Catatan
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- History Timeline Section -->
                    <?php if (count($history_catatan) > 0): ?>
                        <div class="narrative-card" style="margin-top: 25px; background: #f8fafc; border: 1px solid #e2e8f0; box-shadow: none;">
                            <h4 style="font-size: 1.1rem; font-weight: 800; color: #334155; margin-bottom: 20px; border-bottom: 2px solid #e2e8f0; padding-bottom: 10px;">
                                <i class="fas fa-history text-secondary mr-2"></i> Riwayat Catatan Bulan <?= $bulan_ind ?>
                            </h4>
                            <div style="display: flex; flex-direction: column; gap: 15px;">
                                <?php foreach ($history_catatan as $hist): 
                                    $label = 'Minggu ' . $hist['minggu'];
                                    $is_current = ($hist['minggu'] == $minggu);
                                    if(empty($hist['catatan_umum'])) continue;
                                ?>
                                    <div style="background: #fff; border-left: 4px solid <?= $is_current?'#3b82f6':'#10b981' ?>; padding: 15px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.02);">
                                        <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:8px;">
                                            <h5 style="margin: 0; font-size: 0.85rem; font-weight: 800; color: <?= $is_current?'#2563eb':'#059669' ?>; text-transform: uppercase;">
                                                Catatan <?= $label ?> 
                                                <?php if(!empty($hist['tanggal'])): ?>
                                                    &nbsp;·&nbsp; <span style="color:#64748b;"><?= getIndoDay($hist['tanggal']) ?>, <?= date('d/m/Y', strtotime($hist['tanggal'])) ?></span>
                                                <?php endif; ?>
                                            </h5>
                                        </div>
                                        <div style="font-size: 0.95rem; color: #475569; line-height: 1.6; white-space: pre-wrap; margin-bottom: 10px;">
                                            <?= nl2br(htmlspecialchars($hist['catatan_umum'])) ?>
                                        </div>
                                        <div style="display:flex; gap:10px; flex-wrap:wrap;">
                                            <?php 
                                            $fotos = explode(',', $hist['foto_dokumentasi'] ?? '');
                                            foreach($fotos as $fh): 
                                                $fh = trim($fh); if(empty($fh)) continue;
                                                $ext = strtolower(pathinfo($fh, PATHINFO_EXTENSION));
                                                $is_img = in_array($ext, ['jpg','jpeg','png','gif']);
                                            ?>
                                                <a href="../uploads/dokumentasi/<?= htmlspecialchars($fh) ?>" target="_blank" style="display:inline-block; border-radius:8px; overflow:hidden; border:1px solid #e2e8f0; width:100px; height:75px;">
                                                    <?php if($is_img): ?>
                                                        <img src="../uploads/dokumentasi/<?= htmlspecialchars($fh) ?>" style="width:100%; height:100%; object-fit:cover;">
                                                    <?php else: ?>
                                                        <div style="width:100%; height:100%; background:#f1f5f9; display:flex; align-items:center; justify-content:center; color:#64748b; font-size:0.7rem;"><i class="fas fa-file-alt"></i> File</div>
                                                    <?php endif; ?>
                                                </a>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                <?php else: ?>
                    <div class="narrative-card">
                        <div class="empty-state">
                            <i class="fas fa-comment-dots"></i>
                            <p>Silakan pilih <strong>Periode</strong>, <strong>Kelas</strong>, dan <strong>Nama Siswa</strong> <br> untuk mulai menulis catatan anekdot.</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<script src="../js/script.js"></script>
<script>
document.getElementById('btn-generate-ai')?.addEventListener('click', async function() {
    const keywords = document.getElementById('ai-keywords').value.trim();
    const btn = this;
    const loading = document.getElementById('ai-loading');
    const textarea = document.querySelector('textarea[name="catatan"]');
    
    if (!keywords) {
        alert('Silakan masukkan kata kunci terlebih dahulu.');
        return;
    }

    const data = {
        keywords: keywords,
        nama_siswa: "<?= addslashes($student_info['nama_siswa'] ?? '') ?>",
        bulan: "<?= addslashes($bulan_ind) ?>",
        minggu: "<?= addslashes($minggu) ?>",
        tanggal: document.getElementById('input-tanggal').value
    };

    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
    loading.style.display = 'flex';

    try {
        const response = await fetch('api_generate_narrative.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        });

        const result = await response.json();

        if (result.success) {
            if (textarea.value.trim() !== "") {
                if (confirm('Sudah ada catatan yang tertulis. Apakah Anda ingin menggantinya dengan hasil AI?')) {
                    textarea.value = result.narrative;
                } else {
                    textarea.value += "\n\n" + result.narrative;
                }
            } else {
                textarea.value = result.narrative;
            }
            document.getElementById('ai-keywords').value = '';
        } else {
            alert('Error: ' + result.message);
        }
    } catch (error) {
        console.error('AI Generation Error:', error);
        alert('Terjadi kesalahan teknis saat menghubungi server.');
    } finally {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-robot"></i> Generate AI';
        loading.style.display = 'none';
    }
});
</script>
</body>
</html>