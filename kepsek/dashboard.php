<?php
include '../includes/cek_login.php';
include '../includes/koneksi.php';

// Kepsek Dashboard stats
$q_siswa = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tb_siswa");
$total_siswa = mysqli_fetch_assoc($q_siswa)['total'];

$q_guru = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tb_guru");
$total_guru = mysqli_fetch_assoc($q_guru)['total'];

$q_kelas = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tb_kelas");
$total_kelas = mysqli_fetch_assoc($q_kelas)['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kepala Sekolah Dashboard - SIPANDA</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="sidebar-mini layout-fixed">
    <div class="wrapper">
        <?php include '../includes/navbar.php'; ?>
        <?php include '../includes/sidebar.php'; ?>

        <div class="content-wrapper">
            <div class="content-header">
                <div class="container-fluid">
                    <h1 class="m-0">Dashboard Kepala Sekolah</h1>
                    <p class="text-muted">Pantau seluruh perkembangan akademik dan data operasional sekolah.</p>
                </div>
            </div>

            <div class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-4 col-sm-6">
                            <div class="small-box bg-info">
                                <div class="inner"><h3><?= $total_siswa ?></h3><p>Total Siswa</p></div>
                                <div class="icon"><i class="fas fa-user-graduate"></i></div>
                                <a href="data-siswa.php" class="small-box-footer">Lihat Data <i class="fas fa-arrow-circle-right"></i></a>
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-6">
                            <div class="small-box bg-success">
                                <div class="inner"><h3><?= $total_guru ?></h3><p>Total Guru</p></div>
                                <div class="icon"><i class="fas fa-chalkboard-teacher"></i></div>
                                <a href="data-guru.php" class="small-box-footer">Lihat Data <i class="fas fa-arrow-circle-right"></i></a>
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-12">
                            <div class="small-box bg-warning">
                                <div class="inner"><h3><?= $total_kelas ?></h3><p>Total Kelas</p></div>
                                <div class="icon"><i class="fas fa-school"></i></div>
                                <a href="data-kelas.php" class="small-box-footer">Lihat Data <i class="fas fa-arrow-circle-right"></i></a>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header border-0"><h3 class="card-title">Agenda Pembelajaran</h3></div>
                                <div class="card-body">
                                    <p>Tinjau rencana pembelajaran mingguan yang telah disusun oleh guru.</p>
                                    <a href="agenda.php" class="btn btn-outline-primary">Buka Agenda</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header border-0"><h3 class="card-title">Penilaian & Laporan</h3></div>
                                <div class="card-body">
                                    <p>Monitor capaian perkembangan anak dan rekapitulasi penilaian kelas.</p>
                                    <a href="laporan.php" class="btn btn-outline-success">Buka Laporan</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <footer class="main-footer"><strong>Copyright &copy; 2026 SIPANDA.</strong></footer>
    </div>
    <script src="../js/script.js"></script>
</body>
</html>
