<?php
include '../includes/cek_login.php';
include '../includes/koneksi.php';

// Query mengambil data dari tabel Master Guru (tb_guru) - GROUP_CONCAT untuk menangani guru dengan >1 kelas
// Kolom disebutkan eksplisit agar kompatibel dengan ONLY_FULL_GROUP_BY
$query = "SELECT g.id_user, g.nama_guru, g.email_guru, g.nuptk, g.gelar, g.no_telp, g.alamat, 
          GROUP_CONCAT(k.nama_kelas SEPARATOR ', ') as nama_kelas
          FROM tb_guru g
          LEFT JOIN tb_kelas k ON g.id_user = k.id_guru
          GROUP BY g.id_user, g.nama_guru, g.email_guru, g.nuptk, g.gelar, g.no_telp, g.alamat
          ORDER BY g.nama_guru ASC";
$result = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Guru - SIPANDA</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Main Style -->
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .filter-bar { display: flex; flex-wrap: wrap; gap: 15px; align-items: center; }
        @media (max-width: 576px) { .filter-bar { flex-direction: column; align-items: stretch; } .filter-bar .input-group, .filter-bar .btn { width: 100%; } }
        .badge { padding: 0.35em 0.65em; font-size: 0.85em; font-weight: 600; border-radius: 0.25rem; }
        .action-btns .btn { padding: 0.3rem 0.5rem; font-size: 0.85rem; }
    </style>
</head>
<body class="sidebar-mini layout-fixed">
    <div class="wrapper">
        <?php include '../includes/navbar.php'; ?>

        <?php include '../includes/sidebar.php'; ?>

        <div class="content-wrapper">
            <div class="content-header">
                <div class="container-fluid"><h1 class="m-0">Manajemen Data Guru</h1></div>
            </div>

            <div class="content">
                <div class="container-fluid">
                    <div class="card">
                        <div class="card-header border-0">
                            <div class="filter-bar" style="width: 100%;">
                                <form action="" method="GET" class="input-group" style="width: 280px;">
                                    <input type="text" name="search" class="form-control" placeholder="Cari Nama / Email..." value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                                    <div class="input-group-append"><button type="submit" class="btn btn-secondary"><i class="fas fa-search"></i></button></div>
                                </form>
                                <a href="export-guru.php" class="btn btn-export ml-auto" onclick="return confirm('Yakin ingin mengekspor data guru ke Excel?')">
                                    <i class="fas fa-file-excel"></i> Export Excel
                                </a>
                            </div>
                        </div>

                        <div class="card-body table-responsive mt-3">
                            <table class="table table-striped table-valign-middle">
                                <thead>
                                    <tr>
                                        <th style="width: 50px; text-align: center;">No</th>
                                        <th>Nama Guru</th>
                                        <th>NUPTK</th>
                                        <th>Email</th>
                                        <th>No Telepon</th>
                                        <th>Alamat</th>
                                        <th>Kelas Diampu</th>
                                        <th style="text-align: center; width: 120px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $no = 1;
                                    while($row = mysqli_fetch_assoc($result)): 
                                        if(isset($_GET['search']) && $_GET['search'] != '') {
                                            $search = strtolower($_GET['search']);
                                            if(strpos(strtolower($row['nama_guru']), $search) === false && strpos(strtolower($row['email_guru']), $search) === false) continue;
                                        }
                                    ?>
                                    <tr>
                                        <td style="text-align: center; color: var(--text-secondary);"><?= $no++; ?></td>
                                        <td style="font-weight: 500;">
                                            <?= htmlspecialchars($row['nama_guru']); ?>
                                            <?php if($row['gelar']): ?><small class="text-muted">, <?= htmlspecialchars($row['gelar']); ?></small><?php endif; ?>
                                        </td>
                                        <td><span class="text-bold"><?= htmlspecialchars($row['nuptk'] ?: '-'); ?></span></td>
                                        <td><?= htmlspecialchars($row['email_guru']); ?></td>
                                        <td><?= htmlspecialchars($row['no_telp'] ?: '-'); ?></td>
                                        <td><small><?= htmlspecialchars($row['alamat'] ?: '-'); ?></small></td>
                                        <td>
                                            <?php if($row['nama_kelas']): 
                                                $kelas_list = explode(', ', $row['nama_kelas']);
                                                foreach($kelas_list as $kls):
                                            ?>
                                                <span class="badge mb-1" style="background: rgba(14, 165, 233, 0.15); color: #0284c7; display: inline-block;"><?= htmlspecialchars($kls); ?></span>
                                            <?php 
                                                endforeach;
                                            else: ?>
                                                <span class="text-muted" style="font-size: 0.8rem;">Belum ada kelas</span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="text-align: center;" class="action-btns">
                                            <a href="edit-guru.php?id=<?= $row['id_user']; ?>" class="btn btn-warning" title="Edit Profil"><i class="fas fa-edit"></i></a>
                                            <a href="proses_aksi_guru.php?aksi=hapus&id=<?= $row['id_user']; ?>" class="btn btn-danger" title="Hapus Akun" onclick="return confirm('Hapus akun guru ini?')"><i class="fas fa-trash"></i></a>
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
        <footer class="main-footer"><strong>Copyright &copy; 2026 SIPANDA.</strong></footer>
    </div>
    <script src="../js/script.js"></script>
</body>
</html>
