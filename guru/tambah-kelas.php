// Redirect Guru: Tidak diperbolehkan tambah/edit data master
header("Location: dashboard.php?msg=AksesDitolak");
exit();
include '../includes/cek_login.php';
include '../includes/koneksi.php';

// Ambil daftar guru untuk dropdown wali kelas
$res_guru = mysqli_query($koneksi, "SELECT id, nama_lengkap FROM tb_pengguna WHERE role = 'guru' ORDER BY nama_lengkap ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kelas - SIPANDA</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="sidebar-mini layout-fixed">
    <div class="wrapper">

        <?php include '../includes/navbar.php'; ?>
        <?php include '../includes/sidebar.php'; ?>

        <!-- Content Wrapper -->
        <div class="content-wrapper">
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2 align-items-center">
                        <div class="col-sm-6">
                            <h1 class="m-0"><i class="fas fa-plus mr-2"></i> Tambah Kelas Baru</h1>
                        </div>
                        <div class="col-sm-6 text-right">
                            <a href="data-kelas.php" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left mr-1"></i> Kembali
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="content">
                <div class="container-fluid">
                    <div class="card card-primary card-outline">
                        <div class="card-header">
                            <h3 class="card-title" style="font-weight: 600;">
                                <i class="fas fa-school mr-2"></i> Form Tambah Kelas
                            </h3>
                        </div>
                        <div class="card-body">
                            <form action="proses_aksi_kelas.php" method="POST">
                                <input type="hidden" name="aksi" value="tambah">

                                <div class="row">
                                    <!-- Nama Kelas -->
                                    <div class="col-md-6 mb-3">
                                        <div class="form-group">
                                            <label>Nama Kelas <span class="text-danger">*</span></label>
                                            <input type="text"
                                                   name="nama_kelas"
                                                   class="form-control"
                                                   placeholder="Contoh: Kelas A, Kelas Bunga..."
                                                   required>
                                        </div>
                                    </div>

                                    <!-- Wali Kelas -->
                                    <div class="col-md-6 mb-3">
                                        <div class="form-group">
                                            <label>Wali Kelas (Guru)</label>
                                            <select name="id_guru" class="form-control">
                                                <option value="">-- Pilih Guru --</option>
                                                <?php while ($g = mysqli_fetch_assoc($res_guru)): ?>
                                                    <option value="<?= $g['id'] ?>">
                                                        <?= htmlspecialchars($g['nama_lengkap']) ?>
                                                    </option>
                                                <?php endwhile; ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <hr>
                                <div class="d-flex justify-content-end" style="gap: 10px;">
                                    <a href="data-kelas.php" class="btn btn-secondary">
                                        <i class="fas fa-times mr-1"></i> Batal
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save mr-1"></i> Simpan Kelas
                                    </button>
                                </div>
                            </form>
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
