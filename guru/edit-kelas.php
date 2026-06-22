// Redirect Guru: Tidak diperbolehkan tambah/edit data master
header("Location: dashboard.php?msg=AksesDitolak");
exit();
include '../includes/cek_login.php';
include '../includes/koneksi.php';

// Cek ID
if (!isset($_GET['id'])) {
    header("Location: data-kelas.php");
    exit;
}

$id_kelas = mysqli_real_escape_string($koneksi, $_GET['id']);

// Ambil data kelas
$query = "SELECT k.*, p.nama_lengkap as wali_kelas 
          FROM tb_kelas k 
          LEFT JOIN tb_pengguna p ON k.id_guru = p.id 
          WHERE k.id_kelas = '$id_kelas'";
$result = mysqli_query($koneksi, $query);
$data   = mysqli_fetch_assoc($result);

if (!$data) {
    echo "Data kelas tidak ditemukan!";
    exit;
}

// Ambil daftar guru (pengguna dengan role guru)
$res_guru = mysqli_query($koneksi, "SELECT id, nama_lengkap FROM tb_pengguna WHERE role = 'guru' ORDER BY nama_lengkap ASC");

// Pesan sukses / error dari redirect
$pesan   = $_GET['pesan']   ?? '';
$tipe    = $_GET['tipe']    ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kelas - SIPANDA</title>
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
                            <h1 class="m-0"><i class="fas fa-school mr-2"></i> Edit Data Kelas</h1>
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

                    <?php if ($pesan): ?>
                    <div class="alert alert-<?= $tipe === 'sukses' ? 'success' : 'danger' ?> alert-dismissible fade show" role="alert">
                        <i class="fas fa-<?= $tipe === 'sukses' ? 'check-circle' : 'exclamation-circle' ?> mr-2"></i>
                        <?= htmlspecialchars($pesan) ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <?php endif; ?>

                    <div class="card card-warning card-outline">
                        <div class="card-header">
                            <h3 class="card-title" style="font-weight: 600;">
                                <i class="fas fa-edit mr-2"></i> Form Edit Kelas
                            </h3>
                        </div>
                        <div class="card-body">
                            <form action="proses_aksi_kelas.php" method="POST">
                                <input type="hidden" name="aksi"     value="edit">
                                <input type="hidden" name="id_kelas" value="<?= htmlspecialchars($id_kelas) ?>">

                                <div class="row">
                                    <!-- Nama Kelas -->
                                    <div class="col-md-6 mb-3">
                                        <div class="form-group">
                                            <label>Nama Kelas <span class="text-danger">*</span></label>
                                            <input type="text"
                                                   name="nama_kelas"
                                                   class="form-control"
                                                   value="<?= htmlspecialchars($data['nama_kelas']) ?>"
                                                   placeholder="Contoh: Kelas A, Kelas B..."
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
                                                    <option value="<?= $g['id'] ?>"
                                                        <?= ($data['id_guru'] == $g['id']) ? 'selected' : '' ?>>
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
                                    <button type="submit" class="btn btn-warning">
                                        <i class="fas fa-save mr-1"></i> Simpan Perubahan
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
