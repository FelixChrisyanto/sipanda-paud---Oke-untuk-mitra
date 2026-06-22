<?php
include '../includes/cek_login.php';
include '../includes/koneksi.php';

// Cek ID Kelas
if(!isset($_GET['id'])) {
    header("Location: data-kelas.php");
    exit;
}

$id_kelas = mysqli_real_escape_string($koneksi, $_GET['id']);

// Ambil info kelas
$query_kelas = "SELECT k.*, p.nama_lengkap as wali_kelas 
                FROM tb_kelas k 
                LEFT JOIN tb_pengguna p ON k.id_guru = p.id 
                WHERE k.id_kelas = '$id_kelas'";
$result_kelas = mysqli_query($koneksi, $query_kelas);
$data_kelas = mysqli_fetch_assoc($result_kelas);

if(!$data_kelas) {
    echo "Kelas tidak ditemukan!";
    exit;
}

// Ambil daftar siswa di kelas tersebut
$query_siswa = "SELECT * FROM tb_siswa WHERE id_kelas = '$id_kelas' ORDER BY nama_siswa ASC";
$result_siswa = mysqli_query($koneksi, $query_siswa);
$jumlah_siswa = mysqli_num_rows($result_siswa);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Kelas - <?= htmlspecialchars($data_kelas['nama_kelas']); ?></title>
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
                            <h1 class="m-0"><i class="fas fa-school mr-2"></i> Detail <?= htmlspecialchars($data_kelas['nama_kelas']); ?></h1>
                        </div>
                    </div>
                </div>
            </div>

            <div class="content">
                <div class="container-fluid">
                    <div class="row">
                        <!-- Info Box -->
                        <div class="col-md-4">
                            <div class="card card-primary card-outline">
                                <div class="card-body box-profile">
                                    <h3 class="profile-username text-center" style="color: var(--secondary-color); font-weight: bold;"><?= htmlspecialchars($data_kelas['nama_kelas']); ?></h3>
                                    <p class="text-muted text-center">Wali Kelas: <?= htmlspecialchars($data_kelas['wali_kelas'] ?? 'Belum ditentukan'); ?></p>
                                    <ul class="list-group list-group-unbordered mb-3">
                                        <li class="list-group-item">
                                            <b>Total Siswa</b> <a class="float-right text-bold"><?= $jumlah_siswa; ?></a>
                                        </li>
                                    </ul>
                                    <a href="data-kelas.php" class="btn btn-secondary btn-block"><b>Kembali</b></a>
                                </div>
                            </div>
                        </div>

                        <!-- Student List -->
                        <div class="col-md-8">
                            <div class="card">
                                <div class="card-header border-0">
                                    <h3 class="card-title" style="font-weight: 600;">Daftar Siswa</h3>
                                </div>
                                <div class="card-body table-responsive p-0">
                                    <table class="table table-striped table-valign-middle">
                                        <thead>
                                            <tr>
                                                <th style="width: 50px; text-align: center;">No</th>
                                                <th>Nama Siswa</th>
                                                <th>NIS</th>
                                                <th style="text-align: center;">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                            $no = 1;
                                            if($jumlah_siswa > 0):
                                                while($s = mysqli_fetch_assoc($result_siswa)): 
                                            ?>
                                            <tr>
                                                <td style="text-align: center;"><?= $no++; ?></td>
                                                <td style="font-weight: 500;"><?= htmlspecialchars($s['nama_siswa']); ?></td>
                                                <td><?= htmlspecialchars($s['nis']); ?></td>
                                                <td style="text-align: center;">
                                                    <?php if($s['status'] == 'Aktif'): ?>
                                                        <span class="badge" style="background-color: rgba(16, 185, 129, 0.15); color: #059669;">Aktif</span>
                                                    <?php else: ?>
                                                        <span class="badge" style="background-color: rgba(245, 158, 11, 0.15); color: #b45309;"><?= $s['status']; ?></span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                            <?php endwhile; ?>
                                            <?php else: ?>
                                            <tr>
                                                <td colspan="4" class="text-center" style="padding: 20px;">Belum ada siswa di kelas ini.</td>
                                            </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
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
