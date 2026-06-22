<?php
include '../includes/cek_login.php';
include '../includes/koneksi.php';

// Menangkap filter dari URL (jika ada)
$filter_kelas = isset($_GET['kelas']) ? $_GET['kelas'] : '';
$filter_ta    = isset($_GET['tahun_ajaran']) ? $_GET['tahun_ajaran'] : '';
$search = isset($_GET['search']) ? mysqli_real_escape_string($koneksi, $_GET['search']) : '';

// Fetch teacher's ID and classes
$id_user = $_SESSION['user_id'];
$res_my_classes = mysqli_query($koneksi, "SELECT id_kelas FROM tb_kelas WHERE id_guru = '$id_user'");
$my_class_ids = [];
while($cl = mysqli_fetch_assoc($res_my_classes)) $my_class_ids[] = $cl['id_kelas'];
$class_in_clause = !empty($my_class_ids) ? implode(',', $my_class_ids) : '0';

// Query Dasar (KHUSUS GURU: Hanya siswa di kelas ampuan sendiri)
$query = "SELECT s.*, k.nama_kelas, ta.tahun_ajaran as ta_name
          FROM tb_siswa s 
          LEFT JOIN tb_kelas k ON s.id_kelas = k.id_kelas 
          LEFT JOIN tb_tahun_ajaran ta ON s.id_tahun_ajaran = ta.id_tahun_ajaran
          WHERE s.id_kelas IN ($class_in_clause)";

// Tambah Filter Pencarian
if ($search != '') {
    $query .= " AND (s.nama_siswa LIKE '%$search%' OR s.nis LIKE '%$search%')";
}

// Tambah Filter Kelas
if ($filter_kelas != '') {
    $query .= " AND s.id_kelas = '$filter_kelas'";
}

// Tambah Filter Tahun Ajaran
if ($filter_ta != '') {
    $query .= " AND s.id_tahun_ajaran = '$filter_ta'";
}

$query .= " ORDER BY s.id DESC";
$result = mysqli_query($koneksi, $query);

// Hitung total untuk info di footer
$total_tampil = mysqli_num_rows($result);
$total_query_all = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tb_siswa WHERE id_kelas IN ($class_in_clause)");
$total_siswa_all = mysqli_fetch_assoc($total_query_all)['total'];

// Ambil data kelas untuk dropdown filter (Hanya kelas miliknya)
$query_kelas = "SELECT * FROM tb_kelas WHERE id_guru = '$id_user'";
$result_kelas = mysqli_query($koneksi, $query_kelas);

