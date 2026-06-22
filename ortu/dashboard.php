<?php
include '../includes/cek_login.php';
include '../includes/koneksi.php';

$id_siswa = $_SESSION['id_siswa'] ?? null;
$nama_ortu = $_SESSION['nama_lengkap'];

// Ambil data anak
$siswa = null;
if ($id_siswa) {
    $q_siswa = mysqli_query($koneksi, "SELECT s.*, k.nama_kelas FROM tb_siswa s LEFT JOIN tb_kelas k ON s.id_kelas = k.id_kelas WHERE s.id = '$id_siswa'");
    $siswa = mysqli_fetch_assoc($q_siswa);
}


// Ambil pengumuman terbaru
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Orang Tua - SIPANDA</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        :root {
            --primary-color: #10b981;
            --secondary-color: #059669;
            --bg-glass: rgba(255, 255, 255, 0.9);
        }
        /* Harmonized Style with Guru/Admin */
        .profile-header-card { background: #fff; border-radius: 12px; padding: 20px; border: 1px solid #e2e8f0; margin-bottom: 25px; display: flex; align-items: center; gap: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
        .avatar-box { position: relative; width: 60px; height: 60px; }
        .avatar-img { width: 100%; height: 100%; border-radius: 50%; object-fit: cover; border: 2px solid #ecfdf5; }
        .profile-txt h2 { margin: 0; font-size: 1.15rem; font-weight: 800; color: #1e293b; }
        .profile-txt p { margin: 2px 0 0; font-size: 0.8rem; color: #64748b; }
        
        .child-icon-circle {
            width: 60px; height: 60px; background: #f0fdf4; color: #10b981;
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem; flex-shrink: 0; border: 1px solid #d1fae5;
        }

        @media (max-width: 576px) {
            .profile-header-card { flex-direction: column; text-align: center; padding: 20px 15px; gap: 12px; }
            .profile-txt h2 { font-size: 1.15rem; }
            .profile-txt p { font-size: 0.75rem; }
            .content-header h1 { font-size: 1.25rem !important; margin-bottom: 2px; }
            .content-header p { font-size: 0.8rem; }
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
                    <h1 class="m-0">Selamat Datang, <?= $nama_ortu ?></h1>
                    <p class="text-muted">Pantau perkembangan pendidikan anak Anda di sini.</p>
                </div>
            </div>

            <div class="content">
                <div class="container-fluid">
                    <!-- Student Information (Harmonized) -->
                    <?php if ($siswa): ?>
                    <div class="profile-header-card">
                        <div class="child-icon-circle">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                        <div class="profile-txt">
                            <h2><?= htmlspecialchars($siswa['nama_siswa']) ?></h2>
                            <p>NIS: <b><?= htmlspecialchars($siswa['nis']) ?></b> · Kelas: <b><?= htmlspecialchars($siswa['nama_kelas'] ?? 'Belum Ditentukan') ?></b></p>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Small Boxes (Mirrors Guru/Admin) -->
                        <div class="col-lg-3 col-sm-6">
                            <div class="small-box bg-info">
                                <div class="inner">
                                    <h3><i class="fas fa-star"></i></h3>
                                    <p>Penilaian</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-star"></i>
                                </div>
                                <a href="penilaian.php" class="small-box-footer">Lihat Laporan <i class="fas fa-arrow-circle-right"></i></a>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="small-box bg-success">
                                <div class="inner">
                                    <h3><i class="fas fa-comment-dots"></i></h3>
                                    <p>Catatan Anak</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-comment-dots"></i>
                                </div>
                                <a href="perkembangan.php" class="small-box-footer">Buka Catatan Anekdot <i class="fas fa-arrow-circle-right"></i></a>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="small-box bg-warning">
                                <div class="inner">
                                    <h3><i class="fas fa-calendar-alt"></i></h3>
                                    <p>Agenda</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-calendar-alt"></i>
                                </div>
                                <a href="agenda.php" class="small-box-footer">Buka Agenda <i class="fas fa-arrow-circle-right"></i></a>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="small-box bg-danger">
                                <div class="inner">
                                    <h3><i class="fas fa-user"></i></h3>
                                    <p>Profil Siswa</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-user-graduate"></i>
                                </div>
                                <a href="data-siswa.php" class="small-box-footer">Lihat Profil <i class="fas fa-arrow-circle-right"></i></a>
                            </div>
                        </div>
                    </div>

                    <?php else: ?>
                    <div class="row">
                        <div class="col-12">
                            <div class="alert alert-warning" style="border-radius: 12px; border: 1px solid #fde68a; background: #fffbeb; padding: 15px 20px; color: #92400e;">
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <i class="fas fa-exclamation-circle" style="font-size: 1.25rem;"></i>
                                    <p style="margin: 0; font-weight: 600; font-size: 0.9rem;">Akun Anda belum terhubung dengan data siswa. Silakan hubungi Administrasi sekolah.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <div class="row mt-2">
                        <!-- Bottom Content Section -->
                        <div class="col-lg-8">
                            <div class="card h-100">
                                <div class="card-header border-0">
                                    <h3 class="card-title" style="font-weight: 700; margin:0;"><i class="fas fa-bullhorn mr-2"></i> Pengumuman Terbaru</h3>
                                </div>
                                <div class="card-body p-0">
                                    <ul class="list-group list-group-flush">
                                        <?php 
                                        $id_kelas_filter = $siswa['id_kelas'] ?? 0;
                                        $q_pengumuman = mysqli_query($koneksi, "SELECT * FROM tb_pengumuman 
                                                                               WHERE status = 'Aktif' 
                                                                               AND (target_tipe = 'semua' OR id_kelas = '$id_kelas_filter')
                                                                               ORDER BY tgl_post DESC LIMIT 3");
                                        if (mysqli_num_rows($q_pengumuman) > 0):
                                            while($p = mysqli_fetch_assoc($q_pengumuman)): 
                                        ?>
                                        <li class="list-group-item p-4">
                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                <h5 class="mb-0" style="font-weight: 700; color: #1e293b;"><?= htmlspecialchars($p['judul']) ?></h5>
                                                <span class="badge badge-success"><?= $p['kategori'] ?></span>
                                            </div>
                                            <p class="text-muted small mb-2"><i class="far fa-calendar-alt mr-1"></i> <?= date('d M Y', strtotime($p['tgl_post'])) ?></p>
                                            <p class="mb-0 text-secondary" style="font-size: 0.95rem;"><?= nl2br(htmlspecialchars(substr($p['konten'], 0, 150))) ?><?= strlen($p['konten']) > 150 ? '...' : '' ?></p>
                                            <a href="pengumuman.php?id=<?= $p['id_pengumuman'] ?>" class="text-success font-weight-bold d-inline-block mt-2">Baca Selengkapnya <i class="fas fa-chevron-right ml-1" style="font-size: 0.8rem;"></i></a>
                                        </li>
                                        <?php 
                                            endwhile; 
                                        else:
                                        ?>
                                        <li class="list-group-item p-5 text-center text-muted">
                                            <i class="fas fa-info-circle fa-2x mb-3 opacity-50"></i>
                                            <p>Belum ada pengumuman terbaru.</p>
                                        </li>
                                        <?php endif; ?>
                                    </ul>
                                </div>
                                <div class="card-footer text-center">
                                    <a href="pengumuman.php" class="text-muted">Lihat Semua Pengumuman</a>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="card h-100">
                                <div class="card-header border-0">
                                    <h3 class="card-title" style="font-weight: 700; margin:0;"><i class="fas fa-info-circle mr-2"></i> Info Sekolah</h3>
                                </div>
                                <div class="card-body">
                                    <div class="callout callout-success">
                                        <h5>Sistem Terpadu</h5>
                                        <p>Pantau perkembangan ananda secara realtime melalui sistem SIPANDA.</p>
                                    </div>
                                    <div class="callout callout-info mt-3">
                                        <h5>Pesan Guru</h5>
                                        <p>Buka menu <b>Catatan Anak</b> untuk melihat pesan khusus dari guru kelas.</p>
                                    </div>
                                    <div class="mt-4 text-center">
                                        <i class="fas fa-shield-alt fa-4x text-success opacity-25"></i>
                                        <p class="mt-2 text-muted small">Data Terlindungi & Terenkripsi</p>
                                    </div>
                                </div>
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
