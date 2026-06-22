<?php
include '../includes/cek_login.php';
include '../includes/koneksi.php';

// Hitung Total Siswa
$query_siswa = "SELECT COUNT(*) as total FROM tb_siswa";
$res_siswa = mysqli_query($koneksi, $query_siswa);
$total_siswa = mysqli_fetch_assoc($res_siswa)['total'];

// Hitung Total Pengguna
$query_user = "SELECT COUNT(*) as total FROM tb_pengguna";
$res_user = mysqli_query($koneksi, $query_user);
$total_user = mysqli_fetch_assoc($res_user)['total'];

// Total Kelas
$query_kelas = "SELECT COUNT(*) as total FROM tb_kelas";
$res_kelas = mysqli_query($koneksi, $query_kelas);
$total_kelas = mysqli_fetch_assoc($res_kelas)['total'];

// Define Indonesian Months
$ind_months = ['01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April','05'=>'Mei','06'=>'Juni',
               '07'=>'Juli','08'=>'Agustus','09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'];

// Total Guru (Role Guru/Kepsek)
$query_guru = "SELECT COUNT(*) as total FROM tb_pengguna WHERE role IN ('guru', 'kepsek')";
$res_guru = mysqli_query($koneksi, $query_guru);
$total_guru = mysqli_fetch_assoc($res_guru)['total'];

// Agenda Bulan Ini
$mn_now = $ind_months[date('m')] ?? date('F');
$query_agenda = "SELECT COUNT(*) as total FROM tb_agenda a JOIN tb_rppm r ON a.id_rppm = r.id_rppm WHERE r.bulan = '$mn_now'";
$res_agenda = mysqli_query($koneksi, $query_agenda);
$total_agenda = mysqli_fetch_assoc($res_agenda)['total'];

// Hitung Pengajuan Profil Pending
$query_p_pending = "SELECT COUNT(*) as total FROM tb_pengajuan_profil WHERE status_pengajuan = 'Pending'";
$res_p_pending = mysqli_query($koneksi, $query_p_pending);
$total_pengajuan = mysqli_fetch_assoc($res_p_pending)['total'];
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - SIPANDA</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Main Style -->
    <link rel="stylesheet" href="../css/style.css">
</head>