// Ambil data tahun ajaran untuk dropdown filter
$query_ta = "SELECT * FROM tb_tahun_ajaran ORDER BY tahun_ajaran DESC";
$result_ta = mysqli_query($koneksi, $query_ta);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa - SIPANDA</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Main Style -->
    <link rel="stylesheet" href="../css/style.css">
    <style>
        /* Custom tweaks for data table filters */
        .filter-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            align-items: center;
        }
        @media (max-width: 576px) {
            .filter-bar { flex-direction: column; align-items: stretch; }
            .filter-bar .input-group, .filter-bar select, .filter-bar .btn { width: 100%; }
        }
        
        .badge {
            padding: 0.35em 0.65em;
            font-size: 0.85em;
            font-weight: 600;
            border-radius: 0.25rem;
        }
        .badge-success { background-color: rgba(16, 185, 129, 0.15); color: #059669; }
        .badge-warning { background-color: rgba(245, 158, 11, 0.15); color: #b45309; }
        
        .pagination { display: flex; list-style: none; padding: 0; margin: 0; gap: 5px; }
        .page-link {
            padding: 0.5rem 0.75rem;
            color: var(--text-secondary);
            background-color: #fff;
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            font-weight: 500;
            transition: all var(--transition-fast);
        }
        .page-item.active .page-link {
            z-index: 3;
            color: #fff;
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
        }
        .page-link:hover {
            background-color: #f1f5f9;
            color: var(--primary-color);
        }
        .page-item.disabled .page-link {
            color: #cbd5e1;
            pointer-events: none;
            background-color: #f8fafc;
        }
        
        .action-btns .btn {
            padding: 0.3rem 0.5rem;
            font-size: 0.85rem;
        }
    </style>
</head>
<body class="sidebar-mini layout-fixed">
    <div class="wrapper">

        <?php include '../includes/navbar.php'; ?>

        <?php include '../includes/sidebar.php'; ?>

        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2 align-items-center" style="align-items: center;">
                        <div class="col-sm-6">
                            <h1 class="m-0">Manajemen Data Siswa</h1>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main content -->
            <div class="content">
                <div class="container-fluid">
                    <div class="card">
                        <div class="card-header border-0" style="padding-bottom: 0;">
                            <form action="" method="GET" class="d-flex justify-content-between filter-bar" style="justify-content: space-between; width: 100%;">
                                <!-- Filters & Search -->
                                <div class="d-flex" style="gap: 15px; display: flex;">
                                    <div style="width: 160px;">
                                        <select name="kelas" class="form-control" style="height: 38px;" onchange="this.form.submit()">
                                            <option value="">Semua Kelas</option>
                                            <?php while($rk = mysqli_fetch_assoc($result_kelas)): ?>
                                                <option value="<?= $rk['id_kelas']; ?>" <?= $filter_kelas == $rk['id_kelas'] ? 'selected' : ''; ?>>
                                                    <?= $rk['nama_kelas']; ?>
                                                </option>
                                            <?php endwhile; ?>
                                        </select>
                                    </div>
                                    <div style="width: 160px;">
                                        <select name="tahun_ajaran" class="form-control" style="height: 38px;" onchange="this.form.submit()">
                                            <option value="">Semua TA</option>
                                            <?php while($rta = mysqli_fetch_assoc($result_ta)): ?>
                                                <option value="<?= $rta['id_tahun_ajaran']; ?>" <?= $filter_ta == $rta['id_tahun_ajaran'] ? 'selected' : ''; ?>>
                                                    <?= $rta['tahun_ajaran']; ?>
                                                </option>
                                            <?php endwhile; ?>
                                        </select>
                                    </div>
                                    <div class="input-group" style="width: 250px; margin-bottom: 0;">
                                        <input type="text" name="search" class="form-control" placeholder="Cari Nama / NIS..." style="height: 38px;" value="<?= htmlspecialchars($search); ?>">
                                        <div class="input-group-append">
                                            <button type="submit" class="btn btn-secondary" style="padding: 0 15px; border-radius: 0 var(--radius-md) var(--radius-md) 0;">
                                                <i class="fas fa-search"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <a href="data-siswa.php" class="btn btn-outline-secondary" title="Reset Filter" style="height: 38px; display: flex; align-items: center; border-radius: var(--radius-md);">
                                        <i class="fas fa-sync-alt"></i>
                                    </a>
                                </div>
                                <!-- Add Button (Guru tidak bisa tambah siswa) -->
                                <div style="height: 38px;"></div>
                            </form>
                        </div>

                        <div class="card-body table-responsive mt-3">
                            <table class="table table-striped table-valign-middle">
                                <thead>
                                    <tr>
                                        <th style="width: 50px; text-align: center;">No</th>
                                        <th>Nama Siswa</th>
                                        <th>NIS</th>
                                        <th style="text-align: center;">JK</th>
                                        <th>Tempat, Tgl Lahir</th>
                                        <th>Kelas / TA</th>
                                        <th>Ayah</th>
                                        <th style="text-align: center;">Status</th>
                                        <th style="text-align: center; width: 80px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $no = 1;
                                    if(mysqli_num_rows($result) > 0):
                                        while($row = mysqli_fetch_assoc($result)): 
                                            // Menentukan warna badge kelas persis sesuai template asli
                                            $kelas_style = "background: rgba(14, 165, 233, 0.15); color: #0284c7;"; // Default A1
                                            if(strpos($row['nama_kelas'], 'B1') !== false) $kelas_style = "background: rgba(139, 92, 246, 0.15); color: #6d28d9;";
                                            if(strpos($row['nama_kelas'], 'B2') !== false) $kelas_style = "background: rgba(236, 72, 153, 0.15); color: #be185d;";
                                            if(strpos($row['nama_kelas'], 'A2') !== false) $kelas_style = "background: rgba(245, 158, 11, 0.15); color: #b45309;";
                                            
                                            // Menentukan warna badge status
                                            $status_class = "badge-success";
                                            if($row['status'] == 'Cuti') $status_class = "badge-warning";
                                    ?>
                                    <tr>
                                        <td style="text-align: center; color: var(--text-secondary);"><?= $no++; ?></td>
                                        <td style="font-weight: 500; font-family: var(--font-heading);"><?= htmlspecialchars($row['nama_siswa']); ?> <br><small class="text-muted"><?= htmlspecialchars($row['nama_panggilan'] ?? ''); ?></small></td>
                                        <td><?= htmlspecialchars($row['nis']); ?></td>
                                        <td style="text-align: center;"><?= $row['jenis_kelamin'] == 'Laki-laki' ? 'L' : 'P'; ?></td>
                                        <td><?= htmlspecialchars($row['tempat_lahir'] ?? ''); ?>, <?= date('d/m/Y', strtotime($row['tanggal_lahir'])); ?></td>
                                        <td>
                                            <span class="badge" style="<?= $kelas_style; ?>"><?= htmlspecialchars($row['nama_kelas'] ?? 'Belum Set'); ?></span>
                                            <br><small class="text-muted"><?= htmlspecialchars($row['ta_name'] ?? '-'); ?></small>
                                        </td>
                                        <td><?= htmlspecialchars($row['nama_ayah'] ?? '-'); ?></td>
                                        <td style="text-align: center;"><span class="badge <?= $status_class; ?>"><?= $row['status']; ?></span></td>
                                        <td style="text-align: center;" class="action-btns">
                                            <a href="view-siswa.php?id=<?= $row['id']; ?>" class="btn btn-info" 
                                                style="background: rgba(14, 165, 233, 0.15); color: #0284c7; box-shadow: none;" 
                                                title="Detail Lengkap">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <button onclick="window.open('view-siswa.php?id=<?= $row['id']; ?>&print=true', '_blank')" class="btn btn-success" 
                                                style="background: rgba(16, 185, 129, 0.15); color: #059669; box-shadow: none;" 
                                                title="Cetak Profil">
                                                <i class="fas fa-print"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                    <?php else: ?>
                                    <tr>
                                        <td colspan="8" style="text-align: center; padding: 20px;">Data siswa tidak ditemukan.</td>
                                    </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Footer with Pagination UI (UI only for match) -->
                        <div class="card-footer" style="background-color: transparent; border-top: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center;">
                            <div style="color: var(--text-secondary); font-size: 0.9rem;">
                                Menampilkan <?= $total_tampil; ?> dari <?= $total_siswa_all; ?> siswa
                            </div>
                            <ul class="pagination">
                                <li class="page-item disabled"><a class="page-link" href="#"><i class="fas fa-chevron-left"></i></a></li>
                                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                <li class="page-item disabled"><a class="page-link" href="#"><i class="fas fa-chevron-right"></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <footer class="main-footer">
            <div class="float-right d-none d-sm-inline-block">
                <b>Version</b> 1.0.0
            </div>
            <strong>Copyright &copy; 2026 <a href="#">SIPANDA-KB-BA-TPA Restu 2 Malang</a>.</strong> All rights reserved.
        </footer>
    </div>

    <!-- Script for Sidebar Toggle -->
    <script src="../js/script.js"></script>
</body>
</html>
