<?php
include '../includes/cek_login.php';
include '../includes/koneksi.php';

// Ambil data siswa untuk dropdown (Hanya yang aktif) + cek apakah sudah tertaut
$query_siswa = mysqli_query($koneksi, "SELECT s.id, s.nama_siswa, s.nis, p.nama_lengkap as nama_ortu 
                                       FROM tb_siswa s 
                                       LEFT JOIN tb_pengguna p ON s.id = p.id_siswa 
                                       WHERE s.status = 'Aktif' 
                                       ORDER BY s.nama_siswa ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pengguna Baru - SIPANDA</title>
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
            <div class="content-header">
                <div class="container-fluid">
                    <h1 class="m-0"><i class="fas fa-user-plus mr-3 text-success"></i> Tambah Pengguna Baru</h1>
                </div>
            </div>

            <div class="content">
                <div class="container-fluid">
                    <form action="proses_tambah_pengguna.php" method="POST">
                        <div class="form-section">
                            <div class="section-header">
                                <div class="section-icon"><i class="fas fa-id-card"></i></div>
                                <h3 class="section-title">Informasi Akun</h3>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="form-group">
                                        <label>Nama Lengkap <span class="text-danger">*</span></label>
                                        <input type="text" name="nama_lengkap" class="form-control" placeholder="Masukkan nama lengkap" required>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="form-group">
                                        <label>Email Resmi <span class="text-danger">*</span></label>
                                        <input type="email" name="email" class="form-control" placeholder="contoh@email.com" required>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="form-group">
                                        <label>Peran / Role Pengguna <span class="text-danger">*</span></label>
                                        <select name="role" id="role_select" class="form-control" required onchange="toggleSiswaSelect()">
                                            <option value="" disabled selected>Pilih Peran...</option>
                                            <option value="admin">Admin Aplikasi</option>
                                            <option value="kepsek">Kepala Sekolah</option>
                                            <option value="guru">Guru Pengajar</option>
                                            <option value="tu">Tata Usaha</option>
                                            <option value="ortu">Orang Tua (Wali Murid)</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="form-group">
                                        <label>Kata Sandi <span class="text-danger">*</span></label>
                                        <input type="password" name="password" class="form-control" placeholder="Min. 6 Karakter" minlength="6" required>
                                    </div>
                                </div>
                            </div>

                            <div id="siswa_select_container" style="display: none; background: #f8fafc; padding: 1.5rem; border-radius: 12px; border: 1px solid #e2e8f0; margin-top: 1rem;">
                                <div class="section-header" style="border-bottom: none; margin-bottom: 1rem; padding-bottom: 0;">
                                    <div class="section-icon bg-blue"><i class="fas fa-link"></i></div>
                                    <h3 class="section-title">Tautkan Data Siswa</h3>
                                </div>
                                <div class="form-group mb-0">
                                    <label>Pilih Nama Siswa (Anak) <span class="text-danger">*</span></label>
                                    <select name="id_siswa" id="id_siswa" class="form-control">
                                        <option value="" selected>-- Pilih Nama Anak --</option>
                                        <?php while($siswa = mysqli_fetch_assoc($query_siswa)): 
                                            $is_linked = !empty($siswa['nama_ortu']);
                                            $label = $is_linked ? " (Sudah ditautkan ke: " . $siswa['nama_ortu'] . ")" : "";
                                        ?>
                                            <option value="<?= $siswa['id']; ?>" <?= $is_linked ? 'disabled' : '' ?>>
                                                <?= htmlspecialchars($siswa['nama_siswa']); ?> (<?= $siswa['nis']; ?>)<?= $label ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                    <p class="helper-text mt-2">Pilih siswa yang merupakan anak dari orang tua ini.</p>
                                </div>
                            </div>

                            <div class="mt-4 pt-4 border-top d-flex justify-content-end" style="gap: 12px;">
                                <a href="manajemen-pengguna.php" class="btn btn-secondary px-4">
                                    <i class="fas fa-times"></i> Batal
                                </a>
                                <button type="submit" class="btn btn-primary px-4 shadow-sm" style="font-weight: 700;">
                                    <i class="fas fa-check-circle"></i> Tambahkan Pengguna
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <footer class="main-footer"><strong>Copyright &copy; 2026 SIPANDA.</strong></footer>
    </div>

    <script>
        function toggleSiswaSelect() {
            const roleSelect = document.getElementById('role_select');
            const container = document.getElementById('siswa_select_container');
            const siswaInput = document.getElementById('id_siswa');
            
            if (roleSelect.value === 'ortu') {
                container.style.display = 'block';
                siswaInput.required = true;
            } else {
                container.style.display = 'none';
                siswaInput.required = false;
                siswaInput.value = '';
            }
        }
    </script>
    <script src="../js/script.js"></script>
</body>
</html>
