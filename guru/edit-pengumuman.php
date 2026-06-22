<?php
include '../includes/cek_login.php';
include '../includes/koneksi.php';

$id = mysqli_real_escape_string($koneksi, $_GET['id'] ?? '');
if (!$id) { header("Location: pengumuman.php"); exit; }

$res_p = mysqli_query($koneksi, "SELECT * FROM tb_pengumuman WHERE id_pengumuman = '$id'");
$p     = mysqli_fetch_assoc($res_p);
if (!$p) { header("Location: pengumuman.php"); exit; }

$role_login = $_SESSION['role'] ?? '';
$id_login   = $_SESSION['id'] ?? $_SESSION['user_id'] ?? 0;

if ($role_login === 'admin') {
    // Admin bisa memilih semua aktor (admin, kepsek, guru, tu)
    $query_users = "SELECT id, nama_lengkap FROM tb_pengguna WHERE role IN ('admin', 'kepsek', 'guru', 'tu') ORDER BY nama_lengkap ASC";
} else {
    // Aktor lain hanya bisa memilih dirinya sendiri
    $query_users = "SELECT id, nama_lengkap FROM tb_pengguna WHERE id = '$id_login'";
}
$res_users = mysqli_query($koneksi, $query_users);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pengumuman - SIPANDA</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .form-card { background: #fff; border-radius: 16px; padding: 30px; box-shadow: 0 4px 25px rgba(0,0,0,0.08); max-width: 700px; margin: 0 auto; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: 700; margin-bottom: 8px; color: #1e293b; font-size: 0.875rem; }
        .form-input, .form-select, .form-textarea { width: 100%; padding: 12px 15px; border: 1.5px solid #e2e8f0; border-radius: 10px; font-size: 0.95rem; outline: none; transition: all 0.2s; box-sizing: border-box; }
        .form-input:focus, .form-select:focus, .form-textarea:focus { border-color: #059669; }
        .form-textarea { min-height: 150px; resize: vertical; }
        .btn-submit { background: #059669; color: #fff; border: none; padding: 12px 25px; border-radius: 10px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 10px; box-shadow: 0 4px 12px rgba(5,150,105,0.3); }
        .btn-cancel { color: #64748b; text-decoration: none; font-weight: 600; font-size: 0.95rem; }
    </style>
</head>
<body class="sidebar-mini layout-fixed">
<div class="wrapper">
    <?php include '../includes/navbar.php'; ?>
    <?php include '../includes/sidebar.php'; ?>

    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div style="display:flex; align-items:center; gap:10px; margin-bottom:5px;">
                    <a href="pengumuman.php" style="color:#059669; font-weight:600; text-decoration:none;"><i class="fas fa-arrow-left"></i> Kembali</a>
                    <span style="color:#cbd5e1;">·</span>
                    <span style="color:#64748b;">Edit Pengumuman</span>
                </div>
                <h1 style="font-size:1.4rem; font-weight:800; color:#1e293b;">Edit Pengumuman</h1>
            </div>
        </div>

        <div class="content">
            <div class="container-fluid">
                <div class="form-card">
                    <form action="proses_aksi_pengumuman.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="aksi" value="edit">
                        <input type="hidden" name="id_pengumuman" value="<?= $p['id_pengumuman'] ?>">

                        <div class="form-group">
                            <label>Judul Pengumuman <span class="text-danger">*</span></label>
                            <input type="text" name="judul" class="form-input" value="<?= htmlspecialchars($p['judul']) ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Kategori <span class="text-danger">*</span></label>
                            <select name="kategori" class="form-select" required>
                                <option value="Informasi" <?= $p['kategori'] == 'Informasi' ? 'selected' : '' ?>>Informasi</option>
                                <option value="Penting"   <?= $p['kategori'] == 'Penting'   ? 'selected' : '' ?>>Penting</option>
                                <option value="Kegiatan"  <?= $p['kategori'] == 'Kegiatan'  ? 'selected' : '' ?>>Kegiatan</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Penulis / Admin <span class="text-danger">*</span></label>
                            <select name="id_pengguna" class="form-select" required>
                                <?php while ($u = mysqli_fetch_assoc($res_users)): ?>
                                <option value="<?= $u['id'] ?>" <?= $p['id_pengguna'] == $u['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($u['nama_lengkap']) ?>
                                </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Tujuan Pengumuman <span class="text-danger">*</span></label>
                            <select name="target_tipe" id="target_tipe" class="form-select" required onchange="toggleTargetFields()">
                                <option value="semua" <?= $p['target_tipe'] == 'semua' ? 'selected' : '' ?>>Semua (Seluruh Sekolah)</option>
                                <option value="kelas" <?= $p['target_tipe'] == 'kelas' ? 'selected' : '' ?>>Per Kelas</option>
                            </select>
                        </div>

                        <div class="form-group" id="kelas_select_group" style="<?= ($p['target_tipe'] == 'kelas') ? 'display: block;' : 'display: none;' ?>">
                            <label>Pilih Kelas <span class="text-danger">*</span></label>
                            <select name="id_kelas" id="id_kelas" class="form-select">
                                <option value="">-- Pilih Kelas --</option>
                                <?php 
                                // Hanya kelas yang diampu guru ini
                                $id_login = $_SESSION['user_id'] ?? 0;
                                $res_kelas = mysqli_query($koneksi, "SELECT * FROM tb_kelas WHERE id_guru = '$id_login' ORDER BY nama_kelas ASC");
                                while($k = mysqli_fetch_assoc($res_kelas)): 
                                ?>
                                <option value="<?= $k['id_kelas'] ?>" <?= $p['id_kelas'] == $k['id_kelas'] ? 'selected' : '' ?>><?= htmlspecialchars($k['nama_kelas']) ?></option>
                                <?php endwhile; ?>
                            </select>
                            <small style="color: #64748b;">Hanya menampilkan kelas yang Anda ampu.</small>
                        </div>

                        <div class="form-group">
                            <label>Konten / Isi Pengumuman <span class="text-danger">*</span></label>
                            <textarea name="konten" class="form-textarea" required><?= htmlspecialchars($p['konten']) ?></textarea>
                        </div>

                        <div class="form-group">
                            <label>File Lampiran (Opsional)</label>
                            <?php if(!empty($p['file_lampiran'])): ?>
                                <div id="attachment-container" style="margin-bottom: 15px; padding: 12px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; transition: all 0.3s ease;">
                                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 8px;">
                                        <a href="../uploads/pengumuman/<?= htmlspecialchars($p['file_lampiran']) ?>" target="_blank" class="badge badge-info" style="font-size: 0.9rem; padding: 5px 10px; text-decoration:none;"><i class="fas fa-paperclip"></i> <span style="word-break: break-all;"><?= htmlspecialchars($p['file_lampiran']) ?></span></a>
                                        <button type="button" onclick="document.getElementById('hapus_lampiran_input').value='1'; document.getElementById('attachment-container').style.display='none'; document.getElementById('batal-hapus-btn').style.display='block';" style="cursor:pointer; color:#dc2626; background:none; border:none; font-size:0.85rem; font-weight:700; display:flex; align-items:center; gap:5px; margin:0; padding:5px;">
                                            <i class="fas fa-times-circle"></i> Hapus File
                                        </button>
                                    </div>
                                    <small style="color: #64748b; display:block;">Klik "Hapus File" jika ingin mencopot lampiran tanpa menggantinya dengan yang baru.</small>
                                </div>
                                <div id="batal-hapus-btn" style="display:none; margin-bottom:15px; padding: 12px; background: #fee2e2; border: 1px dashed #ef4444; border-radius: 8px;">
                                    <span style="color:#b91c1c; font-size:0.85rem; font-weight:600;"><i class="fas fa-exclamation-triangle"></i> Lampiran lama ditandai untuk dihapus.</span>
                                    <button type="button" onclick="document.getElementById('hapus_lampiran_input').value='0'; document.getElementById('attachment-container').style.display='block'; document.getElementById('batal-hapus-btn').style.display='none';" style="cursor:pointer; color:#059669; background:none; border:none; font-size:0.85rem; font-weight:700; text-decoration:underline; margin-left: 10px;">Batal Hapus</button>
                                </div>
                                <input type="hidden" name="hapus_lampiran" id="hapus_lampiran_input" value="0">
                            <?php endif; ?>
                            <input type="file" name="file_lampiran" class="form-input" accept="image/*, .pdf, .doc, .docx">
                            <small style="color: #64748b;">Format: JPG, PNG, PDF, DOC, DOCX. Maks: 5MB.</small>
                        </div>

                        <div style="display:flex; justify-content:space-between; align-items:center; margin-top:30px; border-top:1px solid #f1f5f9; padding-top:20px;">
                            <a href="pengumuman.php" class="btn-cancel">Batal</a>
                            <button type="submit" class="btn-submit"><i class="fas fa-save"></i> Perbarui Pengumuman</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="../js/script.js"></script>
<script>
    function toggleTargetFields() {
        var target = document.getElementById('target_tipe').value;
        var kelasGroup = document.getElementById('kelas_select_group');
        
        if (target === 'kelas') {
            kelasGroup.style.display = 'block';
            document.getElementById('id_kelas').setAttribute('required', 'required');
        } else {
            kelasGroup.style.display = 'none';
            document.getElementById('id_kelas').removeAttribute('required');
        }
    }
</script>
</body>
</html>
