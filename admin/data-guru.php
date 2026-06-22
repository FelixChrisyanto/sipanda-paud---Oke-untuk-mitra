<?php
include '../includes/cek_login.php';
include '../includes/koneksi.php';

// Query mengambil data dari tabel Master Guru (tb_guru)
$query = "SELECT g.id_user, g.nama_guru, g.email_guru, g.nuptk, g.gelar, g.no_telp, g.alamat, g.status,
          GROUP_CONCAT(k.nama_kelas SEPARATOR ', ') as nama_kelas
          FROM tb_guru g
          LEFT JOIN tb_kelas k ON g.id_user = k.id_guru
          GROUP BY g.id_user, g.nama_guru, g.email_guru, g.nuptk, g.gelar, g.no_telp, g.alamat, g.status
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
</head>

<body class="sidebar-mini layout-fixed">
    <div class="wrapper">
        <?php include '../includes/navbar.php'; ?>
        <?php include '../includes/sidebar.php'; ?>

        <div class="content-wrapper">
            <div class="page-header">
                <div class="page-title">
                    <h1><i class="fas fa-chalkboard-teacher mr-3"></i> Manajemen Data Guru</h1>
                    <p>Kelola data pendidik, status kepegawaian, dan informasi kontak.</p>
                </div>
                <div class="page-actions">
                    <a href="tambah-guru.php" class="btn btn-primary shadow-sm">
                        <i class="fas fa-plus"></i> Tambah Guru
                    </a>
                    <a href="export-guru.php" class="btn btn-export">
                        <i class="fas fa-file-excel"></i> Export Excel
                    </a>
                </div>
            </div>

            <div class="content">
                <div class="container-fluid p-0">
                    <div class="card table-card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h3 class="card-title"><i class="fas fa-list mr-2"></i> Daftar Seluruh Guru</h3>
                            <div class="search-container">
                                <i class="fas fa-search"></i>
                                <input type="text" id="searchGuru" class="form-control"
                                    placeholder="Cari nama, NUPTK, atau email...">
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table guru-table mb-0">
                                    <thead>
                                        <tr>
                                            <th width="50" class="text-center">No</th>
                                            <th>Informasi Guru</th>
                                            <th>Kontak & Alamat</th>
                                            <th>Kelas Diampu</th>
                                            <th class="text-center">Status</th>
                                            <th width="120" class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="guruTableBody">
                                        <?php
                                        $no = 1;
                                        while ($row = mysqli_fetch_assoc($result)):
                                            $status_class = 'status-aktif';
                                            if ($row['status'] == 'Non-Aktif')
                                                $status_class = 'status-nonaktif';
                                            if ($row['status'] == 'Cuti')
                                                $status_class = 'status-cuti';
                                        ?>
                                        <tr>
                                            <td class="text-center text-muted font-weight-bold" style="font-size: 0.8rem;"><?= $no++; ?></td>
                                            <td>
                                                <div class="guru-info">
                                                    <span class="guru-name">
                                                        <?= htmlspecialchars($row['nama_guru']); ?><?php if ($row['gelar']): ?><span class="guru-gelar">, <?= htmlspecialchars($row['gelar']); ?></span><?php endif; ?>
                                                    </span>
                                                    <span class="guru-sub"><i class="fas fa-id-card-alt mr-1"></i> NUPTK: <?= $row['nuptk'] ?: '-'; ?></span>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="guru-info">
                                                    <span class="guru-sub mb-1"><i class="fas fa-envelope mr-2 text-primary opacity-75"></i> <?= htmlspecialchars($row['email_guru']); ?></span>
                                                    <span class="guru-sub"><i class="fas fa-phone-alt mr-2 text-success opacity-75"></i> <?= htmlspecialchars($row['no_telp']); ?></span>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex flex-wrap" style="gap: 4px; max-width: 150px;">
                                                    <?php if ($row['nama_kelas']): 
                                                        $kelas_list = explode(', ', $row['nama_kelas']);
                                                        foreach ($kelas_list as $kls):
                                                    ?>
                                                        <span class="class-badge"><?= htmlspecialchars($kls); ?></span>
                                                    <?php 
                                                        endforeach;
                                                    else: ?>
                                                        <span class="text-muted italic small">Belum ada kelas</span>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge-status <?= $status_class; ?>">
                                                    <?= $row['status'] ?: 'Aktif'; ?>
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <div class="action-btns">
                                                    <a href="edit-guru.php?id=<?= $row['id_user']; ?>" class="btn-edit-guru" title="Edit Profil">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <a href="proses_aksi_guru.php?aksi=hapus&id=<?= $row['id_user']; ?>" class="btn-delete-guru" onclick="return confirm('Yakin ingin menghapus guru ini?')" title="Hapus Data">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </a>
                                                </div>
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
        </div>
        <footer class="main-footer"><strong>Copyright &copy; 2026 SIPANDA.</strong></footer>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function () {
            $("#searchGuru").on("keyup", function () {
                var value = $(this).val().toLowerCase();
                $("#guruTableBody tr").filter(function () {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
                });
            });
        });
    </script>
    <script src="../js/script.js"></script>
</body>

</html>