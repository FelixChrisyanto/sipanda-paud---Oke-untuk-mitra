<?php
include '../includes/cek_login.php';
include '../includes/koneksi.php';

if(!isset($_GET['id'])) {
    header("Location: data-guru.php");
    exit;
}

$id_user = mysqli_real_escape_string($koneksi, $_GET['id']);

// Ambil data langsung dari tb_guru (Master Data)
$query = "SELECT * FROM tb_guru WHERE id_user = '$id_user'";
$result = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($result);

if(!$data) {
    echo "Guru tidak ditemukan atau bukan merupakan akun Guru!";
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
                <div class="container-fluid"><h1><i class="fas fa-user-edit mr-2"></i> Lengkapi Profil Guru</h1></div>
            </div>

            <div class="content">
                <div class="container-fluid">
                    <div class="card card-warning card-outline">
                        <div class="card-body">
                            <form action="proses_aksi_guru.php?aksi=edit_integrasi" method="POST">
                                <input type="hidden" name="id_user" value="<?= $id_user; ?>">
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <div class="form-group">
                                            <label>Nama Lengkap (Master Data) <span class="text-danger">*</span></label>
                                            <input type="text" name="nama_lengkap" class="form-control" value="<?= htmlspecialchars($data['nama_guru'] ?? ''); ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="form-group">
                                            <label>NUPTK</label>
                                            <input type="text" name="nuptk" class="form-control" value="<?= htmlspecialchars($data['nuptk'] ?? ''); ?>" maxlength="16" oninput="this.value = this.value.replace(/[^0-9]/g, '');">
                                            <small class="text-muted">Maksimal 16 angka.</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="form-group">
                                            <label>Gelar <small>(Misal: S.Pd, S.Kom)</small></label>
                                            <input type="text" name="gelar" class="form-control" value="<?= htmlspecialchars($data['gelar'] ?? ''); ?>" placeholder="Gelar akademik">
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="form-group">
                                            <label>Email (Master Data) <span class="text-danger">*</span></label>
                                            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($data['email_guru'] ?? ''); ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="form-group">
                                            <label>No. Telepon / WA</label>
                                            <input type="text" name="no_telp" class="form-control" value="<?= htmlspecialchars($data['no_telp'] ?? ''); ?>" placeholder="08XXXXXXXXXX">
                                        </div>
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <div class="form-group">
                                            <label>Alamat Rumah</label>
                                            <textarea name="alamat" class="form-control" rows="3" placeholder="Alamat lengkap tempat tinggal"><?= htmlspecialchars($data['alamat'] ?? ''); ?></textarea>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <div class="d-flex justify-content-end" style="gap: 10px;">
                                    <a href="data-guru.php" class="btn btn-secondary">Batal</a>
                                    <button type="submit" class="btn btn-warning">Perbarui Profil & Akun</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <footer class="main-footer"><strong>Copyright &copy; 2026 SIPANDA.</strong></footer>
    </div>
    <script src="../js/script.js"></script>
</body>
</html>
