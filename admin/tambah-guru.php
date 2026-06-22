<?php
include '../includes/cek_login.php';
include '../includes/koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Guru - SIPANDA</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Main Style -->
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="sidebar-mini layout-fixed">
    <div class="wrapper">
        <?php include '../includes/navbar.php'; ?>
        <?php include '../includes/sidebar.php'; ?>

        <div class="content-wrapper">
            <div class="content-header">
                <div class="container-fluid">
                    <h1 class="m-0"><i class="fas fa-plus-circle mr-3 text-success"></i> Tambah Data Guru</h1>
                </div>
            </div>

            <div class="content">
                <div class="container-fluid">
                    <form action="proses_aksi_guru.php?aksi=tambah_integrasi" method="POST">
                        <div class="form-section">
                            <div class="section-header">
                                <div class="section-icon"><i class="fas fa-id-card"></i></div>
                                <h3 class="section-title">Informasi Dasar</h3>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <div class="form-group">
                                        <label>Nama Lengkap (Sesuai KTP) <span class="text-danger">*</span></label>
                                        <input type="text" name="nama_lengkap" class="form-control" placeholder="Masukkan nama lengkap" required>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="form-group">
                                        <label>NUPTK</label>
                                        <input type="text" name="nuptk" class="form-control" placeholder="16 digit angka" maxlength="16" oninput="this.value = this.value.replace(/[^0-9]/g, '');">
                                        <p class="helper-text">Maksimal 16 digit angka.</p>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="form-group">
                                        <label>Gelar Akademik</label>
                                        <input type="text" name="gelar" class="form-control" placeholder="Contoh: S.Pd, M.Pd">
                                    </div>
                                </div>
                            </div>

                            <div class="section-header mt-4">
                                <div class="section-icon bg-blue"><i class="fas fa-envelope-open-text"></i></div>
                                <h3 class="section-title">Kontak & Kepegawaian</h3>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <div class="form-group">
                                        <label>Email Utama <span class="text-danger">*</span></label>
                                        <input type="email" name="email" class="form-control" placeholder="email@contoh.com" required>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="form-group">
                                        <label>No. WhatsApp / Telepon <span class="text-danger">*</span></label>
                                        <input type="text" name="no_telp" class="form-control" placeholder="08xxxxxxxxxx" required>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="form-group">
                                        <label>Status Aktif Guru <span class="text-danger">*</span></label>
                                        <select name="status" class="form-control" required>
                                            <option value="Aktif">Aktif</option>
                                            <option value="Non-Aktif">Non-Aktif</option>
                                            <option value="Cuti">Cuti</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-12 mb-3">
                                    <div class="form-group">
                                        <label>Alamat Lengkap Domisili</label>
                                        <textarea name="alamat" class="form-control" rows="3" placeholder="Jl. Contoh No. 123..."></textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4 pt-4 border-top d-flex justify-content-end" style="gap: 12px;">
                                <a href="data-guru.php" class="btn btn-secondary px-4">
                                    <i class="fas fa-times"></i> Batal
                                </a>
                                <button type="submit" class="btn btn-primary px-4 shadow-sm" style="font-weight: 700;">
                                    <i class="fas fa-check-circle"></i> Tambahkan Guru
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <footer class="main-footer"><strong>Copyright &copy; 2026 SIPANDA.</strong></footer>
    </div>
    <script src="../js/script.js"></script>
</body>
</html>