<body class="sidebar-mini layout-fixed">
    <div class="wrapper">

        <!-- Navbar -->
        <?php include '../includes/navbar.php'; ?>

        <!-- Main Sidebar Container -->
        <?php include '../includes/sidebar.php'; ?>

        <!-- Content Wrapper -->
        <div class="content-wrapper">
            <!-- Content Header -->
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1 class="m-0">Admin Dashboard</h1>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main content -->
            <div class="content">
                <div class="container-fluid">

                    <!-- Pending Profile Notification -->
                    <?php if ($total_pengajuan > 0): ?>
                    <div class="row mb-3">
                        <div class="col-12">
                            <div class="alert alert-warning" style="background: #fffbeb; border: 1.5px solid #fef3c7; color: #92400e; border-radius: 12px; display: flex; align-items: center; justify-content: space-between;">
                                <div>
                                    <i class="fas fa-exclamation-circle mr-2"></i>
                                    <strong>Ada <?= $total_pengajuan ?> pengajuan</strong> perubahan profil siswa yang menunggu persetujuan Anda.
                                </div>
                                <a href="pengajuan-profil.php" class="btn btn-sm btn-warning" style="font-weight: 700; background: #f59e0b; border: none; color: #fff;">Tinjau Sekarang &rarr;</a>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Quick Actions -->
                    <div class="row mb-4">
                        <div class="col-12" style="display: flex; gap: 10px; flex-wrap: wrap;">
                            <a href="tambah-siswa.php" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Siswa</a>
                            <a href="penilaian.php" class="btn btn-secondary"><i class="fas fa-edit"></i> Input Penilaian</a>
                            <a href="pengumuman.php" class="btn btn-info"><i class="fas fa-bullhorn"></i> Tambah Pengumuman</a>
                        </div>
                    </div>

                    <!-- Cards / Small Boxes -->
                    <div class="row">
                        <div class="col-lg-3 col-sm-6">
                            <div class="small-box bg-info">
                                <div class="inner">
                                    <h3><?= $total_siswa; ?></h3>
                                    <p>Total Siswa</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-users"></i>
                                </div>
                                <a href="data-siswa.php" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="small-box bg-success">
                                <div class="inner">
                                    <h3><?= $total_guru; ?></h3>
                                    <p>Total Guru</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-chalkboard-teacher"></i>
                                </div>
                                <a href="data-guru.php" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="small-box bg-warning">
                                <div class="inner">
                                    <h3><?= $total_kelas; ?></h3>
                                    <p>Total Kelas</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-school"></i>
                                </div>
                                <a href="data-kelas.php" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="small-box bg-danger">
                                <div class="inner">
                                    <h3><?= $total_agenda; ?></h3>
                                    <p>Agenda Bulan Ini</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-calendar-day"></i>
                                </div>
                                <a href="agenda.php" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
                            </div>
                        </div>
                    </div>

                    <!-- Bottom Content -->
                    <div class="row mt-2">
                        <!-- Agenda Terdekat -->
                        <div class="col-lg-6">
                            <div class="card">
                                <div class="card-header border-0">
                                    <h3 class="card-title" style="margin:0; font-weight: 600;">Agenda Pembelajaran Terdekat</h3>
                                </div>
                                <div class="card-body" style="padding: 0;">
                                    <table class="table table-striped table-valign-middle">
                                        <thead>
                                            <tr>
                                                <th>Tanggal</th>
                                                <th>Tema / Kegiatan</th>
                                                <th>Kelas</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $res_ag_dash = mysqli_query($koneksi, "SELECT a.tanggal, a.nama_kegiatan, k.nama_kelas 
                                                                                FROM tb_agenda a 
                                                                                LEFT JOIN tb_kelas k ON a.id_kelas = k.id_kelas 
                                                                                ORDER BY a.tanggal DESC LIMIT 3");
                                            if($res_ag_dash && mysqli_num_rows($res_ag_dash) > 0):
                                                while($ad = mysqli_fetch_assoc($res_ag_dash)):
                                                    $tgl_disp = date('d M Y', strtotime($ad['tanggal']));
                                            ?>
                                            <tr>
                                                <td><?= $tgl_disp ?></td>
                                                <td><?= htmlspecialchars($ad['nama_kegiatan']) ?></td>
                                                <td><?= htmlspecialchars($ad['nama_kelas'] ?: '-') ?></td>
                                            </tr>
                                            <?php endwhile; ?>
                                            <?php else: ?>
                                            <tr>
                                                <td colspan="3" class="text-center text-muted small py-4">Belum ada agenda terdekat.</td>
                                            </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Pengumuman Terbaru -->
                        <div class="col-lg-6">
                            <div class="card">
                                <div class="card-header border-0">
                                    <h3 class="card-title" style="margin:0; font-weight: 600;">Pengumuman Terbaru</h3>
                                </div>
                                <div class="card-body">
                                    <?php
                                    $res_p_dash = mysqli_query($koneksi, "SELECT p.*, u.nama_lengkap 
                                                                        FROM tb_pengumuman p 
                                                                        LEFT JOIN tb_pengguna u ON p.id_pengguna = u.id 
                                                                        ORDER BY p.tgl_post DESC LIMIT 2");
                                    if($res_p_dash && mysqli_num_rows($res_p_dash) > 0):
                                        while($pd = mysqli_fetch_assoc($res_p_dash)):
                                            $callout_type = 'callout-info';
                                            if($pd['kategori'] == 'Penting') $callout_type = 'callout-danger';
                                            if($pd['kategori'] == 'Kegiatan') $callout_type = 'callout-warning';
                                    ?>
                                    <div class="callout <?= $callout_type ?>">
                                        <h5><?= htmlspecialchars($pd['judul']) ?></h5>
                                        <p><?= nl2br(htmlspecialchars(substr($pd['konten'], 0, 150))) ?><?= strlen($pd['konten']) > 150 ? '...' : '' ?></p>
                                        <small class="text-muted"><i class="fas fa-clock"></i> Diposting: <?= date('d M Y', strtotime($pd['tgl_post'])) ?> oleh <?= htmlspecialchars($pd['nama_lengkap'] ?: 'Admin') ?></small>
                                    </div>
                                    <?php endwhile; ?>
                                    <?php else: ?>
                                    <div class="text-center py-4">
                                        <i class="fas fa-bullhorn mb-2" style="font-size: 2rem; color: #e2e8f0;"></i>
                                        <p class="text-muted small">Belum ada pengumuman terbaru.</p>
                                    </div>
                                    <?php endif; ?>
                                    <a href="pengumuman.php" class="btn btn-sm btn-outline-primary btn-block p-2 mt-2" style="font-weight:700;">Lihat Semua Pengumuman &rarr;</a>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <footer class="main-footer">
            <strong>Copyright &copy; 2026 SIPANDA-KB-BA-TPA Restu 2 Malang.</strong> All rights reserved.
        </footer>
    </div>

    <!-- Script for Sidebar Toggle -->
    <script src="../js/script.js"></script>
</body>

</html>
