<?php
include '../includes/cek_login.php';
include '../includes/koneksi.php';

// Fetch pending requests
$query = "SELECT p.*, s.nama_siswa as nama_lama, s.nis, s.tanggal_lahir as tgl_lama, s.nama_ayah as ortu_lama, s.foto as foto_lama 
          FROM tb_pengajuan_profil p
          JOIN tb_siswa s ON p.id_siswa = s.id
          WHERE p.status_pengajuan = 'Pending'
          ORDER BY p.created_at DESC";
$result = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Persetujuan Profil - Admin SIPANDA</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .comparison-table { width: 100%; border-collapse: collapse; font-size: 0.85rem; }
        .comparison-table th { background: #f8fafc; padding: 10px; text-align: left; border: 1px solid #e2e8f0; }
        .comparison-table td { padding: 10px; border: 1px solid #e2e8f0; vertical-align: top; }
        .old-data { color: #64748b; text-decoration: line-through; display: block; font-size: 0.75rem; }
        .new-data { color: #059669; font-weight: 700; display: block; }
        .diff-changed { background: #ecfdf5; padding: 2px 5px; border-radius: 4px; }
        .foto-preview { width: 60px; height: 60px; object-fit: cover; border-radius: 8px; border: 2px solid #e2e8f0; }
    </style>
</head>
<body class="sidebar-mini layout-fixed">
    <div class="wrapper">
        <?php include '../includes/navbar.php'; ?>
        <?php include '../includes/sidebar.php'; ?>

        <div class="content-wrapper">
            <div class="content-header">
                <div class="container-fluid">
                    <h1 class="m-0"><i class="fas fa-user-check mr-2"></i> Persetujuan Perubahan Profil</h1>
                </div>
            </div>

            <div class="content">
                <div class="container-fluid">
                    <div class="card">
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>Siswa (NIS)</th>
                                            <th>Perubahan Data</th>
                                            <th>Foto</th>
                                            <th>Waktu Pengajuan</th>
                                            <th style="width: 200px; text-align: center;">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (mysqli_num_rows($result) > 0): ?>
                                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                                <tr>
                                                    <td>
                                                        <div style="font-weight: 800;"><?= htmlspecialchars($row['nama_lama']) ?></div>
                                                        <div class="text-muted small">NIS: <?= htmlspecialchars($row['nis']) ?></div>
                                                    </td>
                                                    <td>
                                                        <div class="mb-2">
                                                            <label class="small text-muted mb-0 d-block">Nama Siswa:</label>
                                                            <?php if ($row['nama_lama'] != $row['nama_siswa']): ?>
                                                                <span class="old-data"><?= htmlspecialchars($row['nama_lama']) ?></span>
                                                                <span class="new-data diff-changed"><?= htmlspecialchars($row['nama_siswa']) ?></span>
                                                            <?php else: ?>
                                                                <span class="text-muted"><?= htmlspecialchars($row['nama_lama']) ?></span>
                                                            <?php endif; ?>
                                                        </div>
                                                        <div class="mb-2">
                                                            <label class="small text-muted mb-0 d-block">Tgl Lahir:</label>
                                                            <?php if ($row['tgl_lama'] != $row['tanggal_lahir']): ?>
                                                                <span class="old-data"><?= date('d/m/Y', strtotime($row['tgl_lama'])) ?></span>
                                                                <span class="new-data diff-changed"><?= date('d/m/Y', strtotime($row['tanggal_lahir'])) ?></span>
                                                            <?php else: ?>
                                                                <span class="text-muted"><?= date('d/m/Y', strtotime($row['tgl_lama'])) ?></span>
                                                            <?php endif; ?>
                                                        </div>
                                                        <div>
                                                            <label class="small text-muted mb-0 d-block">Orang Tua:</label>
                                                            <?php if ($row['ortu_lama'] != $row['nama_ortu']): ?>
                                                                <span class="old-data"><?= htmlspecialchars($row['ortu_lama']) ?></span>
                                                                <span class="new-data diff-changed"><?= htmlspecialchars($row['nama_ortu']) ?></span>
                                                            <?php else: ?>
                                                                <span class="text-muted"><?= htmlspecialchars($row['ortu_lama']) ?></span>
                                                            <?php endif; ?>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <?php if ($row['foto']): ?>
                                                            <div class="d-flex align-items-center gap-2">
                                                                <div class="text-center">
                                                                    <small class="text-muted d-block">Lama</small>
                                                                    <img src="../img/siswa/<?= !empty($row['foto_lama']) ? $row['foto_lama'] : 'default.jpg' ?>" class="foto-preview">
                                                                </div>
                                                                <div class="text-center">
                                                                    <i class="fas fa-arrow-right text-success mx-2"></i>
                                                                </div>
                                                                <div class="text-center">
                                                                    <small class="text-success d-block" style="font-weight:700">Baru</small>
                                                                    <img src="../img/siswa/<?= $row['foto'] ?>" class="foto-preview">
                                                                </div>
                                                            </div>
                                                        <?php else: ?>
                                                            <span class="text-muted small">Tidak ada perubahan foto</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <div class="small"><?= date('d/m/Y H:i', strtotime($row['created_at'])) ?></div>
                                                    </td>
                                                    <td style="text-align: center;">
                                                        <form action="proses_persetujuan_profil.php" method="POST" id="form-<?= $row['id'] ?>">
                                                            <input type="hidden" name="id_pengajuan" value="<?= $row['id'] ?>">
                                                            <div style="margin-bottom: 8px;">
                                                                <button type="submit" name="aksi" value="setujui" class="btn btn-sm btn-success w-100 mb-1" style="font-weight:700;">
                                                                    <i class="fas fa-check"></i> Setujui
                                                                </button>
                                                            </div>
                                                            <div>
                                                                <input type="text" name="catatan_admin" class="form-control form-control-sm mb-1" placeholder="Alasan jika ditolak...">
                                                                <button type="submit" name="aksi" value="tolak" class="btn btn-sm btn-danger w-100" style="font-weight:700;" onclick="return confirm('Tolak pengajuan ini?')">
                                                                    <i class="fas fa-times"></i> Tolak
                                                                </button>
                                                            </div>
                                                        </form>
                                                    </td>
                                                </tr>
                                            <?php endwhile; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="5" style="text-align: center; padding: 50px; color: #94a3b8;">
                                                    <i class="fas fa-check-circle fa-3x mb-3" style="color: #ecfdf5;"></i>
                                                    <p>Tidak ada pengajuan perubahan profil yang perlu disetujui.</p>
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <footer class="main-footer">
            <strong>Copyright &copy; 2026 SIPANDA.</strong> All rights reserved.
        </footer>
    </div>
    <script src="../js/script.js"></script>
</body>
</html>
