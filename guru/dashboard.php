<?php
include '../includes/cek_login.php';
include '../includes/koneksi.php';

// Guru Profile Info
$nama_guru = $_SESSION['nama_lengkap'];
$user_id = $_SESSION['user_id'];

// Get database profile (including photo)
$res_db = mysqli_query($koneksi, "SELECT p.foto, g.nuptk, k.nama_kelas, k.id_kelas 
                                  FROM tb_pengguna p
                                  LEFT JOIN tb_guru g ON p.id = g.id_user
                                  LEFT JOIN tb_kelas k ON g.id_user = k.id_guru
                                  WHERE p.id = '$user_id'");
$db_info = mysqli_fetch_assoc($res_db);

$foto_profil = !empty($db_info['foto']) ? $db_info['foto'] : 'default.jpg';
$id_kelas = $db_info['id_kelas'] ?? 0;
$nama_kelas = $id_kelas ? htmlspecialchars($db_info['nama_kelas']) : "Belum Ada Kelas";

// Stats
$total_siswa = 0;
if ($id_kelas) {
    $res_s = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tb_siswa WHERE id_kelas = '$id_kelas'");
    $total_siswa = mysqli_fetch_assoc($res_s)['total'];
}

$ind_months = ['01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April','05'=>'Mei','06'=>'Juni',
               '07'=>'Juli','08'=>'Agustus','09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'];
$mn_now = $ind_months[date('m')] ?? date('F');
$res_a = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tb_agenda JOIN tb_rppm ON tb_agenda.id_rppm = tb_rppm.id_rppm WHERE tb_rppm.bulan = '$mn_now' " . ($id_kelas ? "AND tb_agenda.id_kelas = '$id_kelas'" : ""));
$total_agenda = mysqli_fetch_assoc($res_a)['total'];

// Catatan Anekdot Tersimpan (Total Siswa yang memiliki catatan di bulan ini)
$total_perkembangan = 0;
if($id_kelas) {
    $res_p_count = mysqli_query($koneksi, "SELECT COUNT(DISTINCT id_siswa) as total FROM tb_perkembangan p 
                                           JOIN tb_siswa s ON p.id_siswa = s.id 
                                           WHERE s.id_kelas = '$id_kelas' AND p.bulan = '$mn_now'");
    $total_perkembangan = mysqli_fetch_assoc($res_p_count)['total'];
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guru Dashboard - SIPANDA</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Main Style -->
    <link rel="stylesheet" href="../css/style.css">
    <style>
        /* Profile Section Integrated Style */
        .profile-header-card { background: #fff; border-radius: 12px; padding: 20px; border: 1px solid #e2e8f0; margin-bottom: 25px; display: flex; align-items: center; gap: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
        .avatar-box { position: relative; width: 60px; height: 60px; }
        .avatar-img { width: 100%; height: 100%; border-radius: 50%; object-fit: cover; border: 2px solid #ecfdf5; }
        .avatar-edit-icon { position: absolute; bottom: -2px; right: -2px; background: #059669; color: #fff; width: 22px; height: 22px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.65rem; cursor: pointer; border: 2px solid #fff; }
        .profile-txt h2 { margin: 0; font-size: 1.15rem; font-weight: 800; color: #1e293b; }
        .profile-txt p { margin: 2px 0 0; font-size: 0.8rem; color: #64748b; }
        #inputFoto { display: none; }
    </style>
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
                            <h1 class="m-0">Guru Dashboard</h1>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main content -->
            <div class="content">
                <div class="container-fluid">

                    <!-- Profile Section -->
                    <div class="profile-header-card">
                        <div class="avatar-box">
                            <img src="../img/profil/<?= $foto_profil ?>" alt="Avatar" class="avatar-img">
                            <label for="inputFoto" class="avatar-edit-icon"><i class="fas fa-camera"></i></label>
                            <form id="formUpdateFoto" action="proses_update_foto.php" method="POST" enctype="multipart/form-data">
                                <input type="file" name="foto" id="inputFoto" accept="image/*" onchange="document.getElementById('formUpdateFoto').submit()">
                            </form>
                        </div>
                        <div class="profile-txt">
                            <h2><?= htmlspecialchars($nama_guru) ?></h2>
                            <p>Kelas: <b><?= $nama_kelas ?></b> · NUPTK: <?= htmlspecialchars($db_info['nuptk'] ?: '-') ?></p>
                        </div>
                    </div>

                    <!-- Quick Actions (Coordinated with Admin Style) -->
                    <div class="row mb-4">
                        <div class="col-12" style="display: flex; gap: 10px; flex-wrap: wrap;">
                            <a href="tambah-agenda.php" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Agenda</a>
                            <a href="penilaian.php" class="btn btn-secondary"><i class="fas fa-edit"></i> Input Penilaian</a>
                            <a href="perkembangan.php" class="btn btn-info"><i class="fas fa-comment-dots"></i> Tulis Catatan Anak</a>
                        </div>
                    </div>

                    <!-- Cards / Small Boxes (Mirrors Admin) -->
                    <div class="row">
                        <div class="col-lg-3 col-sm-6">
                            <div class="small-box bg-info">
                                <div class="inner">
                                    <h3><?= $total_siswa; ?></h3>
                                    <p>Total Siswa (Kelas <?= $nama_kelas ?>)</p>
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
                                    <h3><?= $total_agenda; ?></h3>
                                    <p>Agenda Bulan Ini</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-calendar-check"></i>
                                </div>
                                <a href="agenda.php" class="small-box-footer">Kelola Agenda <i class="fas fa-arrow-circle-right"></i></a>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="small-box bg-warning">
                                <div class="inner">
                                    <h3><?= $total_perkembangan; ?></h3>
                                    <p>Catatan Selesai</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-star text-white"></i>
                                </div>
                                <a href="perkembangan.php" class="small-box-footer">Input Baru <i class="fas fa-arrow-circle-right"></i></a>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="small-box bg-danger">
                                <div class="inner">
                                    <?php
                                    $res_p_count = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tb_pengumuman");
                                    $total_p = mysqli_fetch_assoc($res_p_count)['total'];
                                    ?>
                                    <h3><?= $total_p ?></h3>
                                    <p>Pengumuman</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-bullhorn"></i>
                                </div>
                                <a href="pengumuman.php" class="small-box-footer">Lihat Semua <i class="fas fa-arrow-circle-right"></i></a>
                            </div>
                        </div>
                    </div>

                    <!-- Bottom Content (Split like Admin) -->
                    <div class="row mt-2">
                        <!-- Agenda Terdekat (6/12) -->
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
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $q_ag = "SELECT a.*, r.tema FROM tb_agenda a 
                                                     JOIN tb_rppm r ON a.id_rppm = r.id_rppm 
                                                     WHERE 1=1 " . ($id_kelas ? "AND a.id_kelas = '$id_kelas'" : "") . "
                                                     ORDER BY a.tanggal DESC LIMIT 3";
                                            $res_ag = mysqli_query($koneksi, $q_ag);
                                            if(mysqli_num_rows($res_ag) > 0):
                                                while($ad = mysqli_fetch_assoc($res_ag)):
                                                    $tgl_disp = date('d M Y', strtotime($ad['tanggal']));
                                            ?>
                                            <tr>
                                                <td><?= $tgl_disp ?></td>
                                                <td>
                                                    <b><?= htmlspecialchars($ad['nama_kegiatan']) ?></b><br>
                                                    <small class="text-muted">Tema: <?= htmlspecialchars($ad['tema']) ?></small>
                                                </td>
                                            </tr>
                                            <?php endwhile; ?>
                                            <?php else: ?>
                                            <tr>
                                                <td colspan="2" class="text-center text-muted small py-4">Belum ada agenda terdekat.</td>
                                            </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Pengumuman Terbaru (6/12) -->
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
                                                                        WHERE p.status = 'Aktif' 
                                                                        AND (p.target_tipe = 'semua' OR p.id_kelas = '$id_kelas')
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
                                        <small class="text-muted"><i class="fas fa-clock"></i> <?= date('d M Y', strtotime($pd['tgl_post'])) ?></small>
                                    </div>
                                    <?php endwhile; ?>
                                    <?php else: ?>
                                    <div class="text-center py-4">
                                        <i class="fas fa-bullhorn mb-2" style="font-size: 2rem; color: #e2e8f0;"></i>
                                        <p class="text-muted small">Belum ada pengumuman terbaru.</p>
                                    </div>
                                    <?php endif; ?>
                                    <a href="pengumuman.php" class="btn btn-sm btn-outline-primary btn-block p-2 mt-2" style="font-weight:700;">Lihat Semua &rarr;</a>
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
