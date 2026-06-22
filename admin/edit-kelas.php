<?php
include '../includes/cek_login.php';
include '../includes/koneksi.php';

if(!isset($_GET['id'])) {
    header("Location: data-kelas.php");
    exit;
}

$id_kelas = mysqli_real_escape_string($koneksi, $_GET['id']);
$query = "SELECT * FROM tb_kelas WHERE id_kelas = '$id_kelas'";
$result = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($result);

if(!$data) {
    echo "Kelas tidak ditemukan!";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kelas - SIPANDA</title>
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
                            <h1 class="m-0"><i class="fas fa-edit mr-2"></i> Edit Data Kelas</h1>
                        </div>
                    </div>
                </div>
            </div>

            <div class="content">
                <div class="container-fluid">
                    <div class="card card-warning card-outline">
                        <div class="card-body">
                            <form action="proses_aksi_kelas.php?aksi=edit" method="POST">
                                <input type="hidden" name="id_kelas" value="<?= $data['id_kelas']; ?>">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <div class="form-group">
                                            <label>Nama Kelas <span class="text-danger">*</span></label>
                                            <input type="text" name="nama_kelas" class="form-control" value="<?= htmlspecialchars($data['nama_kelas']); ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="form-group">
                                            <label>Wali Kelas <span class="text-danger">*</span></label>
                                            <select name="id_guru" class="form-control" required>
                                                <option value="">-- Pilih Wali Kelas --</option>
                                                <?php
                                                $query_guru = mysqli_query($koneksi, "SELECT * FROM tb_pengguna WHERE role = 'guru' ORDER BY nama_lengkap ASC");
                                                while($g = mysqli_fetch_assoc($query_guru)) {
                                                    $selected = ($g['id'] == $data['id_guru']) ? 'selected' : '';
                                                    echo "<option value='".$g['id']."' $selected>".$g['nama_lengkap']."</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <div class="d-flex justify-content-end" style="gap: 10px;">
                                    <a href="data-kelas.php" class="btn btn-secondary">Batal</a>
                                    <button type="submit" class="btn btn-warning">Perbarui Kelas</button>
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
