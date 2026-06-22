<?php
include '../includes/cek_login.php';
include '../includes/koneksi.php';

// Ambil ID dari URL
$id = isset($_GET['id']) ? mysqli_real_escape_string($koneksi, $_GET['id']) : '';

if ($id == '') {
    header("Location: data-siswa.php");
    exit;
}

// Query ambil data siswa detail
$query = "SELECT s.*, k.nama_kelas, ta.tahun_ajaran as ta_name
          FROM tb_siswa s 
          LEFT JOIN tb_kelas k ON s.id_kelas = k.id_kelas 
          LEFT JOIN tb_tahun_ajaran ta ON s.id_tahun_ajaran = ta.id_tahun_ajaran
          WHERE s.id = '$id'";
$result = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location.href='data-siswa.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Siswa - SIPANDA</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Main Style -->
    <link rel="stylesheet" href="../css/style.css">
    <style>
        /* Grid System Fallback */
        .row { display: flex; flex-wrap: wrap; margin-right: -15px; margin-left: -15px; }
        .col-md-4, .col-md-6, .col-md-12, .col-6 { position: relative; width: 100%; padding-right: 15px; padding-left: 15px; }
        @media (min-width: 768px) {
            .col-md-4 { flex: 0 0 33.333333%; max-width: 33.333333%; }
            .col-md-6 { flex: 0 0 50%; max-width: 50%; }
        }
        .col-6 { flex: 0 0 50%; max-width: 50%; }

        .section-header {
            border-bottom: 2px solid #f1f5f9;
            padding-bottom: 10px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
        }
        .section-header i {
            color: var(--secondary-color);
            background: rgba(46, 139, 67, 0.1);
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 1.2rem;
        }
        .data-label {
            font-size: 0.85rem;
            color: var(--text-secondary);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
            display: block;
            width: 100%;
        }
        .data-value {
            font-size: 1.05rem;
            color: var(--text-primary);
            font-weight: 500;
            padding: 8px 0;
            border-bottom: 1px solid #f1f5f9;
            min-height: 42px;
            margin-bottom: 15px;
            display: block;
            width: 100%;
        }
        .parent-card {
            background: #fff;
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            padding: 25px;
            height: 100%;
            box-shadow: var(--shadow-sm);
        }
        .card-title-box {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .ayah-theme { border-top: 5px solid var(--info); }
        .ibu-theme { border-top: 5px solid #ec4899; }
        
        .badge-status {
            padding: 0.5rem 1rem;
            border-radius: 30px;
            font-weight: 700;
            font-size: 0.9rem;
        }
        .status-aktif { background: rgba(16, 185, 129, 0.1); color: #059669; }
        .status-cuti { background: rgba(245, 158, 11, 0.1); color: #b45309; }
        
        .profile-header {
            background: var(--primary-gradient);
            padding: 30px;
            border-radius: var(--radius-lg);
            color: white;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 25px;
        }
        .avatar-circle {
            width: 80px;
            height: 80px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            border: 3px solid rgba(255,255,255,0.3);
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
                    <div class="row mb-2">
                        <div class="col-sm-12 d-flex align-items-center">
                            <h1 class="m-0 text-dark font-weight-bold"><i class="fas fa-id-card mr-2 text-primary"></i> Detail Profil Siswa</h1>
                            <a href="data-siswa.php" class="btn btn-secondary shadow-sm ml-4 px-3" style="border-radius: var(--radius-pill); font-size: 0.9rem;">
                                <i class="fas fa-arrow-left mr-2"></i> Kembali ke Daftar
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="content">
                <div class="container-fluid">
                    
                    <!-- Header Profil -->
                    <div class="profile-header shadow-sm" style="background: var(--primary-color); border-radius: var(--radius-md); padding: 20px;">
                        <div class="avatar-circle" style="width: 60px; height: 60px; font-size: 1.8rem;">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                        <div>
                            <h3 class="mb-0 font-weight-bold text-white"><?= htmlspecialchars($data['nama_siswa']); ?></h3>
                            <p class="mb-0 text-white" style="opacity: 0.8;">NIS: <?= htmlspecialchars($data['nis']); ?> | Kelas: <?= htmlspecialchars($data['nama_kelas'] ?? 'Belum Set'); ?></p>
                        </div>
                        <div class="ml-auto">
                            <?php 
                                $s_class = ($data['status'] == 'Aktif') ? 'status-aktif' : 'status-cuti';
                            ?>
                            <span class="badge-status <?= $s_class; ?> shadow-sm bg-white">
                                <i class="fas fa-circle mr-2" style="font-size: 0.6rem;"></i> <?= $data['status']; ?>
                            </span>
                        </div>
                    </div>

                    <div class="card shadow-sm border-0 mb-4" style="border-radius: var(--radius-lg);">
                        <div class="card-body p-4">
                            <!-- Informasi Dasar -->
                            <div class="section-header">
                                <i class="fas fa-info-circle"></i>
                                <h5 class="mb-0 font-weight-bold">Informasi Identitas Diri</h5>
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-6 mb-3">
                                    <div class="data-label">Nama Panggilan</div>
                                    <div class="data-value"><?= htmlspecialchars($data['nama_panggilan'] ?? '-'); ?></div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="data-label">Jenis Kelamin</div>
                                    <div class="data-value"><?= $data['jenis_kelamin']; ?></div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="data-label">Tempat, Tanggal Lahir</div>
                                    <div class="data-value"><?= htmlspecialchars($data['tempat_lahir']); ?>, <?= date('d F Y', strtotime($data['tanggal_lahir'])); ?></div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="data-label">Alamat Lengkap Rumah</div>
                                    <div class="data-value" style="border-bottom: none;"><?= nl2br(htmlspecialchars($data['alamat'] ?? '-')); ?></div>
                                </div>
                            </div>

                            <!-- Informasi Orang Tua -->
                            <div class="section-header mt-5">
                                <i class="fas fa-user-friends"></i>
                                <h5 class="mb-0 font-weight-bold">Informasi Orang Tua / Wali</h5>
                            </div>

                            <div class="row">
                                <!-- Card Ayah -->
                                <div class="col-md-6 mb-4">
                                    <div class="parent-card ayah-theme">
                                        <div class="card-title-box text-info">
                                            <i class="fas fa-male"></i> Data Ayah
                                        </div>
                                        <div class="info-item">
                                            <label>Kelas / TA</label>
                                            <p><?= htmlspecialchars($data['nama_kelas'] ?? 'Belum Set'); ?> / <?= htmlspecialchars($data['ta_name'] ?: ($data['tahun_ajaran'] ?? '-')); ?></p>
                                        </div>
                                        <div class="mb-3">
                                            <div class="data-label">Nama Ayah</div>
                                            <div class="data-value"><?= htmlspecialchars($data['nama_ayah'] ?? '-'); ?></div>
                                        </div>
                                        <div class="row">
                                            <div class="col-6 mb-3">
                                                <div class="data-label">Pendidikan</div>
                                                <div class="data-value"><?= htmlspecialchars($data['strata_ayah'] ?? '-'); ?></div>
                                            </div>
                                            <div class="col-6 mb-3">
                                                <div class="data-label">Pekerjaan</div>
                                                <div class="data-value"><?= htmlspecialchars($data['pekerjaan_ayah'] ?? '-'); ?></div>
                                            </div>
                                        </div>
                                        <div>
                                            <div class="data-label">No. Telepon</div>
                                            <div class="data-value text-info font-weight-bold"><?= htmlspecialchars($data['no_telp_ayah'] ?? '-'); ?></div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Card Ibu -->
                                <div class="col-md-6 mb-4">
                                    <div class="parent-card ibu-theme">
                                        <div class="card-title-box" style="color: #ec4899;">
                                            <i class="fas fa-female"></i> Data Ibu
                                        </div>
                                        <div class="mb-3">
                                            <div class="data-label">Nama Ibu</div>
                                            <div class="data-value"><?= htmlspecialchars($data['nama_ibu'] ?? '-'); ?></div>
                                        </div>
                                        <div class="row">
                                            <div class="col-6 mb-3">
                                                <div class="data-label">Pendidikan</div>
                                                <div class="data-value"><?= htmlspecialchars($data['strata_ibu'] ?? '-'); ?></div>
                                            </div>
                                            <div class="col-6 mb-3">
                                                <div class="data-label">Pekerjaan</div>
                                                <div class="data-value"><?= htmlspecialchars($data['pekerjaan_ibu'] ?? '-'); ?></div>
                                            </div>
                                        </div>
                                        <div>
                                            <div class="data-label">No. Telepon</div>
                                            <div class="data-value font-weight-bold" style="color: #ec4899;"><?= htmlspecialchars($data['no_telp_ibu'] ?? '-'); ?></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Footer Buttons Removed as requested -->
                        </div>
                    </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <footer class="main-footer no-print">
            <strong>Copyright &copy; 2026 SIPANDA.</strong> All rights reserved.
        </footer>
    </div>
    <script src="../js/script.js"></script>
    <script>
        // Auto-print if parameter print=true exists
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('print') === 'true') {
            window.print();
        }
    </script>
</body>
</html>
