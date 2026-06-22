<?php
include '../includes/cek_login.php';
include '../includes/koneksi.php';

// Query untuk mengambil data kelas dan jumlah siswa per kelas
$query = "SELECT k.id_kelas, k.nama_kelas, p.nama_lengkap as wali_kelas, COUNT(s.id) as jumlah_siswa 
          FROM tb_kelas k 
          LEFT JOIN tb_pengguna p ON k.id_guru = p.id
          LEFT JOIN tb_siswa s ON k.id_kelas = s.id_kelas 
          GROUP BY k.id_kelas 
          ORDER BY k.nama_kelas ASC";
$result = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kelas - SIPANDA</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Main Style -->
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .filter-bar { display: flex; flex-wrap: wrap; gap: 15px; align-items: center; }
        @media (max-width: 576px) { .filter-bar { flex-direction: column; align-items: stretch; } .filter-bar .btn { width: 100%; } }
        .action-btns .btn { padding: 0.3rem 0.5rem; font-size: 0.85rem; }
        .clickable-row { cursor: pointer; transition: background 0.2s; }
        .clickable-row:hover { background-color: rgba(16, 185, 129, 0.05) !important; }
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
                    <div class="row mb-2 align-items-center" style="align-items: center;">
                        <div class="col-sm-6">
                            <h1 class="m-0">Manajemen Data Kelas</h1>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main content -->
            <div class="content">
                <div class="container-fluid">
                    <div class="card">
                        <div class="card-header border-0" style="padding-bottom: 0;">
                            <div class="d-flex justify-content-end filter-bar" style="width: 100%;">
                                <!-- Add Button -->
                                <div>
                                    <a href="tambah-kelas.php" class="btn btn-primary" style="height: 38px; display: flex; align-items: center; gap: 8px;">
                                        <i class="fas fa-plus"></i> Tambah Kelas Baru
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="card-body table-responsive mt-3">
                            <table class="table table-striped table-valign-middle">
                                <thead>
                                    <tr>
                                        <th style="width: 50px; text-align: center;">No</th>
                                        <th>Nama Kelas</th>
                                        <th>Wali Kelas</th>
                                        <th style="text-align: center;">Jumlah Siswa</th>
                                        <th style="text-align: center; width: 120px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $no = 1;
                                    while($row = mysqli_fetch_assoc($result)): 
                                    ?>
                                    <tr class="clickable-row">
                                        <td style="text-align: center; color: var(--text-secondary);"><?= $no++; ?></td>
                                        <td style="font-weight: 600; font-family: var(--font-heading); font-size: 1.1rem; color: var(--secondary-color);">
                                            <a href="detail-kelas.php?id=<?= $row['id_kelas']; ?>" style="color: inherit; text-decoration: none;">
                                                <?= htmlspecialchars($row['nama_kelas']); ?>
                                            </a>
                                        </td>
                                        <td><?= htmlspecialchars($row['wali_kelas'] ?? '-'); ?></td>
                                        <td style="text-align: center; font-weight: bold;"><?= $row['jumlah_siswa']; ?></td>
                                        <td style="text-align: center;" class="action-btns">
                                            <a href="edit-kelas.php?id=<?= $row['id_kelas']; ?>" class="btn btn-warning" style="background: rgba(245, 158, 11, 0.15); color: #b45309; box-shadow: none;" title="Edit"><i class="fas fa-edit"></i></a>
                                            <a href="proses_aksi_kelas.php?aksi=hapus&id=<?= $row['id_kelas']; ?>" class="btn btn-danger" style="background: rgba(239, 68, 68, 0.15); color: #dc2626; box-shadow: none;" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus kelas ini?')"><i class="fas fa-trash"></i></a>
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
        
        <!-- Main Footer -->
        <footer class="main-footer">
            <div class="float-right d-none d-sm-inline-block">
                <b>Version</b> 1.0.0
            </div>
            <strong>Copyright &copy; 2026 <a href="#">SIPANDA-KB-BA-TPA Restu 2 Malang</a>.</strong> All rights reserved.
        </footer>
    </div>

    <script src="../js/script.js"></script>
</body>
</html>
