<?php
include '../includes/cek_login.php';
include '../includes/koneksi.php';

if(!isset($_GET['id'])) {
    header("Location: data-guru.php");
    exit;
}

$id_user = mysqli_real_escape_string($koneksi, $_GET['id']);
$query = "SELECT * FROM tb_guru WHERE id_user = '$id_user'";
$result = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($result);

if(!$data) {
    echo "Guru tidak ditemukan!";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil Guru - SIPANDA</title>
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
                    <h1 class="m-0"><i class="fas fa-user-edit mr-3 text-warning"></i> Edit Profil Guru</h1>
                </div>
            </div>

            <div class="content">
                <div class="container-fluid">
                    <form action="proses_aksi_guru.php?aksi=edit_integrasi" method="POST">
                        <input type="hidden" name="id_user" value="<?= $id_user; ?>">
                        
                        <div class="form-section">
                            <div class="section-header">
                                <div class="section-icon"><i class="fas fa-id-card"></i></div>
                                <h3 class="section-title">Informasi Dasar</h3>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <div class="form-group">
                                        <label>Nama Lengkap (Sesuai KTP) <span class="text-danger">*</span></label>
                                        <input type="text" name="nama_lengkap" class="form-control" value="<?= htmlspecialchars($data['nama_guru'] ?? ''); ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="form-group">
                                        <label>NUPTK</label>
                                        <input type="text" name="nuptk" class="form-control" value="<?= htmlspecialchars($data['nuptk'] ?? ''); ?>" maxlength="16" oninput="this.value = this.value.replace(/[^0-9]/g, '');">
                                        <p class="helper-text">Maksimal 16 digit angka.</p>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="form-group">
                                        <label>Gelar Akademik</label>
                                        <input type="text" name="gelar" class="form-control" value="<?= htmlspecialchars($data['gelar'] ?? ''); ?>" placeholder="Contoh: S.Pd, M.Pd">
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
                                        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($data['email_guru'] ?? ''); ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="form-group">
                                        <label>No. WhatsApp / Telepon <span class="text-danger">*</span></label>
                                        <input type="text" name="no_telp" class="form-control" value="<?= htmlspecialchars($data['no_telp'] ?? ''); ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="form-group">
                                        <label>Status Aktif Guru <span class="text-danger">*</span></label>
                                        <select name="status" class="form-control" required>
                                            <option value="Aktif" <?= ($data['status'] == 'Aktif') ? 'selected' : ''; ?>>Aktif</option>
                                            <option value="Non-Aktif" <?= ($data['status'] == 'Non-Aktif') ? 'selected' : ''; ?>>Non-Aktif</option>
                                            <option value="Cuti" <?= ($data['status'] == 'Cuti') ? 'selected' : ''; ?>>Cuti</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-12 mb-3">
                                    <div class="form-group">
                                        <label>Alamat Lengkap Domisili</label>
                                        <textarea name="alamat" class="form-control" rows="3"><?= htmlspecialchars($data['alamat'] ?? ''); ?></textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4 pt-4 border-top d-flex justify-content-end" style="gap: 12px;">
                                <a href="data-guru.php" class="btn btn-secondary px-4">
                                    <i class="fas fa-times"></i> Batal
                                </a>
                                <button type="submit" class="btn btn-primary px-4 shadow-sm" style="font-weight: 700;">
                                    <i class="fas fa-save"></i> Simpan Perubahan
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
