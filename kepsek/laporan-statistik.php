<?php
include '../includes/cek_login.php';
include '../includes/koneksi.php';

// Restricted access check
if (!in_array($_SESSION['role'], ['admin', 'tu', 'kepsek'])) {
    header("Location: dashboard.php");
    exit;
}

// 1. Fetch Overview Counters
$q_counts = mysqli_query($koneksi, "
    SELECT 
        (SELECT COUNT(*) FROM tb_siswa) as total_siswa,
        (SELECT COUNT(*) FROM tb_guru) as total_guru,
        (SELECT COUNT(*) FROM tb_kelas) as total_kelas
");
$counts = mysqli_fetch_assoc($q_counts);

// 2. Data for Gender Chart (Pie)
$q_gender = mysqli_query($koneksi, "SELECT jenis_kelamin, COUNT(*) as jumlah FROM tb_siswa GROUP BY jenis_kelamin");
$gender_labels = [];
$gender_data = [];
while($rg = mysqli_fetch_assoc($q_gender)) {
    $gender_labels[] = $rg['jenis_kelamin'] ?: 'N/A';
    $gender_data[] = $rg['jumlah'];
}

// 3. Data for Status Chart (Doughnut)
$q_status = mysqli_query($koneksi, "SELECT status, COUNT(*) as jumlah FROM tb_siswa GROUP BY status");
$status_labels = [];
$status_data = [];
while($rs = mysqli_fetch_assoc($q_status)) {
    $status_labels[] = $rs['status'];
    $status_data[] = $rs['jumlah'];
}

// 4. Data for Class Distribution Chart (Bar)
$q_kelas = mysqli_query($koneksi, "SELECT k.nama_kelas, COUNT(s.id) as jumlah FROM tb_kelas k LEFT JOIN tb_siswa s ON k.id_kelas = s.id_kelas GROUP BY k.id_kelas ORDER BY k.nama_kelas ASC");
$kelas_labels = [];
$kelas_data = [];
while($rk = mysqli_fetch_assoc($q_kelas)) {
    $kelas_labels[] = $rk['nama_kelas'];
    $kelas_data[] = $rk['jumlah'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Statistik - SIPANDA</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Main Style -->
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: #fff; border-radius: 16px; padding: 25px; display: flex; align-items: center; gap: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .stat-icon { width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.8rem; }
        .stat-info h3 { margin: 0; font-size: 1.8rem; font-weight: 800; color: #1e293b; }
        .stat-info p { margin: 0; color: #64748b; font-size: 0.9rem; font-weight: 600; text-transform: uppercase; }

        .chart-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 25px; }
        @media (max-width: 576px) { .chart-grid { grid-template-columns: 1fr; } }
        
        .chart-card { background: #fff; border-radius: 20px; padding: 25px; box-shadow: 0 10px 30px rgba(0,0,0,0.07); }
        .chart-card h4 { margin: 0 0 20px 0; font-size: 1.1rem; font-weight: 800; color: #334155; display: flex; align-items: center; gap: 10px; }
        .chart-container { position: relative; height: 300px; width: 100%; }

        /* Icon Colors */
        .color-siswa { background: #ecfdf5; color: #059669; }
        .color-guru { background: #eff6ff; color: #2563eb; }
        .color-kelas { background: #fef2f2; color: #dc2626; }
    </style>
</head>
<body class="sidebar-mini layout-fixed">
    <div class="wrapper">
        <?php include '../includes/navbar.php'; ?>
        <?php include '../includes/sidebar.php'; ?>

        <div class="content-wrapper">
            <div class="content-header">
                <div class="container-fluid">
                    <h1 class="m-0" style="font-weight: 800; color: #1e293b;">Laporan Statistik</h1>
                    <p class="text-muted">Gambaran umum data sekolah SIPANDA (Kepala Sekolah)</p>
                </div>
            </div>

            <div class="content">
                <div class="container-fluid">
                    
                    <!-- Top Counters -->
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-icon color-siswa"><i class="fas fa-user-graduate"></i></div>
                            <div class="stat-info">
                                <h3><?= $counts['total_siswa'] ?></h3>
                                <p>Total Siswa</p>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon color-guru"><i class="fas fa-chalkboard-teacher"></i></div>
                            <div class="stat-info">
                                <h3><?= $counts['total_guru'] ?></h3>
                                <p>Total Guru</p>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon color-kelas"><i class="fas fa-school"></i></div>
                            <div class="stat-info">
                                <h3><?= $counts['total_kelas'] ?></h3>
                                <p>Total Kelas</p>
                            </div>
                        </div>
                    </div>

                    <!-- Charts Grid -->
                    <div class="chart-grid">
                        
                        <!-- Gender Distribution -->
                        <div class="chart-card">
                            <h4><i class="fas fa-venus-mars text-primary"></i> Distribusi Jenis Kelamin</h4>
                            <div class="chart-container">
                                <canvas id="chartGender"></canvas>
                            </div>
                        </div>

                        <!-- Status Distribution -->
                        <div class="chart-card">
                            <h4><i class="fas fa-user-tag text-success"></i> Status Akademik Siswa</h4>
                            <div class="chart-container">
                                <canvas id="chartStatus"></canvas>
                            </div>
                        </div>

                        <!-- Students per Class -->
                        <div class="chart-card" style="grid-column: 1 / -1;">
                            <h4><i class="fas fa-chart-bar text-warning"></i> Jumlah Siswa per Kelas</h4>
                            <div class="chart-container" style="height: 400px;">
                                <canvas id="chartKelas"></canvas>
                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </div>
        <footer class="main-footer"><strong>Copyright &copy; 2026 SIPANDA.</strong></footer>
    </div>

    <script>
        // Chart Configs
        const ctxGender = document.getElementById('chartGender').getContext('2d');
        new Chart(ctxGender, {
            type: 'pie',
            data: {
                labels: <?= json_encode($gender_labels) ?>,
                datasets: [{
                    data: <?= json_encode($gender_data) ?>,
                    backgroundColor: ['#3b82f6', '#ec4899', '#94a3b8'],
                    borderWidth: 0
                }]
            },
            options: {
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });

        const ctxStatus = document.getElementById('chartStatus').getContext('2d');
        new Chart(ctxStatus, {
            type: 'doughnut',
            data: {
                labels: <?= json_encode($status_labels) ?>,
                datasets: [{
                    data: <?= json_encode($status_data) ?>,
                    backgroundColor: ['#10b981', '#f59e0b', '#3b82f6', '#ef4444'],
                    borderWidth: 0
                }]
            },
            options: {
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                },
                cutout: '70%'
            }
        });

        const ctxKelas = document.getElementById('chartKelas').getContext('2d');
        new Chart(ctxKelas, {
            type: 'bar',
            data: {
                labels: <?= json_encode($kelas_labels) ?>,
                datasets: [{
                    label: 'Jumlah Siswa',
                    data: <?= json_encode($kelas_data) ?>,
                    backgroundColor: 'rgba(59, 130, 246, 0.8)',
                    borderRadius: 8,
                    maxBarThickness: 50
                }]
            },
            options: {
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true, grid: { display: false } },
                    x: { grid: { display: false } }
                },
                plugins: {
                    legend: { display: false }
                }
            }
        });
    </script>
    <script src="../js/script.js"></script>
</body>
</html>
