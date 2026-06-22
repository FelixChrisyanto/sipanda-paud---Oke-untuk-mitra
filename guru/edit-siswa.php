// Redirect Guru: Tidak diperbolehkan tambah/edit data master
header("Location: dashboard.php?msg=AksesDitolak");
exit();
include '../includes/cek_login.php';
include '../includes/koneksi.php';

// Cek ID 
if(!isset($_GET['id'])) {
    header("Location: data-siswa.php");
    exit;
}

$id = mysqli_real_escape_string($koneksi, $_GET['id']);
$query = "SELECT * FROM tb_siswa WHERE id = '$id'";
$result = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($result);

if(!$data) {
    echo "Data tidak ditemukan!";
    exit;
}

// Ambil data kelas untuk dropdown
$query_kelas = "SELECT * FROM tb_kelas";
$result_kelas = mysqli_query($koneksi, $query_kelas);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Siswa - SIPANDA</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Main Style -->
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
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1 class="m-0"><i class="fas fa-user-edit mr-2"></i> Edit Data Siswa</h1>
                        </div>
                    </div>
                </div>
            </div>

            <div class="content">
                <div class="container-fluid">
                    <div class="card card-warning card-outline">
                        <div class="card-body">
                            <form action="proses_edit_siswa.php" method="POST">
                                <input type="hidden" name="id" value="<?= $data['id']; ?>">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <div class="form-group">
                                            <label>Nama Lengkap Siswa <span class="text-danger">*</span></label>
                                            <input type="text" name="nama_siswa" class="form-control" value="<?= htmlspecialchars($data['nama_siswa']); ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="form-group">
                                            <label>Nomor Induk Siswa (NIS) <span class="text-danger">*</span></label>
                                            <input type="text" name="nis" class="form-control" value="<?= htmlspecialchars($data['nis']); ?>" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <div class="form-group">
                                            <label>Tanggal Lahir <span class="text-danger">*</span></label>
                                            <input type="date" name="tanggal_lahir" class="form-control" value="<?= $data['tanggal_lahir']; ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="form-group">
                                            <label>Kelas <span class="text-danger">*</span></label>
                                            <select name="id_kelas" class="form-control" required>
                                                <?php while($rk = mysqli_fetch_assoc($result_kelas)): ?>
                                                    <option value="<?= $rk['id_kelas']; ?>" <?= $data['id_kelas'] == $rk['id_kelas'] ? 'selected' : ''; ?>>
                                                        <?= $rk['nama_kelas']; ?>
                                                    </option>
                                                <?php endwhile; ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <div class="form-group">
                                            <label>Nama Orang Tua / Wali <span class="text-danger">*</span></label>
                                            <input type="text" name="nama_ortu" class="form-control" value="<?= htmlspecialchars($data['nama_ayah']); ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="form-group">
                                            <label>Status <span class="text-danger">*</span></label>
                                            <select name="status" class="form-control" required>
                                                <option value="Aktif" <?= $data['status'] == 'Aktif' ? 'selected' : ''; ?>>Aktif</option>
                                                <option value="Cuti" <?= $data['status'] == 'Cuti' ? 'selected' : ''; ?>>Cuti</option>
                                                <option value="Lulus" <?= $data['status'] == 'Lulus' ? 'selected' : ''; ?>>Lulus</option>
                                                <option value="Keluar" <?= $data['status'] == 'Keluar' ? 'selected' : ''; ?>>Keluar</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <hr>
                                <div class="d-flex justify-content-end" style="gap: 10px;">
                                    <a href="data-siswa.php" class="btn btn-secondary">Batal</a>
                                    <button type="submit" class="btn btn-warning">Perbarui Data Siswa</button>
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
