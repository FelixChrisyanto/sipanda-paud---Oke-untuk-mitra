<?php
include '../includes/cek_login.php';
include '../includes/koneksi.php';

// Parent Specific: Fetch only their child
$id_siswa = $_SESSION['id_siswa'] ?? 0;

$query = "SELECT s.*, k.nama_kelas, ta.tahun_ajaran as ta_name
          FROM tb_siswa s 
          LEFT JOIN tb_kelas k ON s.id_kelas = k.id_kelas 
          LEFT JOIN tb_tahun_ajaran ta ON s.id_tahun_ajaran = ta.id_tahun_ajaran
          WHERE s.id = '$id_siswa'";

$result = mysqli_query($koneksi, $query);

// Hitung total untuk info di footer
$total_tampil = mysqli_num_rows($result);
$total_query_all = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tb_siswa");
$total_siswa_all = mysqli_fetch_assoc($total_query_all)['total'];

// Ambil data kelas untuk dropdown filter
$query_kelas = "SELECT * FROM tb_kelas";
$result_kelas = mysqli_query($koneksi, $query_kelas);

// Ambil status pengajuan terbaru untuk menentukan banner yang tampil
$q_latest = "SELECT * FROM tb_pengajuan_profil WHERE id_siswa = '$id_siswa' ORDER BY created_at DESC LIMIT 1";
$res_latest = mysqli_query($koneksi, $q_latest);
$latest_data = mysqli_fetch_assoc($res_latest);
$status_latest = $latest_data['status_pengajuan'] ?? null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa - SIPANDA</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Main Style -->
    <link rel="stylesheet" href="../css/style.css">
    <style>
        /* Profile Card Styles */
        .profile-container {
            max-width: 850px;
            margin: 0 auto;
        }
        .profile-card {
            background: #fff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08); position: relative;
        }
        .profile-header {
            background: linear-gradient(135deg, #065f46 0%, #059669 100%);
            height: 160px; position: relative;
        }
        .profile-body {
            padding: 0 40px 40px; text-align: center; margin-top: -80px;
        }
        .profile-image-wrapper {
            position: relative; width: 160px; height: 160px; margin: 0 auto 20px;
            border-radius: 50%; border: 6px solid #fff; background: #fff;
            box-shadow: 0 8px 16px rgba(0,0,0,0.1); overflow: hidden;
        }
        .profile-image-wrapper img {
            width: 100%; height: 100%; object-fit: cover;
        }
        .btn-change-photo {
            position: absolute; bottom: 0; left: 0; right: 0;
            background: rgba(0,0,0,0.6); color: #fff; font-size: 0.75rem;
            padding: 8px 0; cursor: pointer; border: none; transition: 0.3s;
            opacity: 0;
        }
        .profile-image-wrapper:hover .btn-change-photo { opacity: 1; }
        
        .profile-name { font-size: 1.8rem; font-weight: 800; color: #1e293b; margin-bottom: 5px; }
        .profile-nis { font-size: 1rem; color: #64748b; font-weight: 600; margin-bottom: 25px; }
        
        .profile-grid {
            display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; text-align: left;
            margin-top: 30px; border-top: 1px solid #f1f5f9; padding-top: 30px;
        }
        .profile-item {
            background: #f8fafc; padding: 15px 20px; border-radius: 12px;
            display: flex; align-items: center; gap: 15px; border: 1px solid #f1f5f9;
        }
        .profile-item i {
            width: 40px; height: 40px; border-radius: 10px; background: #ecfdf5;
            color: #059669; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; flex-shrink: 0;
        }
        .profile-item label { display: block; font-size: 0.7rem; color: #94a3b8; text-transform: uppercase; font-weight: 700; margin-bottom: 2px; }
        .profile-item span { display: block; font-size: 0.95rem; color: #1e293b; font-weight: 600; }
        
        .upload-overlay {
            position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.7);
            z-index: 9999; display: none; align-items: center; justify-content: center; backdrop-filter: blur(5px);
        }
        .upload-modal {
            background: #fff; padding: 30px; border-radius: 20px; width: 400px; max-width: 90%; text-align: center;
        }

        .btn-save {
            background: #059669; color: #fff; border: none; padding: 12px 30px;
            border-radius: 12px; font-weight: 700; cursor: pointer;
            width: 100%; margin-top: 20px; transition: 0.3s;
        }
        .btn-save:hover { background: #065f46; transform: translateY(-2px); }
        .btn-cancel { background: #f1f5f9; color: #64748b; margin-top: 10px; display: inline-block; cursor: pointer; padding: 10px 20px; border-radius: 10px; width: 100%; text-align: center; font-weight: 600; }
        .btn-edit-profil {
            background: #fff; color: #059669; border: 2px solid #059669; padding: 10px 20px;
            border-radius: 12px; font-weight: 700; cursor: pointer; transition: 0.3s;
            display: inline-flex; align-items: center; gap: 8px; margin-top: 15px;
        }
        .btn-edit-profil:hover { background: #ecfdf5; }
        .pending-banner {
            background: #fffbeb; border: 1px solid #fef3c7; color: #b45309;
            padding: 15px 20px; border-radius: 14px; margin-bottom: 25px;
            display: flex; align-items: center; gap: 12px; font-size: 0.9rem;
            text-align: left;
        }
        
        .modal-overlay {
            position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.7);
            z-index: 9999; display: none; align-items: center; justify-content: center; backdrop-filter: blur(5px);
        }
        .modal-box {
            background: #fff; padding: 30px; border-radius: 20px; width: 500px; max-width: 95%;
            max-height: 90vh; overflow-y: auto;
        }

        @media (max-width: 768px) {
            .profile-grid { grid-template-columns: 1fr; gap: 12px; }
            .profile-body { padding: 0 15px 30px; margin-top: -55px; }
            .profile-image-wrapper { width: 110px; height: 110px; border-width: 4px; }
            .profile-header { height: 90px; }
            .profile-name { font-size: 1.35rem; }
            .profile-nis { font-size: 0.85rem; margin-bottom: 12px; }
            .profile-item { padding: 12px 15px; gap: 12px; }
            .profile-item i { width: 32px; height: 32px; font-size: 0.9rem; }
            .btn-edit-profil { padding: 8px 16px; font-size: 0.85rem; width: 100%; justify-content: center; }
        }
        .form-group { text-align: left; margin-bottom: 20px; }
        .form-group label { display: block; font-size: 0.85rem; font-weight: 700; color: #475569; margin-bottom: 8px; }
        .form-group input { width: 100%; padding: 12px; border: 1.5px solid #e2e8f0; border-radius: 10px; outline: none; transition: 0.2s; }
        .form-group input:focus { border-color: #059669; }
    </style>
</head>
<body class="sidebar-mini layout-fixed">
    <div class="wrapper">

        <?php include '../includes/navbar.php'; ?>

        <?php include '../includes/sidebar.php'; ?>

        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2 align-items-center" style="align-items: center;">
                        <div class="col-sm-6">
                            <h1 class="m-0">Informasi Ananda</h1>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main content -->
            <div class="content">
                <div class="container-fluid">
                    <div class="profile-container">
                        <?php 
                        if ($row = mysqli_fetch_assoc($result)): 
                            $foto = !empty($row['foto']) ? $row['foto'] : 'default.jpg';
                            if (!file_exists("../img/siswa/" . $foto)) $foto = 'default.jpg';
                        ?>
                        <div class="profile-card">
                            <div class="profile-header"></div>
                            <div class="profile-body">
                                <div class="profile-image-wrapper">
                                    <img src="../img/siswa/<?= $foto ?>" alt="Foto <?= htmlspecialchars($row['nama_siswa']) ?>">
                                    <button class="btn-change-photo" onclick="showUpload()">
                                        <i class="fas fa-camera"></i> Ganti Foto
                                    </button>
                                </div>
                                <h2 class="profile-name"><?= htmlspecialchars($row['nama_siswa']) ?></h2>
                                <p class="profile-nis">NIS: <?= htmlspecialchars($row['nis']) ?></p>

                                <?php if ($status_latest == 'Pending'): ?>
                                <div class="pending-banner">
                                    <i class="fas fa-clock fa-lg"></i>
                                    <div>
                                        <strong>Pengajuan Perubahan Sedang Ditinjau</strong><br>
                                        Perubahan profil Anda sedang menunggu persetujuan Admin.
                                    </div>
                                </div>
                                <?php else: ?>
                                    <?php if ($status_latest == 'Ditolak'): ?>
                                    <div class="pending-banner" style="background: #fef2f2; border-color: #fecaca; color: #991b1b; margin-top: 15px;">
                                        <i class="fas fa-exclamation-triangle fa-lg"></i>
                                        <div>
                                            <strong>Pengajuan Terakhir Ditolak</strong><br>
                                            Alasan: <?= htmlspecialchars($latest_data['catatan_admin'] ?: 'Tidak ada catatan.') ?>
                                        </div>
                                    </div>
                                    <?php endif; ?>

                                    <button class="btn-edit-profil" onclick="showEditModal()">
                                        <i class="fas fa-user-edit"></i> Edit Profil Ananda
                                    </button>
                                <?php endif; ?>
                                
                                <div class="profile-grid">
                                    <div class="profile-item">
                                        <i class="fas fa-calendar-alt"></i>
                                        <div>
                                            <label>Tanggal Lahir</label>
                                            <span><?= date('d F Y', strtotime($row['tanggal_lahir'])) ?></span>
                                        </div>
                                    </div>
                                    <div class="profile-item">
                                        <i class="fas fa-users"></i>
                                        <div>
                                            <label>Kelas saat ini</label>
                                            <span><?= htmlspecialchars($row['nama_kelas'] ?? 'Belum Set') ?></span>
                                        </div>
                                    </div>
                                    <div class="profile-item">
                                        <i class="fas fa-user-friends"></i>
                                        <div>
                                            <label>Nama Orang Tua</label>
                                            <span><?= htmlspecialchars($row['nama_ayah']) ?></span>
                                        </div>
                                    </div>
                                    <div class="profile-item">
                                        <i class="fas fa-history"></i>
                                        <div>
                                            <label>Tahun Ajaran</label>
                                            <span><?= htmlspecialchars($row['ta_name'] ?? ($row['tahun_ajaran'] ?? '-')) ?></span>
                                        </div>
                                    </div>
                                    <div class="profile-item">
                                        <i class="fas fa-check-circle"></i>
                                        <div>
                                            <label>Status Siswa</label>
                                            <span style="color: #059669;"><?= $row['status'] ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer" style="background: rgba(16, 185, 129, 0.05); color: #059669; font-size: 0.85rem; padding: 15px 25px; text-align: center; border-top: 1px solid #f1f5f9;">
                                <i class="fas fa-shield-alt mr-1"></i> Data ini bersifat pribadi dan dilindungi sistem SIPANDA.
                            </div>
                        </div>
                        <?php else: ?>
                        <div class="alert alert-warning">Data Ananda tidak ditemukan.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="upload-overlay" id="uploadOverlay">
            <div class="upload-modal">
                <h3 style="margin-bottom: 20px;">Ganti Foto Profil</h3>
                <form action="proses_upload_foto.php" method="POST" enctype="multipart/form-data">
                    <input type="file" name="foto" accept="image/*" required style="margin-bottom: 20px; display: block; width: 100%;">
                    <button type="submit" class="btn-save">Simpan Perubahan</button>
                </form>
                <div class="btn-cancel" onclick="hideUpload()">Batal</div>
            </div>
        </div>
        
        <!-- Main Footer -->
        <footer class="main-footer">
            <div class="float-right d-none d-sm-inline-block">
                <b>Version</b> 1.0.0
            </div>
            <strong>Copyright &copy; 2026 <a href="#">SIPANDA-KB-BA-TPA Restu 2 Malang</a>.</strong> All rights reserved.
        </footer>
    </div>

    <!-- Script for Sidebar Toggle -->
    <script src="../js/script.js"></script>
    <script>
        function showUpload() {
            document.getElementById('uploadOverlay').style.display = 'flex';
        }
        function hideUpload() {
            document.getElementById('uploadOverlay').style.display = 'none';
        }
        function showEditModal() {
            document.getElementById('editModalOverlay').style.display = 'flex';
        }
        function hideEditModal() {
            document.getElementById('editModalOverlay').style.display = 'none';
        }
    </script>
    
    <!-- MODAL EDIT PROFIL -->
    <div class="modal-overlay" id="editModalOverlay">
        <div class="modal-box">
            <h3 style="margin-bottom: 10px; font-weight: 800;">Edit Profil Ananda</h3>
            <p style="font-size: 0.85rem; color: #64748b; margin-bottom: 25px;">Perubahan yang Anda simpan memerlukan persetujuan Admin sebelum diterapkan.</p>
            
            <form action="proses_pengajuan_profil.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Nama Lengkap Siswa</label>
                    <input type="text" name="nama_siswa" value="<?= htmlspecialchars($row['nama_siswa']) ?>" required>
                </div>
                <div class="form-group">
                    <label>Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" value="<?= $row['tanggal_lahir'] ?>" required>
                </div>
                <div class="form-group">
                    <label>Nama Orang Tua / Wali</label>
                    <input type="text" name="nama_ortu" value="<?= htmlspecialchars($row['nama_ayah']) ?>" required>
                </div>
                <div class="form-group">
                    <label>Ganti Foto Profil (Opsional)</label>
                    <input type="file" name="foto" accept="image/*">
                    <small style="color: #94a3b8;">Format: JPG, PNG, WEBP. Maks 2MB.</small>
                </div>
                
                <button type="submit" class="btn-save">Ajukan Perubahan</button>
                <div class="btn-cancel" onclick="hideEditModal()">Batal</div>
            </form>
        </div>
    </div>
</body>
</html>
