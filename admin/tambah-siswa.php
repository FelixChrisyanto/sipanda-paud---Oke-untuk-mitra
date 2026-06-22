<?php
include '../includes/cek_login.php';
include '../includes/koneksi.php';

// Ambil data kelas untuk dropdown
$query_kelas = "SELECT * FROM tb_kelas";
$result_kelas = mysqli_query($koneksi, $query_kelas);

// Ambil data tahun ajaran untuk dropdown
$query_ta = "SELECT * FROM tb_tahun_ajaran WHERE status = 'Aktif' ORDER BY tahun_ajaran DESC";
$result_ta = mysqli_query($koneksi, $query_ta);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Siswa - SIPANDA</title>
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
                            <h1 class="m-0"><i class="fas fa-user-plus mr-2"></i> Tambah Siswa Baru</h1>
                        </div>
                    </div>
                </div>
            </div>

            <div class="content">
                <div class="container-fluid">
                    <div class="card shadow-sm">
                        <div class="card-body" style="padding: 2rem;">
                            <form action="proses_tambah_siswa.php" method="POST">
                                <!-- Data Siswa Section -->
                                <div class="section-header">
                                    <i class="fas fa-user"></i>
                                    <h5 class="mb-0">Informasi Dasar Siswa</h5>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Nama Lengkap Siswa <span class="text-danger">*</span></label>
                                            <input type="text" name="nama_siswa" class="form-control" placeholder="Masukkan nama lengkap" required>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Nama Panggilan</label>
                                            <input type="text" name="nama_panggilan" class="form-control" placeholder="Panggilan">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <?php
                                            $year = date('y');
                                            $prefix = $year;
                                            $query_last = "SELECT nis FROM tb_siswa WHERE nis LIKE '$prefix%' ORDER BY nis DESC LIMIT 1";
                                            $res_last = mysqli_query($koneksi, $query_last);
                                            $last_data = mysqli_fetch_assoc($res_last);
                                            
                                            if ($last_data) {
                                                $last_num = (int)substr($last_data['nis'], 2);
                                                $new_num = str_pad($last_num + 1, 4, '0', STR_PAD_LEFT);
                                                $new_nis = $prefix . $new_num;
                                            } else {
                                                $new_nis = $prefix . "0001";
                                            }
                                            ?>
                                            <label class="font-weight-bold">NIS <span class="text-muted small">(Auto)</span></label>
                                            <input type="text" name="nis" class="form-control" value="<?= $new_nis; ?>" maxlength="7" oninput="this.value = this.value.replace(/[^0-9]/g, '');">
                                        </div>
                                    </div>
                                </div>

                                <div class="row mb-4">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Jenis Kelamin <span class="text-danger">*</span></label>
                                            <select name="jenis_kelamin" class="form-control" required>
                                                <option value="">Pilih</option>
                                                <option value="Laki-laki">Laki-laki</option>
                                                <option value="Perempuan">Perempuan</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Tempat Lahir <span class="text-danger">*</span></label>
                                            <input type="text" name="tempat_lahir" class="form-control" placeholder="Kota Kelahiran" required>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Tanggal Lahir <span class="text-danger">*</span></label>
                                            <input type="date" name="tanggal_lahir" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Kelas <span class="text-danger">*</span></label>
                                            <select name="id_kelas" class="form-control" required>
                                                <option value="">Pilih Kelas</option>
                                                <?php while($rk = mysqli_fetch_assoc($result_kelas)): ?>
                                                    <option value="<?= $rk['id_kelas']; ?>"><?= $rk['nama_kelas']; ?></option>
                                                <?php endwhile; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Tahun Ajaran <span class="text-danger">*</span></label>
                                            <select name="id_tahun_ajaran" class="form-control" required>
                                                <option value="">Pilih TA</option>
                                                <?php while($rta = mysqli_fetch_assoc($result_ta)): ?>
                                                    <option value="<?= $rta['id_tahun_ajaran']; ?>"><?= $rta['tahun_ajaran']; ?></option>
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
                                                <input type="text" name="nama_ayah" class="form-control" placeholder="Nama lengkap ayah" required>
                                            </div>
                                            <div class="row">
                                                <div class="col-6">
                                                    <div class="form-group mb-3">
                                                        <label class="small font-weight-bold">Pendidikan <span class="text-danger">*</span></label>
                                                        <select name="strata_ayah" class="form-control" required>
                                                            <option value="">Pilih Pendidikan</option>
                                                            <option value="SD">SD</option>
                                                            <option value="SMP">SMP</option>
                                                            <option value="SMA">SMA</option>
                                                            <option value="D1/D2/D3">Diploma (D1/D2/D3)</option>
                                                            <option value="S1">Sarjana (S1)</option>
                                                            <option value="S2">Magister (S2)</option>
                                                            <option value="S3">Doktor (S3)</option>
                                                            <option value="Tidak Sekolah">Tidak Sekolah</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="form-group mb-3">
                                                        <label class="small font-weight-bold">Pekerjaan <span class="text-danger">*</span></label>
                                                        <input type="text" name="pekerjaan_ayah" class="form-control" placeholder="Pekerjaan" required>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="small font-weight-bold">No. Telp Ayah</label>
                                                <input type="text" name="no_telp_ayah" class="form-control" placeholder="08xxxxxxxx" maxlength="13" oninput="this.value = this.value.replace(/[^0-9]/g, '');" >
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
                                                <input type="text" name="nama_ibu" class="form-control" placeholder="Nama lengkap ibu" required>
                                            </div>
                                            <div class="row">
                                                <div class="col-6">
                                                    <div class="form-group mb-3">
                                                        <label class="small font-weight-bold">Pendidikan <span class="text-danger">*</span></label>
                                                        <select name="strata_ibu" class="form-control" required>
                                                            <option value="">Pilih Pendidikan</option>
                                                            <option value="SD">SD</option>
                                                            <option value="SMP">SMP</option>
                                                            <option value="SMA">SMA</option>
                                                            <option value="D1/D2/D3">Diploma (D1/D2/D3)</option>
                                                            <option value="S1">Sarjana (S1)</option>
                                                            <option value="S2">Magister (S2)</option>
                                                            <option value="S3">Doktor (S3)</option>
                                                            <option value="Tidak Sekolah">Tidak Sekolah</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="form-group mb-3">
                                                        <label class="small font-weight-bold">Pekerjaan <span class="text-danger">*</span></label>
                                                        <input type="text" name="pekerjaan_ibu" class="form-control" placeholder="Pekerjaan" required>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="small font-weight-bold">No. Telp Ibu</label>
                                                <input type="text" name="no_telp_ibu" class="form-control" placeholder="08xxxxxxxx" maxlength="13" oninput="this.value = this.value.replace(/[^0-9]/g, '');" >
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group mb-4">
                                    <label class="font-weight-bold">Alamat Lengkap Rumah</label>
                                    <textarea name="alamat" class="form-control" rows="3" placeholder="Masukkan alamat lengkap" style="height: auto;"></textarea>
                                </div>

                                <div class="form-group mb-4">
                                    <label class="font-weight-bold">Status Siswa</label>
                                    <select name="status" class="form-control" style="max-width: 200px;">
                                        <option value="Aktif">Aktif</option>
                                        <option value="Cuti">Cuti</option>
                                        <option value="Lulus">Lulus</option>
                                        <option value="Keluar">Keluar</option>
                                    </select>
                                </div>

                                <hr class="mt-5">
                                <div class="d-flex justify-content-end" style="gap: 15px;">
                                    <a href="data-siswa.php" class="btn btn-secondary px-4">Batal</a>
                                    <button type="submit" class="btn btn-primary px-5">Simpan Data Siswa</button>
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
