<?php
include '../includes/cek_login.php';
include '../includes/koneksi.php';

// ============================================================
// Ensure tb_pengumuman table exists
// ============================================================
mysqli_query($koneksi, "CREATE TABLE IF NOT EXISTS tb_pengumuman (
    id_pengumuman INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    konten TEXT NOT NULL,
    kategori ENUM('Penting', 'Informasi', 'Kegiatan') DEFAULT 'Informasi',
    id_pengguna INT,
    tgl_post TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('Aktif', 'Arsip') DEFAULT 'Aktif',
    file_lampiran VARCHAR(255) DEFAULT NULL,
    is_revisi TINYINT(1) DEFAULT 0,
    revisi_at TIMESTAMP NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

// Fetch teacher's managed classes
$id_user = $_SESSION['user_id'] ?? 0;
$res_my_classes = mysqli_query($koneksi, "SELECT id_kelas FROM tb_kelas WHERE id_guru = '$id_user'");
$my_class_ids = [];
while($cl = mysqli_fetch_assoc($res_my_classes)) $my_class_ids[] = $cl['id_kelas'];
$class_in_clause = !empty($my_class_ids) ? implode(',', $my_class_ids) : '0';

// Fetch Announcements with filtering
$query_peng = "SELECT p.*, u.nama_lengkap as penulis, k.nama_kelas
               FROM tb_pengumuman p 
               LEFT JOIN tb_pengguna u ON p.id_pengguna = u.id 
               LEFT JOIN tb_kelas k ON p.id_kelas = k.id_kelas
               WHERE p.status = 'Aktif' 
               AND (
                   p.target_tipe = 'semua' 
                   OR (p.target_tipe = 'kelas' AND p.id_kelas IN ($class_in_clause))
                   OR p.id_pengguna = '$id_user'
               )
               ORDER BY p.tgl_post DESC";
$res_peng = mysqli_query($koneksi, $query_peng);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pengumuman - SIPANDA</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .announcement-card { background: #fff; border-radius: 12px; box-shadow: 0 2px 12px rgba(0,0,0,0.06); padding: 20px; margin-bottom: 20px; border-left: 5px solid #059669; transition: transform 0.2s; }
        .announcement-card:hover { transform: translateY(-2px); box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .badge { padding: 5px 10px; border-radius: 6px; font-size: 0.7rem; font-weight: 700; text-transform: uppercase; }
        .badge-penting { background: #fee2e2; color: #dc2626; }
        .badge-info { background: #e0f2fe; color: #0369a1; }
        .badge-kegiatan { background: #fef3c7; color: #d97706; }
        .badge-revisi { background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; }
        .card-meta { font-size: 0.8rem; color: #64748b; margin-top: 10px; display: flex; gap: 15px; }
        .btn-add { background: #059669; color: #fff; padding: 10px 20px; border-radius: 10px; text-decoration: none; font-weight: 700; font-size: 0.875rem; box-shadow: 0 4px 12px rgba(5,150,105,0.3); }
        .btn-action { width: 32px; height: 32px; border-radius: 8px; border: none; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 0.85rem; color: #fff; }
        .btn-edit { background: #d97706; }
        .btn-delete { background: #dc2626; }

        /* Modal Styles */
        .modal-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1050; align-items: center; justify-content: center; backdrop-filter: blur(4px); }
        .modal-content-custom { background: #fff; width: 90%; max-width: 600px; border-radius: 16px; padding: 30px; position: relative; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); animation: slideDown 0.3s ease-out; }
        .btn-close-modal { position: absolute; top: 15px; right: 20px; background: none; border: none; font-size: 1.8rem; color: #94a3b8; cursor: pointer; transition: color 0.2s; }
        .btn-close-modal:hover { color: #334155; }
        .btn-detail { background: #f1f5f9; color: #0f172a; padding: 8px 16px; border-radius: 8px; font-size: 0.85rem; font-weight: 600; cursor: pointer; border: none; transition: all 0.2s; margin-top: 5px; }
        .btn-detail:hover { background: #e2e8f0; transform: translateY(-1px); box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        @keyframes slideDown { from { transform: translateY(-20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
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
                        <h1 style="margin:0; font-size:1.4rem; font-weight:800; color:#1e293b;">Pengumuman</h1>
                        <p style="margin:4px 0 0; color:#64748b; font-size:0.875rem;">Kelola Informasi & Berita Terbaru</p>
                    </div>
                    <a href="tambah-pengumuman.php" class="btn-add"><i class="fas fa-plus-circle"></i> Tambah Pengumuman</a>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="container-fluid">
                <?php if (mysqli_num_rows($res_peng) == 0): ?>
                    <div class="card p-5 text-center" style="background: #fff; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                        <i class="fas fa-bullhorn" style="font-size: 3rem; color: #e2e8f0; margin-bottom: 20px;"></i>
                        <h2 style="color: #64748b; font-size: 1.2rem;">Belum ada pengumuman</h2>
                        <p class="text-muted">Gunakan tombol di atas untuk membuat pengumuman pertama Anda.</p>
                    </div>
                <?php else: ?>
                    <?php while($p = mysqli_fetch_assoc($res_peng)): 
                        $badge_class = 'badge-info';
                        if($p['kategori'] == 'Penting') $badge_class = 'badge-penting';
                        if($p['kategori'] == 'Kegiatan') $badge_class = 'badge-kegiatan';
                    ?>
                    <div class="announcement-card" style="<?= $p['kategori'] == 'Penting' ? 'border-left-color: #dc2626;' : '' ?>">
                        <div style="display:flex; justify-content:space-between; align-items:start;">
                            <div>
                                <span class="badge <?= $badge_class ?>"><?= $p['kategori'] ?></span>
                                <?php if($p['is_revisi']): ?>
                                    <span class="badge badge-revisi"><i class="fas fa-sync-alt"></i> Revisi</span>
                                <?php endif; ?>
                                <span class="badge" style="background: #f1f5f9; color: #475569;">
                                    <i class="fas fa-users"></i> 
                                    <?php 
                                    if($p['target_tipe'] == 'semua') echo 'Semua';
                                    elseif($p['target_tipe'] == 'guru') echo 'Khusus Guru & Staf';
                                    elseif($p['target_tipe'] == 'kelas') echo 'Kelas: ' . htmlspecialchars($p['nama_kelas']);
                                    ?>
                                </span>
                                <h3 style="margin:10px 0 5px; font-size:1.1rem; font-weight:700; color:#0f172a;"><?= htmlspecialchars($p['judul']) ?></h3>
                                <p style="color:#475569; line-height:1.5; margin-bottom:10px;">
                                    <?php 
                                    $k = htmlspecialchars($p['konten']);
                                    echo strlen($k) > 150 ? nl2br(substr($k, 0, 150)).'...' : nl2br($k);
                                    ?>
                                </p>
                                <button class="btn-detail" onclick="openDetailModal(<?= $p['id_pengumuman'] ?>)"><i class="fas fa-eye" style="margin-right: 5px;"></i> Lihat Detail</button>
                            </div>
                            <div style="display:flex; gap:8px;">
                                <a href="edit-pengumuman.php?id=<?= $p['id_pengumuman'] ?>" class="btn-action btn-edit"><i class="fas fa-edit"></i></a>
                                <a href="proses_aksi_pengumuman.php?aksi=hapus&id=<?= $p['id_pengumuman'] ?>" class="btn-action btn-delete" onclick="return confirm('Hapus pengumuman ini?')"><i class="fas fa-trash"></i></a>
                            </div>
                        </div>
                        <div class="card-meta">
                            <span><i class="fas fa-calendar-alt"></i> <?= date('d M Y', strtotime($p['tgl_post'])) ?></span>
                            <span><i class="fas fa-user-edit"></i> <?= htmlspecialchars($p['penulis'] ?: 'Admin') ?></span>
                        </div>
                    </div>

                    <!-- Modal -->
                    <div id="modal-<?= $p['id_pengumuman'] ?>" class="modal-overlay">
                        <div class="modal-content-custom">
                            <button class="btn-close-modal" onclick="closeDetailModal(<?= $p['id_pengumuman'] ?>)">&times;</button>
                            <span class="badge <?= $badge_class ?>"><?= $p['kategori'] ?></span>
                            <?php if($p['is_revisi']): ?>
                                <span class="badge badge-revisi"><i class="fas fa-sync-alt"></i> Revisi</span>
                            <?php endif; ?>
                            <h3 style="margin:15px 0 15px; font-size:1.4rem; font-weight:800; color:#0f172a;"><?= htmlspecialchars($p['judul']) ?></h3>
                            <div style="color:#334155; line-height:1.7; font-size:1rem; margin-bottom:15px; max-height: 400px; overflow-y:auto; padding-right:10px;">
                                <?= nl2br($k) ?>
                            </div>
                            <?php if(!empty($p['file_lampiran'])): 
                                $ext = strtolower(pathinfo($p['file_lampiran'], PATHINFO_EXTENSION));
                                $file_path = "../uploads/pengumuman/" . htmlspecialchars($p['file_lampiran']);
                            ?>
                            <div style="margin-bottom: 25px;">
                                <span style="font-size: 0.85rem; color: #64748b; display: block; margin-bottom: 8px; font-weight: 700; text-transform: uppercase;">Pratinjau Lampiran</span>
                                <?php if(in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])): ?>
                                    <div style="border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; background: #f8fafc; text-align: center; display: flex; justify-content: center; align-items: center; min-height: 200px;">
                                        <img src="<?= $file_path ?>" alt="Lampiran" style="max-width: 100%; height: auto; max-height: 350px; border-radius: 4px;">
                                    </div>
                                    <div style="margin-top: 10px; text-align: right;">
                                        <a href="<?= $file_path ?>" download class="btn-detail" style="display:inline-block; text-decoration:none; background: #059669; color: #fff;"><i class="fas fa-download"></i> Unduh Gambar</a>
                                    </div>
                                <?php elseif($ext == 'pdf'): ?>
                                    <div style="border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; height: 350px;">
                                        <iframe src="<?= $file_path ?>" width="100%" height="100%" style="border:none;"></iframe>
                                    </div>
                                    <div style="margin-top: 10px; text-align: right;">
                                        <a href="<?= $file_path ?>" download class="btn-detail" style="display:inline-block; text-decoration:none; background: #059669; color: #fff;"><i class="fas fa-download"></i> Unduh PDF</a>
                                    </div>
                                <?php else: ?>
                                    <div style="padding: 15px; background: #f8fafc; border-radius: 8px; border: 1px solid #e2e8f0; display: inline-block;">
                                        <span style="font-size: 0.85rem; color: #64748b; display: block; margin-bottom: 5px; font-weight: 600;">File dokumen tidak dapat dipratinjau (<?= strtoupper($ext) ?>)</span>
                                        <a href="<?= $file_path ?>" target="_blank" style="color: #059669; font-weight: 700; text-decoration: none; font-size: 0.95rem; display: flex; align-items: center; gap: 8px;">
                                            <i class="fas fa-file-download"></i> Unduh Dokumen
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <?php endif; ?>
                            <div class="card-meta" style="border-top: 1px solid #e2e8f0; padding-top: 15px; margin-top:0;">
                                <span><i class="fas fa-calendar-alt"></i> Diposting: <?= date('d F Y', strtotime($p['tgl_post'])) ?></span>
                                <?php if($p['is_revisi']): ?>
                                    <span style="color: #64748b;"><i class="fas fa-sync-alt"></i> Direvisi: <strong><?= date('d F Y, H:i', strtotime($p['revisi_at'])) ?> WIB</strong></span>
                                <?php endif; ?>
                                <span><i class="fas fa-user-edit"></i> Dikan oleh: <strong style="color:#0f172a;"><?= htmlspecialchars($p['penulis'] ?: 'Admin') ?></strong></span>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <footer class="main-footer"><strong>Copyright &copy; 2026 SIPANDA.</strong></footer>
</div>
<script src="../js/script.js"></script>
<script>
    function openDetailModal(id) {
        document.getElementById('modal-' + id).style.display = 'flex';
        document.body.style.overflow = 'hidden'; 
    }
    function closeDetailModal(id) {
        document.getElementById('modal-' + id).style.display = 'none';
        document.body.style.overflow = 'auto';
    }
    
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-open modal if ?id= is in URL
        const urlParams = new URLSearchParams(window.location.search);
        const id = urlParams.get('id');
        if(id) {
            const modal = document.getElementById('modal-' + id);
            if(modal) {
                openDetailModal(id);
            }
        }
        
        // Close modal clicking outside
        window.onclick = function(event) {
            if (event.target.classList.contains('modal-overlay')) {
                event.target.style.display = 'none';
                document.body.style.overflow = 'auto';
            }
        }
    });
</script>
</body>
</html>
