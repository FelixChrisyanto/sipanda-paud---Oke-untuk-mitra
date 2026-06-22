<?php
include '../includes/cek_login.php';
include '../includes/koneksi.php';

// Menangkap filter dari URL (jika ada)
$filter_kelas = isset($_GET['kelas']) ? $_GET['kelas'] : '';
$filter_ta    = isset($_GET['tahun_ajaran']) ? $_GET['tahun_ajaran'] : '';
$search = isset($_GET['search']) ? mysqli_real_escape_string($koneksi, $_GET['search']) : '';

// Query Dasar
$query = "SELECT s.*, k.nama_kelas, ta.tahun_ajaran as ta_name
          FROM tb_siswa s 
          LEFT JOIN tb_kelas k ON s.id_kelas = k.id_kelas 
          LEFT JOIN tb_tahun_ajaran ta ON s.id_tahun_ajaran = ta.id_tahun_ajaran
          WHERE 1=1";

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
$total_query_all = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tb_siswa");
$total_siswa_all = mysqli_fetch_assoc($total_query_all)['total'];

// Ambil data kelas untuk dropdown filter
$query_kelas = "SELECT * FROM tb_kelas";
$result_kelas = mysqli_query($koneksi, $query_kelas);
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
        
        .btn-import-style {
            height: 38px; 
            background: rgba(14, 165, 233, 0.1); 
            color: #0284c7; 
            border: 1px solid #0ea5e9;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .btn-import-style:hover {
            background: #0ea5e9;
            color: white;
            box-shadow: 0 4px 10px rgba(14, 165, 233, 0.3);
            transform: translateY(-1px);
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
                        <div class="card-header bg-white border-0 py-2">
                            <form action="" method="GET">
                                <div class="row g-2 align-items-center">
                                    <div class="col-md-2">
                                        <select name="kelas" class="form-control" style="height: 2.5rem; border-radius: 10px; font-size: 0.85rem;" onchange="this.form.submit()">
                                            <option value="">-- Pilih Kelas --</option>
                                            <?php 
                                            mysqli_data_seek($result_kelas, 0);
                                            while($rk = mysqli_fetch_assoc($result_kelas)): ?>
                                                <option value="<?= $rk['id_kelas']; ?>" <?= $filter_kelas == $rk['id_kelas'] ? 'selected' : ''; ?>>
                                                    <?= $rk['nama_kelas']; ?>
                                                </option>
                                            <?php endwhile; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <select name="tahun_ajaran" class="form-control" style="height: 2.5rem; border-radius: 10px; font-size: 0.85rem;" onchange="this.form.submit()">
                                            <option value="">-- Pilih TA --</option>
                                            <?php
                                            $ta_query = "SELECT * FROM tb_tahun_ajaran ORDER BY tahun_ajaran DESC";
                                            $ta_res = mysqli_query($koneksi, $ta_query);
                                            while($rta = mysqli_fetch_assoc($ta_res)):
                                            ?>
                                                <option value="<?= $rta['id_tahun_ajaran']; ?>" <?= $filter_ta == $rta['id_tahun_ajaran'] ? 'selected' : ''; ?>><?= $rta['tahun_ajaran']; ?></option>
                                            <?php endwhile; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="input-group">
                                            <input type="text" name="search" class="form-control" placeholder="Cari Nama / NIS..." style="height: 2.5rem; border-radius: 10px 0 0 10px; font-size: 0.85rem;" value="<?= htmlspecialchars($search); ?>">
                                            <div class="input-group-append">
                                                <button type="submit" class="btn btn-secondary px-3" style="border-radius: 0 10px 10px 0; height: 2.5rem;">
                                                    <i class="fas fa-search"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="d-flex justify-content-end align-items-center" style="gap: 6px;">
                                            <button type="button" class="btn btn-info shadow-sm d-flex align-items-center justify-content-center" style="height: 2.5rem; border-radius: 10px; font-size: 0.75rem; font-weight: 600; min-width: 90px; background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd;" onclick="openImportModal()">
                                                <i class="fas fa-file-import mr-1"></i> IMPORT
                                            </button>
                                            <a href="export-siswa.php" class="btn btn-success shadow-sm d-flex align-items-center justify-content-center" style="height: 2.5rem; border-radius: 10px; font-size: 0.75rem; font-weight: 600; min-width: 90px; background: #f0fdf4; color: #166534; border: 1px solid #bbf7d0;" onclick="return confirm('Ekspor data ke Excel?')">
                                                <i class="fas fa-file-excel mr-1"></i> EXPORT
                                            </a>
                                            <a href="tambah-siswa.php" class="btn btn-primary shadow-sm d-flex align-items-center justify-content-center" style="height: 2.5rem; border-radius: 10px; font-size: 0.75rem; font-weight: 700; flex-grow: 1; min-width: 120px; white-space: nowrap;">
                                                <i class="fas fa-plus mr-1"></i> TAMBAH
                                            </a>
                                            <a href="data-siswa.php" class="btn btn-outline-secondary d-flex align-items-center justify-content-center" style="width: 2.5rem; height: 2.5rem; border-radius: 10px; flex-shrink: 0;" title="Reset Filter">
                                                <i class="fas fa-sync-alt"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <!-- Alert Area -->
                        <?php if(isset($_GET['msg'])): ?>
                        <div style="padding: 0 1.5rem;">
                            <?php 
                            $msg_type = $_GET['type'] ?? 'info'; 
                            $callout_class = "callout-info";
                            if($msg_type == 'success') $callout_class = "callout-success";
                            if($msg_type == 'danger') $callout_class = "callout-danger";
                            if($msg_type == 'warning') $callout_class = "callout-warning";
                            ?>
                            <div class="callout <?= $callout_class; ?> mt-3" style="margin-bottom: 0;">
                                <p style="margin: 0; font-weight: 500;"><?= htmlspecialchars($_GET['msg']); ?></p>
                            </div>
                        </div>
                        <?php endif; ?>

                        <div class="card-body table-responsive mt-3">
                            <table class="table table-striped table-valign-middle">
                                <thead>
                                    <tr>
                                        <th style="width: 50px; text-align: center;">No</th>
                                        <th>Nama Siswa</th>
                                        <th>NIS</th>
                                        <th style="text-align: center;">JK</th>
                                        <th>Tempat, Tgl Lahir</th>
                                        <th>Kelas</th>
                                        <th>Ayah</th>
                                        <th style="text-align: center;">Status</th>
                                        <th style="text-align: center; width: 120px;">Aksi</th>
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
                                            <div class="d-flex flex-column" style="gap: 2px;">
                                                <span class="badge" style="<?= $kelas_style; ?> font-size: 0.75rem; padding: 4px 8px;"><?= htmlspecialchars($row['nama_kelas'] ?? 'Belum Set'); ?></span>
                                                <div class="d-flex align-items-center mt-1" style="font-size: 0.7rem; color: #64748b; background: #f8fafc; padding: 2px 6px; border-radius: 4px; width: fit-content; border: 1px solid #f1f5f9;">
                                                    <i class="far fa-calendar-check mr-1" style="color: #94a3b8;"></i>
                                                    <span class="font-weight-600"><?= htmlspecialchars($row['ta_name'] ?? '-'); ?></span>
                                                </div>
                                            </div>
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
                                             <a href="edit-siswa.php?id=<?= $row['id']; ?>" class="btn btn-warning" style="background: rgba(245, 158, 11, 0.15); color: #b45309; box-shadow: none;" title="Edit"><i class="fas fa-edit"></i></a>
                                             <a href="proses_aksi_siswa.php?aksi=hapus&id=<?= $row['id']; ?>" class="btn btn-danger" style="background: rgba(239, 68, 68, 0.15); color: #dc2626; box-shadow: none;" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus data siswa ini?')"><i class="fas fa-trash"></i></a>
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
        
        <!-- Main Footer -->
        <footer class="main-footer">
            <div class="float-right d-none d-sm-inline-block">
                <b>Version</b> 1.0.0
            </div>
            <strong>Copyright &copy; 2026 <a href="#">SIPANDA-KB-BA-TPA Restu 2 Malang</a>.</strong> All rights reserved.
        </footer>
    </div>

    <!-- Import Modal -->
    <div id="importModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title"><i class="fas fa-file-import mr-2"></i> Import Data Siswa</h3>
                <span class="close-modal" onclick="closeImportModal()">&times;</span>
            </div>
            <form action="proses_import_siswa.php" method="POST" enctype="multipart/form-data">
                <div class="alert callout-info" style="font-size: 0.9rem; padding: 1rem;">
                    <h5 style="font-size: 1rem; margin-bottom: 5px;"><i class="fas fa-magic mr-1"></i> Smart Mapping Aktif!</h5>
                    <p style="margin-bottom: 10px;">Anda bisa menggunakan file Excel Anda sendiri. Sistem akan otomatis mendeteksi kolom berdasarkan judulnya.</p>
                    <ul style="padding-left: 20px; margin-bottom: 0;">
                        <li>Gunakan file format <b>.csv</b></li>
                        <li>Pastikan baris pertama berisi judul kolom (NIS, Nama, dll).</li>
                        <li>Format Tanggal Lahir: <b>YYYY-MM-DD</b></li>
                        <li>Nama Kelas di file harus sesuai dengan yang ada di sistem.</li>
                    </ul>
                </div>
                
                <div class="form-group mt-4">
                    <label style="display: block; font-weight: 600; margin-bottom: 8px;">1. Download Template</label>
                    <a href="download_template_siswa.php" class="btn btn-outline-secondary btn-sm" style="font-size: 0.85rem; border: 1px dashed var(--border-color);">
                        <i class="fas fa-download"></i> Download Template CSV
                    </a>
                </div>

                <div class="form-group mt-4">
                    <label style="display: block; font-weight: 600; margin-bottom: 8px;">2. Pilih File CSV</label>
                    <input type="file" name="file_csv" class="form-control" accept=".csv" required style="padding-top: 10px;">
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeImportModal()">Batal</button>
                    <button type="submit" name="import" class="btn btn-primary">
                        <i class="fas fa-cloud-upload-alt"></i> Unggah & Proses
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Script for Sidebar Toggle & Modals -->
    <script>
        function openImportModal() {
            console.log("Opening import modal...");
            const modal = document.getElementById('importModal');
            if (modal) {
                modal.classList.add('show');
                document.body.style.overflow = 'hidden';
            } else {
                console.error("Modal element not found!");
            }
        }

        function closeImportModal() {
            const modal = document.getElementById('importModal');
            if (modal) {
                modal.classList.remove('show');
                document.body.style.overflow = 'auto';
            }
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('importModal');
            if (event.target == modal) {
                closeImportModal();
            }
        }
    </script>
    <script src="../js/script.js"></script>
</body>
</html>
