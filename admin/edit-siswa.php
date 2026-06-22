<?php
include '../includes/cek_login.php';
include '../includes/koneksi.php';

// Cek ID 
if(!isset($_GET['id'])) {
    header("Location: data-siswa.php");
    exit;
}

$id = mysqli_real_escape_string($koneksi, $_GET['id']);
$query = "SELECT * FROM tb_siswa WHERE id = '$id'";
$result = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($result);

if(!$data) {
    echo "Data tidak ditemukan!";
    exit;
}

// Ambil data kelas untuk dropdown
$query_kelas = "SELECT * FROM tb_kelas";
$result_kelas = mysqli_query($koneksi, $query_kelas);

// Ambil data tahun ajaran untuk dropdown
$query_ta = "SELECT * FROM tb_tahun_ajaran ORDER BY tahun_ajaran DESC";
$result_ta = mysqli_query($koneksi, $query_ta);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Siswa - SIPANDA</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Main Style -->
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .section-header {
            border-bottom: 2px solid #f1f5f9;
            padding-bottom: 10px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .section-header i {
            color: var(--secondary-color);
            background: rgba(46, 139, 67, 0.1);
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
        }
        .parent-card {
            background: #fff;
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            padding: 20px;
            height: 100%;
            transition: all var(--transition-standard);
        }
        .parent-card:hover { border-color: var(--secondary-color); box-shadow: var(--shadow-md); }
        .parent-card .card-title {
            font-size: 1.1rem;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .ayah-theme { border-top: 4px solid var(--info); }
        .ibu-theme { border-top: 4px solid #ec4899; }
    </style>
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
                            <h1 class="m-0"><i class="fas fa-edit mr-2"></i> Edit Data Siswa</h1>
                        </div>
                    </div>
                </div>
            </div>

            <div class="content">
                <div class="container-fluid">
                    <div class="card shadow-sm">
                        <div class="card-body" style="padding: 2rem;">
                            <form action="proses_edit_siswa.php" method="POST">
                                <input type="hidden" name="id" value="<?= $data['id']; ?>">
                                
                                <!-- Data Siswa Section -->
                                <div class="section-header">
                                    <i class="fas fa-user"></i>
                                    <h5 class="mb-0">Informasi Dasar Siswa</h5>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Nama Lengkap Siswa <span class="text-danger">*</span></label>
                                            <input type="text" name="nama_siswa" class="form-control" value="<?= htmlspecialchars($data['nama_siswa']); ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Nama Panggilan</label>
                                            <input type="text" name="nama_panggilan" class="form-control" value="<?= htmlspecialchars($data['nama_panggilan'] ?? ''); ?>" placeholder="Panggilan">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Nomor Induk Siswa (NIS)</label>
                                            <input type="text" name="nis" class="form-control" value="<?= htmlspecialchars($data['nis']); ?>" maxlength="7" oninput="this.value = this.value.replace(/[^0-9]/g, '');">
                                        </div>
                                    </div>
                                </div>

                                <div class="row mb-4">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Jenis Kelamin <span class="text-danger">*</span></label>
                                            <select name="jenis_kelamin" class="form-control" required>
                                                <option value="">Pilih</option>
                                                <option value="Laki-laki" <?= $data['jenis_kelamin'] == 'Laki-laki' ? 'selected' : ''; ?>>Laki-laki</option>
                                                <option value="Perempuan" <?= $data['jenis_kelamin'] == 'Perempuan' ? 'selected' : ''; ?>>Perempuan</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Tempat Lahir <span class="text-danger">*</span></label>
                                            <input type="text" name="tempat_lahir" class="form-control" value="<?= htmlspecialchars($data['tempat_lahir'] ?? ''); ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Tanggal Lahir <span class="text-danger">*</span></label>
                                            <input type="date" name="tanggal_lahir" class="form-control" value="<?= $data['tanggal_lahir']; ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Kelas <span class="text-danger">*</span></label>
                                            <select name="id_kelas" class="form-control" required>
                                                <?php 
                                                mysqli_data_seek($result_kelas, 0);
                                                while($rk = mysqli_fetch_assoc($result_kelas)): 
                                                ?>
                                                    <option value="<?= $rk['id_kelas']; ?>" <?= $data['id_kelas'] == $rk['id_kelas'] ? 'selected' : ''; ?>>
                                                        <?= $rk['nama_kelas']; ?>
                                                    </option>
                                                <?php endwhile; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Tahun Ajaran <span class="text-danger">*</span></label>
                                            <select name="id_tahun_ajaran" class="form-control" required>
                                                <?php while($rta = mysqli_fetch_assoc($result_ta)): ?>
                                                    <option value="<?= $rta['id_tahun_ajaran']; ?>" <?= $data['id_tahun_ajaran'] == $rta['id_tahun_ajaran'] ? 'selected' : ''; ?>>
                                                        <?= $rta['tahun_ajaran']; ?>
                                                    </option>
                                                <?php endwhile; ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Parent Data Section -->
                                <div class="section-header mt-5">
                                    <i class="fas fa-users"></i>
                                    <h5 class="mb-0">Data Orang Tua / Wali</h5>
                                </div>

                                <div class="row mb-4">
                                    <div class="col-md-6 mb-3">
                                        <div class="parent-card ayah-theme">
                                            <div class="card-title text-info">
                                                <i class="fas fa-male"></i> Data Lengkap Ayah
                                            </div>
                                            <div class="form-group mb-3">
                                                <label class="small font-weight-bold">Nama Ayah <span class="text-danger">*</span></label>
                                                <input type="text" name="nama_ayah" class="form-control" value="<?= htmlspecialchars($data['nama_ayah'] ?? ''); ?>" placeholder="Nama lengkap ayah">
                                            </div>
                                            <div class="row">
                                                <div class="col-6">
                                                    <div class="form-group mb-3">
                                                        <label class="small font-weight-bold">Pendidikan <span class="text-danger">*</span></label>
                                                        <select name="strata_ayah" class="form-control" required>
                                                            <option value="">Pilih Pendidikan</option>
                                                            <?php 
                                                            $pendidikan = ['SD', 'SMP', 'SMA', 'D1/D2/D3', 'S1', 'S2', 'S3', 'Tidak Sekolah'];
                                                            foreach($pendidikan as $p): 
                                                            ?>
                                                                <option value="<?= $p; ?>" <?= ($data['strata_ayah'] == $p) ? 'selected' : ''; ?>><?= $p; ?></option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="form-group mb-3">
                                                        <label class="small font-weight-bold">Pekerjaan</label>
                                                        <input type="text" name="pekerjaan_ayah" class="form-control" value="<?= htmlspecialchars($data['pekerjaan_ayah'] ?? ''); ?>" placeholder="Pekerjaan">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="small font-weight-bold">No. Telp Ayah</label>
                                                <input type="text" name="no_telp_ayah" class="form-control" value="<?= htmlspecialchars($data['no_telp_ayah'] ?? ''); ?>" placeholder="08xxxxxxxx" maxlength="13" oninput="this.value = this.value.replace(/[^0-9]/g, '');">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <div class="parent-card ibu-theme">
                                            <div class="card-title" style="color: #ec4899;">
                                                <i class="fas fa-female"></i> Data Lengkap Ibu
                                            </div>
                                            <div class="form-group mb-3">
                                                <label class="small font-weight-bold">Nama Ibu <span class="text-danger">*</span></label>
                                                <input type="text" name="nama_ibu" class="form-control" value="<?= htmlspecialchars($data['nama_ibu'] ?? ''); ?>" placeholder="Nama lengkap ibu">
                                            </div>
                                            <div class="row">
                                                <div class="col-6">
                                                    <div class="form-group mb-3">
                                                        <label class="small font-weight-bold">Pendidikan <span class="text-danger">*</span></label>
                                                        <select name="strata_ibu" class="form-control" required>
                                                            <option value="">Pilih Pendidikan</option>
                                                            <?php 
                                                            foreach($pendidikan as $p): 
                                                            ?>
                                                                <option value="<?= $p; ?>" <?= ($data['strata_ibu'] == $p) ? 'selected' : ''; ?>><?= $p; ?></option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="form-group mb-3">
                                                        <label class="small font-weight-bold">Pekerjaan</label>
                                                        <input type="text" name="pekerjaan_ibu" class="form-control" value="<?= htmlspecialchars($data['pekerjaan_ibu'] ?? ''); ?>" placeholder="Pekerjaan">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="small font-weight-bold">No. Telp Ibu</label>
                                                <input type="text" name="no_telp_ibu" class="form-control" value="<?= htmlspecialchars($data['no_telp_ibu'] ?? ''); ?>" placeholder="08xxxxxxxx" maxlength="13" oninput="this.value = this.value.replace(/[^0-9]/g, '');">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group mb-4">
                                    <label class="font-weight-bold">Alamat Lengkap Rumah</label>
                                    <textarea name="alamat" class="form-control" rows="3" placeholder="Masukkan alamat lengkap" style="height: auto;"><?= htmlspecialchars($data['alamat'] ?? ''); ?></textarea>
                                </div>

                                <div class="form-group mb-4">
                                    <label class="font-weight-bold">Status Siswa</label>
                                    <select name="status" class="form-control" style="max-width: 200px;">
                                        <option value="Aktif" <?= $data['status'] == 'Aktif' ? 'selected' : ''; ?>>Aktif</option>
                                        <option value="Cuti" <?= $data['status'] == 'Cuti' ? 'selected' : ''; ?>>Cuti</option>
                                        <option value="Lulus" <?= $data['status'] == 'Lulus' ? 'selected' : ''; ?>>Lulus</option>
                                        <option value="Keluar" <?= $data['status'] == 'Keluar' ? 'selected' : ''; ?>>Keluar</option>
                                    </select>
                                </div>

                                <hr class="mt-5">
                                <div class="d-flex justify-content-end" style="gap: 15px;">
                                    <a href="data-siswa.php" class="btn btn-secondary px-4">Batal</a>
                                    <button type="submit" class="btn btn-primary px-5">Simpan Perubahan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <footer class="main-footer">
            <strong>Copyright &copy; 2026 SIPANDA.</strong> All rights reserved.
        </footer>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            const classSelect = $('select[name="id_kelas"]');
            const statusSelect = $('select[name="status"]');
            const lulusOption = statusSelect.find('option[value="Lulus"]');

            function checkLulusEligibility() {
                const selectedClassName = classSelect.find('option:selected').text().trim().toUpperCase();
                // Kriteria Kelulusan: 
                // 1. Mengandung kata "BESAR" 
                // 2. Mengandung kode " B" (seperti TK B1, TK B2)
                // 3. Diawali dengan "BA" (seperti BA A4, BA B1) -> Request USER
                // 4. Kecuali yang mengandung "KB" (Kelompok Bermain)
                const isBesar = (selectedClassName.includes('BESAR') || selectedClassName.includes(' B') || selectedClassName.startsWith('BA')) && !selectedClassName.includes('KB');

                if (isBesar) {
                    lulusOption.show();
                } else {
                    if (statusSelect.val() === 'Lulus') {
                        statusSelect.val('Aktif');
                    }
                    lulusOption.hide();
                }
            }

            classSelect.on('change', checkLulusEligibility);
            checkLulusEligibility(); // Jalankan saat halaman dimuat
        });
    </script>
    <script src="../js/script.js"></script>
</body>
</html>
