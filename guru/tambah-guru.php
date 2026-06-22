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

        <!-- Content Wrapper -->
        <div class="content-wrapper">
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1 class="m-0"><i class="fas fa-plus mr-2"></i> Tambah Guru Baru</h1>
                        </div>
                    </div>
                </div>
            </div>

            <div class="content">
                <div class="container-fluid">
                    <div class="card card-primary card-outline">
                        <div class="card-body">
                            <form action="proses_aksi_guru.php?aksi=tambah" method="POST">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <div class="form-group">
                                            <label>Nama Lengkap <span class="text-danger">*</span></label>
                                            <input type="text" name="nama_guru" class="form-control" placeholder="Nama Guru beserta gelar" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="form-group">
                                            <?php
                                            // Auto-generate NUPTK: 16 digits
                                            $query_last_g = "SELECT nuptk FROM tb_guru ORDER BY nuptk DESC LIMIT 1";
                                            $res_last_g = mysqli_query($koneksi, $query_last_g);
                                            $last_guru = mysqli_fetch_assoc($res_last_g);
                                            
                                            if ($last_guru && is_numeric($last_guru['nuptk'])) {
                                                $new_nuptk = strval(intval($last_guru['nuptk']) + 1);
                                            } else {
                                                $new_nuptk = "1000000000000001"; // Initial NUPTK
                                            }
                                            ?>
                                            <label>NUPTK <span class="text-secondary">(Otomatis/Manual)</span></label>
                                            <input type="text" name="nuptk" class="form-control" value="<?= $new_nuptk; ?>" maxlength="16" oninput="this.value = this.value.replace(/[^0-9]/g, '');">
                                            <small class="text-muted">NUPTK maksimal 16 angka.</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="form-group">
                                            <label>Email <span class="text-danger">*</span></label>
                                            <input type="email" name="email" class="form-control" placeholder="Contoh: guru@email.com" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="form-group">
                                            <label>No. Telepon / WhatsApp <span class="text-danger">*</span></label>
                                            <input type="text" name="no_telp" class="form-control" placeholder="Contoh: 0812XXXXXXXX" required>
                                        </div>
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <div class="form-group">
                                            <label>Alamat Rumah <span class="text-danger">*</span></label>
                                            <textarea name="alamat" class="form-control" rows="3" placeholder="Masukkan alamat lengkap" required></textarea>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <div class="d-flex justify-content-end" style="gap: 10px;">
                                    <a href="data-guru.php" class="btn btn-secondary">Batal</a>
                                    <button type="submit" class="btn btn-primary">Simpan Data Guru</button>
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
