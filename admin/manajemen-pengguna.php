<?php 
include '../includes/cek_login.php';
include '../includes/koneksi.php'; 

// Memproses Filter & Search
$search = isset($_GET['search']) ? mysqli_real_escape_string($koneksi, $_GET['search']) : '';
$role = isset($_GET['role']) ? mysqli_real_escape_string($koneksi, $_GET['role']) : '';
$status = isset($_GET['status']) ? mysqli_real_escape_string($koneksi, $_GET['status']) : '';

$cond = [];
if ($search != '') $cond[] = "(p.nama_lengkap LIKE '%$search%' OR p.email LIKE '%$search%')";
if ($role != '') $cond[] = "p.role = '$role'";
if ($status != '') $cond[] = "p.status_akun = '$status'";

$where = count($cond) > 0 ? " WHERE " . implode(" AND ", $cond) : "";
$query_sql = "SELECT p.*, s.nama_siswa FROM tb_pengguna p LEFT JOIN tb_siswa s ON p.id_siswa = s.id" . $where . " ORDER BY p.id DESC";
$query = mysqli_query($koneksi, $query_sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pengguna - SIPANDA</title>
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
            <div class="page-header">
                <div class="page-title">
                    <h1><i class="fas fa-users-cog mr-3"></i> Manajemen Pengguna</h1>
                    <p>Kelola akun pengguna, hak akses (role), dan status aktifasi sistem.</p>
                </div>
            </div>

            <div class="content">
                <div class="container-fluid p-0">
                    <div class="card table-card">
                        <div class="card-header border-0" style="padding: 1.25rem 1.5rem;">
                            <form action="manajemen-pengguna.php" method="GET">
                                <div class="row align-items-end gx-3">
                                    <div class="col-3">
                                        <div class="form-group mb-0">
                                            <label class="font-weight-bold small text-muted text-uppercase mb-2 d-block" style="letter-spacing: 0.3px;">Cari</label>
                                            <div class="search-container">
                                                <i class="fas fa-search"></i>
                                                <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" class="form-control" placeholder="Nama/Email..." style="height: 2.5rem !important;">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-2">
                                        <div class="form-group mb-0">
                                            <label class="font-weight-bold small text-muted text-uppercase mb-2 d-block" style="letter-spacing: 0.3px;">Role</label>
                                            <select name="role" class="form-control select2" style="width: 100% !important;">
                                                <option value="">Semua</option>
                                                <option value="admin" <?= $role == 'admin' ? 'selected' : '' ?>>Admin</option>
                                                <option value="kepsek" <?= $role == 'kepsek' ? 'selected' : '' ?>>Kepsek</option>
                                                <option value="guru" <?= $role == 'guru' ? 'selected' : '' ?>>Guru</option>
                                                <option value="tu" <?= $role == 'tu' ? 'selected' : '' ?>>TU</option>
                                                <option value="ortu" <?= $role == 'ortu' ? 'selected' : '' ?>>Ortu</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-2">
                                        <div class="form-group mb-0">
                                            <label class="font-weight-bold small text-muted text-uppercase mb-2 d-block" style="letter-spacing: 0.3px;">Status</label>
                                            <select name="status" class="form-control select2" style="width: 100% !important;">
                                                <option value="">Semua</option>
                                                <option value="pending" <?= $status == 'pending' ? 'selected' : '' ?>>Pending</option>
                                                <option value="active" <?= $status == 'active' ? 'selected' : '' ?>>Aktif</option>
                                                <option value="inactive" <?= $status == 'inactive' ? 'selected' : '' ?>>Nonaktif</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-2">
                                        <div class="form-group mb-0">
                                            <label class="d-block mb-2">&nbsp;</label>
                                            <button type="submit" class="btn btn-secondary w-100" style="height: 2.5rem !important; border-radius: 10px; font-size: 0.8rem; font-weight: 600;">
                                                <i class="fas fa-filter mr-1"></i> FILTER
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col-3">
                                        <div class="form-group mb-0">
                                            <label class="d-block mb-2">&nbsp;</label>
                                            <a href="tambah-pengguna.php" class="btn btn-primary w-100 shadow-sm" style="height: 2.5rem !important; border-radius: 10px; font-weight: 700; font-size: 0.8rem; display: flex; align-items: center; justify-content: center;">
                                                <i class="fas fa-user-plus mr-1"></i> TAMBAH PENGGUNA
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table guru-table mb-0">
                                    <thead>
                                        <tr>
                                            <th width="70" class="text-center">NO</th>
                                            <th>INFORMASI PENGGUNA</th>
                                            <th>HAK AKSES / ROLE</th>
                                            <th>DETAIL TAMBAHAN</th>
                                            <th class="text-center">STATUS</th>
                                            <th width="160" class="text-center">AKSI</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $no = 1;
                                        if (!$query) {
                                            echo "<tr><td colspan='6' class='text-center text-danger p-4'>Error Database: " . mysqli_error($koneksi) . "</td></tr>";
                                        } elseif (mysqli_num_rows($query) == 0) {
                                            echo "<tr><td colspan='6' class='text-center p-5'><div class='text-muted'><i class='fas fa-user-slash fa-3x mb-3'></i><br>Belum ada data pengguna ditemukan.</div></td></tr>";
                                        } else {
                                            while($data = mysqli_fetch_array($query)) {
                                                $role_class = 'role-guru';
                                                $role_name = ucfirst($data['role']);
                                                if($data['role'] == 'admin') $role_class = 'role-admin';
                                                elseif($data['role'] == 'ortu') { $role_class = 'role-walimurid'; $role_name = 'Wali Murid'; }
                                                elseif($data['role'] == 'kepsek') { $role_class = 'role-kepsek'; $role_name = 'Kepala Sekolah'; }
                                                elseif($data['role'] == 'tu') { $role_class = 'role-tu'; $role_name = 'Tata Usaha'; }
                                                
                                                $status_class = 'status-aktif';
                                                if($data['status_akun'] == 'pending') $status_class = 'status-cuti';
                                                else if($data['status_akun'] == 'inactive') $status_class = 'status-nonaktif';
                                            ?>
                                            <tr>
                                                <td class="text-center text-muted font-weight-bold"><?= $no++ ?></td>
                                                <td style="padding: 1.25rem 1.5rem !important;">
                                                    <div class="guru-info">
                                                        <span class="guru-name" style="font-size: 1rem;"><?= htmlspecialchars($data['nama_lengkap']) ?></span>
                                                        <span class="guru-sub" style="font-size: 0.85rem; color: #64748b;"><?= htmlspecialchars($data['email']) ?></span>
                                                    </div>
                                                </td>
                                                <td><span class="badge-role <?= $role_class ?>"><?= $role_name ?></span></td>
                                                <td>
                                                    <?php if($data['role'] == 'ortu'): ?>
                                                        <div class="guru-info">
                                                            <span class="guru-sub font-weight-bold" style="color: #1e293b;"><i class="fas fa-child mr-2 text-pink"></i><?= htmlspecialchars($data['nama_siswa'] ?: 'Belum ditautkan') ?></span>
                                                        </div>
                                                    <?php else: ?>
                                                        <span class="text-muted small">--</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge-status <?= $status_class ?>">
                                                        <?= ucfirst($data['status_akun']) ?>
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    <div class="d-flex justify-content-center align-items-center">
                                                        <?php if($data['status_akun'] == 'pending'): ?>
                                                            <a href="proses_aksi_pengguna.php?aksi=approve&id=<?= $data['id'] ?>" class="btn-edit-guru" title="Approve"><i class="fas fa-check"></i></a>
                                                        <?php elseif($data['status_akun'] == 'active'): ?>
                                                            <a href="proses_aksi_pengguna.php?aksi=suspend&id=<?= $data['id'] ?>" class="btn-delete-guru" style="background: #f8fafc !important; color: #64748b !important; border-color: #e2e8f0 !important;" title="Suspend"><i class="fas fa-ban"></i></a>
                                                        <?php elseif($data['status_akun'] == 'inactive'): ?>
                                                            <a href="proses_aksi_pengguna.php?aksi=activate&id=<?= $data['id'] ?>" class="btn-edit-guru" title="Activate"><i class="fas fa-redo"></i></a>
                                                        <?php endif; ?>
                                                        
                                                        <a href="edit-pengguna.php?id=<?= $data['id'] ?>" class="btn-edit-guru" title="Edit"><i class="fas fa-edit"></i></a>
                                                        
                                                        <a href="proses_aksi_pengguna.php?aksi=delete&id=<?= $data['id'] ?>" class="btn-delete-guru" title="Hapus" onclick="return confirm('Hapus PERMANEN?')"><i class="fas fa-trash-alt"></i></a>
                                                    </div>
                                                </td>
                                            </tr>
                                            <?php } 
                                        } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        
                        <div class="pagination-container" style="background: #f8fafc; border-bottom-left-radius: 20px; border-bottom-right-radius: 20px;">
                            <div class="text-muted small font-weight-bold text-uppercase">
                                <?php
                                $total_data = $query ? mysqli_num_rows($query) : 0;
                                echo "Menampilkan " . ($total_data > 0 ? "1 hingga $total_data dari" : "0 dari") . " $total_data pengguna";
                                ?>
                            </div>
                            <ul class="pagination-list">
                                <li><a href="#" class="pagination-link"><i class="fas fa-chevron-left"></i></a></li>
                                <li><a href="#" class="pagination-link active">1</a></li>
                                <li><a href="#" class="pagination-link"><i class="fas fa-chevron-right"></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <footer class="main-footer"><strong>Copyright &copy; 2026 SIPANDA.</strong></footer>
    </div>
    
    <script>
        $(document).ready(function() {
            if ($.fn.select2) {
                $('.select2').select2({
                    placeholder: "Pilih salah satu...",
                    allowClear: true,
                    width: '100%'
                });
            }
        });
    </script>
    <script src="../js/script.js"></script>
</body>
</html>
