<?php
include '../includes/cek_login.php';
include '../includes/koneksi.php';

// ============================================================
// Migration Check
// ============================================================
mysqli_query($koneksi, "
CREATE TABLE IF NOT EXISTS `tb_master_profil` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `konten` TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

mysqli_query($koneksi, "
CREATE TABLE IF NOT EXISTS `tb_master_nilai_cinta` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `konten` TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

$msg = $_GET['msg'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Agenda Pembelajaran - SIPANDA</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .master-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 25px; }
        .master-card { background: #fff; border-radius: 16px; padding: 25px; box-shadow: 0 4px 20px rgba(0,0,0,0.06); }
        .card-header { display: flex; align-items: center; gap: 12px; margin-bottom: 20px; border-bottom: 1px solid #f1f5f9; padding-bottom: 15px; }
        .card-header i { font-size: 1.2rem; color: #059669; }
        .card-title { font-size: 1.1rem; font-weight: 800; color: #1e293b; margin: 0; }
        
        .form-add { display: flex; gap: 10px; margin-bottom: 20px; }
        .input-master { flex: 1; padding: 10px 14px; border: 1.5px solid #e2e8f0; border-radius: 10px; font-size: 0.9rem; outline: none; }
        .btn-save { background: #059669; color: #fff; border: none; padding: 10px 18px; border-radius: 10px; font-weight: 700; cursor: pointer; }
        
        .master-list { list-style: none; padding: 0; margin: 0; }
        .master-item { display: flex; justify-content: space-between; align-items: center; padding: 12px 15px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; margin-bottom: 10px; }
        .item-text { font-size: 0.9rem; color: #334155; font-weight: 600; }
        .btn-delete { color: #dc2626; background: #fef2f2; border: none; width: 32px; height: 32px; border-radius: 8px; cursor: pointer; display: flex; align-items: center; justify-content: center; }
        
        .alert-custom { padding: 12px 20px; border-radius: 12px; margin-bottom: 20px; font-weight: 600; font-size: 0.9rem; }
        .alert-success { background: #f0fdf4; color: #166534; border: 1px solid #bbf7d0; }
    </style>
</head>
<body class="sidebar-mini layout-fixed">
<div class="wrapper">
    <?php include '../includes/navbar.php'; ?>
    <?php include '../includes/sidebar.php'; ?>

    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <h1 style="font-size:1.6rem; font-weight:800; color:#1e293b;">Data Agenda Pembelajaran</h1>
                <p style="color:#64748b; margin-top:4px;">Kelola data profil lulusan dan nilai cinta untuk memudahkan pengisian RPP oleh Guru.</p>
            </div>
        </div>

        <div class="content">
            <div class="container-fluid">
                <?php if ($msg == 'success'): ?>
                <div class="alert-custom alert-success"><i class="fas fa-check-circle mr-2"></i> Data berhasil diperbarui!</div>
                <?php endif; ?>

                <div class="master-grid">
                    <!-- Dimensi Profil Lulusan -->
                    <div class="master-card">
                        <div class="card-header">
                            <i class="fas fa-graduation-cap"></i>
                            <h2 class="card-title">Dimensi Profil Lulusan</h2>
                        </div>
                        <form action="proses_master_agenda.php" method="POST" class="form-add">
                            <input type="hidden" name="type" value="profil">
                            <input type="text" name="konten" class="input-master" placeholder="Tambah poin profil lulusan..." required>
                            <button type="submit" name="action" value="add" class="btn-save"><i class="fas fa-plus"></i></button>
                        </form>
                        <ul class="master-list">
                            <?php
                            $res = mysqli_query($koneksi, "SELECT * FROM tb_master_profil ORDER BY id DESC");
                            while($row = mysqli_fetch_assoc($res)): ?>
                            <li class="master-item">
                                <span class="item-text"><?= htmlspecialchars($row['konten']) ?></span>
                                <a href="proses_master_agenda.php?action=delete&type=profil&id=<?= $row['id'] ?>" class="btn-delete" onclick="return confirm('Hapus poin ini?')"><i class="fas fa-trash-alt"></i></a>
                            </li>
                            <?php endwhile; ?>
                            <?php if (mysqli_num_rows($res) == 0): ?>
                            <li style="text-align:center; padding:20px; color:#94a3b8; font-style:italic;">Belum ada data.</li>
                            <?php endif; ?>
                        </ul>
                    </div>

                    <!-- Nilai Cinta -->
                    <div class="master-card">
                        <div class="card-header">
                            <i class="fas fa-heart"></i>
                            <h2 class="card-title">Nilai Cinta Yang Dikembangkan</h2>
                        </div>
                        <form action="proses_master_agenda.php" method="POST" class="form-add">
                            <input type="hidden" name="type" value="nilai">
                            <input type="text" name="konten" class="input-master" placeholder="Tambah poin nilai cinta..." required>
                            <button type="submit" name="action" value="add" class="btn-save"><i class="fas fa-plus"></i></button>
                        </form>
                        <ul class="master-list">
                            <?php
                            $res = mysqli_query($koneksi, "SELECT * FROM tb_master_nilai_cinta ORDER BY id DESC");
                            while($row = mysqli_fetch_assoc($res)): ?>
                            <li class="master-item">
                                <span class="item-text"><?= htmlspecialchars($row['konten']) ?></span>
                                <a href="proses_master_agenda.php?action=delete&type=nilai&id=<?= $row['id'] ?>" class="btn-delete" onclick="return confirm('Hapus poin ini?')"><i class="fas fa-trash-alt"></i></a>
                            </li>
                            <?php endwhile; ?>
                            <?php if (mysqli_num_rows($res) == 0): ?>
                            <li style="text-align:center; padding:20px; color:#94a3b8; font-style:italic;">Belum ada data.</li>
                            <?php endif; ?>
                        </ul>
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
