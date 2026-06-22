<?php
// sidebar.php - Shared sidebar across all roles
// This file is meant to be included from files within role folders (e.g., admin/, guru/)
// Usage: include '../includes/sidebar.php';

$current_role = $_SESSION['role'] ?? '';
$base_path = '../'; // Adjust if included from different depths

// Count pending profile updates for admin badge
$badge_count = 0;
if ($current_role == 'admin') {
    $q_badge = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tb_pengajuan_profil WHERE status_pengajuan = 'Pending'");
    $res_badge = mysqli_fetch_assoc($q_badge);
    $badge_count = $res_badge['total'] ?? 0;
}
?>

<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="dashboard.php" class="brand-link" style="padding: 1.25rem 1rem; display: flex; align-items: center; border-bottom: 1px solid rgba(255,255,255,0.1); text-decoration: none; background: rgba(0,0,0,0.2);">
        <img src="<?= $base_path ?>img/logo.png" alt="Logo PAUD" class="brand-image" style="width: 38px !important; height: 38px !important; margin-right: 12px; object-fit: contain; opacity: 1; box-shadow: none; float: none; max-height: none;">
        <div style="display: flex; flex-direction: column; line-height: 1.2;">
            <span class="brand-text" style="font-weight: 800; font-size: 1.1rem; color: #fff; letter-spacing: 0.5px; margin-left: 0;">SIPANDA</span>
            <span style="font-size: 0.65rem; font-weight: 500; color: #94a3b8; white-space: nowrap;">KB-BA-TPA Restu 2 Malang</span>
        </div>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel -->
        <div class="user-panel">
            <div class="image">
                <i class="fas fa-user-shield"></i>
            </div>
            <div class="info">
                <a href="#" class="d-block"><?= htmlspecialchars($_SESSION['nama_lengkap'] ?? 'User') ?></a>
                <small class="text-muted" style="text-transform: capitalize; color: #a0aec0 !important;"><?= htmlspecialchars($current_role ?: 'Guest') ?></small>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                
                <!-- Dashboard (All Roles) -->
                <li class="nav-item">
                    <a href="dashboard.php" class="nav-link">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <!-- Manajemen Pengguna (Admin Only) -->
                <?php if ($current_role == 'admin'): ?>
                <li class="nav-item">
                    <a href="manajemen-pengguna.php" class="nav-link">
                        <i class="nav-icon fas fa-users-cog"></i>
                        <p>Manajemen Pengguna</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="data-tahun-ajaran.php" class="nav-link">
                        <i class="nav-icon fas fa-calendar-check"></i>
                        <p>Data Tahun Ajaran</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="pengajuan-profil.php" class="nav-link">
                        <i class="nav-icon fas fa-user-check"></i>
                        <p>
                            Persetujuan Profil
                            <?php if ($badge_count > 0): ?>
                            <span class="right badge badge-danger" style="background: #e11d48; border-radius: 50px; padding: 3px 8px;"><?= $badge_count ?></span>
                            <?php endif; ?>
                        </p>
                    </a>
                </li>
                <?php endif; ?>

                <!-- Data Siswa (All Roles) -->
                <li class="nav-item">
                    <a href="data-siswa.php" class="nav-link">
                        <i class="nav-icon fas fa-user-graduate"></i>
                        <p>Data Siswa</p>
                    </a>
                </li>

                <!-- Data Guru (Admin, TU, Kepsek) -->
                <?php if (in_array($current_role, ['admin', 'tu', 'kepsek'])): ?>
                <li class="nav-item">
                    <a href="data-guru.php" class="nav-link">
                        <i class="nav-icon fas fa-chalkboard-teacher"></i>
                        <p>Data Guru</p>
                    </a>
                </li>
                <?php endif; ?>

                <!-- Manajemen Kelas (Admin, Guru, TU) -->
                <?php if (in_array($current_role, ['admin', 'guru', 'tu'])): ?>
                <li class="nav-item">
                    <a href="data-kelas.php" class="nav-link">
                        <i class="nav-icon fas fa-school"></i>
                        <p>Data Kelas</p>
                    </a>
                </li>
                <?php endif; ?>

                <!-- Agenda Pembelajaran (All Roles except Kepsek) -->
                <?php if ($current_role != 'kepsek'): ?>
                <li class="nav-item">
                    <a href="agenda.php" class="nav-link">
                        <i class="nav-icon fas fa-calendar-alt"></i>
                        <p>Agenda Pembelajaran</p>
                    </a>
                </li>
                <?php if ($current_role == 'admin'): ?>
                <li class="nav-item">
                    <a href="master-agenda.php" class="nav-link">
                        <i class="nav-icon fas fa-database"></i>
                        <p>Data Agenda Pembelajaran</p>
                    </a>
                </li>
                <?php endif; ?>
                <?php endif; ?>

                <!-- Penilaian (Admin, Guru, Ortu) -->
                <?php if (in_array($current_role, ['admin', 'guru', 'ortu'])): ?>
                <li class="nav-item">
                    <a href="penilaian.php" class="nav-link">
                        <i class="nav-icon fas fa-star"></i>
                        <p>Penilaian Perkembangan</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="perkembangan.php" class="nav-link <?= ($current_page == 'perkembangan.php') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-file-alt"></i>
                        <p>Catatan Anekdot</p>
                    </a>
                </li>
                <?php endif; ?>

                <!-- Pengumuman (Admin, TU, Kepsek, Ortu, Guru) -->
                <?php if (in_array($current_role, ['admin', 'tu', 'kepsek', 'ortu', 'guru'])): ?>
                <li class="nav-item">
                    <a href="pengumuman.php" class="nav-link">
                        <i class="nav-icon fas fa-bullhorn"></i>
                        <p>Pengumuman</p>
                    </a>
                </li>
                <?php endif; ?>

                <!-- Laporan (Admin, TU, Kepsek) -->
                <?php if (in_array($current_role, ['admin', 'tu', 'kepsek'])): ?>
                <li class="nav-item">
                    <a href="laporan.php" class="nav-link">
                        <i class="nav-icon fas fa-file-invoice"></i>
                        <p>Laporan Siswa</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="laporan-statistik.php" class="nav-link">
                        <i class="nav-icon fas fa-chart-pie"></i>
                        <p>Laporan Statistik</p>
                    </a>
                </li>
                <?php endif; ?>

                <li class="nav-item mt-3">
                    <a href="<?= $base_path ?>logout.php" class="nav-link text-danger">
                        <i class="nav-icon fas fa-power-off"></i>
                        <p>Logout</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>
