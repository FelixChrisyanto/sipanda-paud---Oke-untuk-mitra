<?php
include '../includes/cek_login.php';
include '../includes/koneksi.php';

// Check if user is admin
if ($_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

// Query untuk mengambil data tahun ajaran
$query = "SELECT * FROM tb_tahun_ajaran ORDER BY tahun_ajaran DESC";
$result = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Tahun Ajaran - SIPANDA</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Main Style -->
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .filter-bar { display: flex; flex-wrap: wrap; gap: 15px; align-items: center; }
        .action-btns .btn { padding: 0.3rem 0.5rem; font-size: 0.85rem; }
        .status-badge {
            padding: 0.35em 0.65em;
            font-size: 0.85em;
            font-weight: 600;
            border-radius: 0.25rem;
        }
        .status-active { background-color: rgba(16, 185, 129, 0.15); color: #059669; }
        .status-inactive { background-color: rgba(239, 68, 68, 0.15); color: #dc2626; }
    </style>
</head>
<body class="sidebar-mini layout-fixed">
    <div class="wrapper">

        <?php include '../includes/navbar.php'; ?>
        <?php include '../includes/sidebar.php'; ?>

        <!-- Content Wrapper -->
        <div class="content-wrapper">
            <!-- Content Header -->
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2 align-items-center">
                        <div class="col-sm-6">
                            <h1 class="m-0">Manajemen Tahun Ajaran</h1>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main content -->
            <div class="content">
                <div class="container-fluid">
                    <div class="card">
                        <div class="card-header border-0 bg-white">
                            <div class="d-flex justify-content-between align-items-center">
                                <h3 class="card-title font-weight-bold">Daftar Tahun Ajaran</h3>
                                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalTambah" style="border-radius: 10px;">
                                    <i class="fas fa-plus mr-1"></i> Tambah TA
                                </button>
                            </div>
                        </div>

                        <?php if(isset($_GET['msg'])): ?>
                        <div style="padding: 0 1.5rem;">
                            <?php 
                            $type = $_GET['type'] ?? 'info';
                            $class = "callout-info";
                            if($type == 'success') $class = "callout-success";
                            if($type == 'danger') $class = "callout-danger";
                            ?>
                            <div class="callout <?= $class; ?> mt-3">
                                <p style="margin:0;"><?= htmlspecialchars($_GET['msg']); ?></p>
                            </div>
                        </div>
                        <?php endif; ?>

                        <div class="card-body table-responsive">
                            <table class="table table-striped table-valign-middle">
                                <thead>
                                    <tr>
                                        <th style="width: 50px; text-align: center;">No</th>
                                        <th>Tahun Ajaran</th>
                                        <th style="text-align: center;">Status</th>
                                        <th style="text-align: center;">Dibuat Pada</th>
                                        <th style="text-align: center; width: 120px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $no = 1;
                                    while($row = mysqli_fetch_assoc($result)): 
                                        $status_class = $row['status'] == 'Aktif' ? 'status-active' : 'status-inactive';
                                    ?>
                                    <tr>
                                        <td style="text-align: center;"><?= $no++; ?></td>
                                        <td style="font-weight: 600; color: var(--secondary-color); font-size: 1.1rem;">
                                            <?= htmlspecialchars($row['tahun_ajaran']); ?>
                                        </td>
                                        <td style="text-align: center;">
                                            <span class="status-badge <?= $status_class; ?>"><?= $row['status']; ?></span>
                                        </td>
                                        <td style="text-align: center; color: var(--text-secondary);">
                                            <?= date('d/m/Y H:i', strtotime($row['created_at'])); ?>
                                        </td>
                                        <td style="text-align: center;" class="action-btns">
                                            <button class="btn btn-warning btn-edit" 
                                                data-id="<?= $row['id_tahun_ajaran']; ?>" 
                                                data-ta="<?= htmlspecialchars($row['tahun_ajaran']); ?>" 
                                                data-status="<?= $row['status']; ?>"
                                                style="background: rgba(245, 158, 11, 0.15); color: #b45309; box-shadow: none;" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <a href="proses_aksi_tahun_ajaran.php?aksi=hapus&id=<?= $row['id_tahun_ajaran']; ?>" 
                                               class="btn btn-danger" 
                                               style="background: rgba(239, 68, 68, 0.15); color: #dc2626; box-shadow: none;" 
                                               title="Hapus" 
                                               onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Tambah -->
        <div class="modal fade" id="modalTambah" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content" style="border-radius: 15px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                    <div class="modal-header" style="border-bottom: 1px solid #f1f5f9;">
                        <h5 class="modal-title font-weight-bold">Tambah Tahun Ajaran</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form action="proses_aksi_tahun_ajaran.php" method="POST">
                        <input type="hidden" name="aksi" value="tambah">
                        <div class="modal-body">
                            <div class="form-group">
                                <label>Tahun Ajaran</label>
                                <input type="text" name="tahun_ajaran" class="form-control" placeholder="Contoh: 2024/2025" required style="border-radius: 10px;">
                                <small class="text-muted">Gunakan format YYYY/YYYY (misal: 2024/2025)</small>
                            </div>
                            <div class="form-group">
                                <label>Status</label>
                                <select name="status" class="form-control" style="border-radius: 10px;">
                                    <option value="Aktif">Aktif</option>
                                    <option value="Tidak Aktif">Tidak Aktif</option>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer" style="border-top: none;">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal" style="border-radius: 10px;">Batal</button>
                            <button type="submit" class="btn btn-primary" style="border-radius: 10px;">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal Edit -->
        <div class="modal fade" id="modalEdit" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content" style="border-radius: 15px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                    <div class="modal-header" style="border-bottom: 1px solid #f1f5f9;">
                        <h5 class="modal-title font-weight-bold">Edit Tahun Ajaran</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form action="proses_aksi_tahun_ajaran.php" method="POST">
                        <input type="hidden" name="aksi" value="edit">
                        <input type="hidden" name="id_tahun_ajaran" id="edit_id">
                        <div class="modal-body">
                            <div class="form-group">
                                <label>Tahun Ajaran</label>
                                <input type="text" name="tahun_ajaran" id="edit_ta" class="form-control" required style="border-radius: 10px;">
                            </div>
                            <div class="form-group">
                                <label>Status</label>
                                <select name="status" id="edit_status" class="form-control" style="border-radius: 10px;">
                                    <option value="Aktif">Aktif</option>
                                    <option value="Tidak Aktif">Tidak Aktif</option>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer" style="border-top: none;">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal" style="border-radius: 10px;">Batal</button>
                            <button type="submit" class="btn btn-primary" style="border-radius: 10px;">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <footer class="main-footer">
            <strong>Copyright &copy; 2026 <a href="#">SIPANDA</a>.</strong> All rights reserved.
        </footer>
    </div>

    <!-- jQuery & Bootstrap for Modals -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.btn-edit').on('click', function() {
                var id = $(this).data('id');
                var ta = $(this).data('ta');
                var status = $(this).data('status');
                
                $('#edit_id').val(id);
                $('#edit_ta').val(ta);
                $('#edit_status').val(status);
                
                $('#modalEdit').modal('show');
            });
        });
    </script>
    <script src="../js/script.js"></script>
</body>
</html>
