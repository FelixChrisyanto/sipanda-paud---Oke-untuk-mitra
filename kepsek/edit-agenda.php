include '../includes/cek_login.php';
include '../includes/koneksi.php';

$id = (int)$_GET['id'];
$query = "SELECT a.*, r.bulan, r.minggu, r.tema 
          FROM tb_agenda a 
          JOIN tb_rppm r ON a.id_rppm = r.id_rppm 
          WHERE a.id_agenda = $id";
$res = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($res);

if (!$data) {
    die("Data tidak ditemukan.");
}

$res_kelas = mysqli_query($koneksi, "SELECT * FROM tb_kelas ORDER BY nama_kelas ASC");
$res_guru = mysqli_query($koneksi, "SELECT * FROM tb_guru ORDER BY nama_guru ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Agenda Pembelajaran - SIPANDA</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="sidebar-mini layout-fixed">
    <div class="wrapper">
        <?php include '../includes/navbar.php'; ?>

        <?php include '../includes/sidebar.php'; ?>

        <div class="content-wrapper">
            <div class="content-header">
                <div class="container-fluid"><h1><i class="fas fa-edit mr-2"></i> Edit Kegiatan Agenda</h1></div>
            </div>

            <div class="content">
                <div class="container-fluid">
                    <div class="card card-warning card-outline">
                        <div class="card-body">
                            <form action="proses_aksi_agenda.php?aksi=edit" method="POST">
                                <input type="hidden" name="id_agenda" value="<?= $data['id_agenda']; ?>">
                                <input type="hidden" name="id_rppm" value="<?= $data['id_rppm']; ?>">
                                
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <div class="form-group">
                                            <label>Bulan & Minggu</label>
                                            <div class="d-flex gap-2">
                                                <input type="month" name="bulan" class="form-control" value="<?= $data['bulan']; ?>" readonly>
                                                <input type="text" name="minggu" class="form-control" value="Minggu <?= $data['minggu']; ?>" style="width: 120px;" readonly>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-8 mb-3">
                                        <div class="form-group">
                                            <label>Tema Mingguan (RPPM) <span class="text-danger">*</span></label>
                                            <input type="text" name="tema" class="form-control" value="<?= htmlspecialchars($data['tema']); ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="form-group">
                                            <label>Tanggal Kegiatan <span class="text-danger">*</span></label>
                                            <input type="date" name="tanggal" class="form-control" value="<?= $data['tanggal']; ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-8 mb-3">
                                        <div class="form-group">
                                            <label>Fokus Pembelajaran</label>
                                            <input type="text" name="fokus" class="form-control" value="<?= htmlspecialchars($data['fokus']); ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="form-group">
                                            <label>Nama Kegiatan <span class="text-danger">*</span></label>
                                            <input type="text" name="nama_kegiatan" class="form-control" value="<?= htmlspecialchars($data['nama_kegiatan']); ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <div class="form-group">
                                            <label>Kelas <span class="text-danger">*</span></label>
                                            <select name="id_kelas" class="form-control" required>
                                                <?php while($k = mysqli_fetch_assoc($res_kelas)): ?>
                                                <option value="<?= $k['id_kelas']; ?>" <?= $data['id_kelas'] == $k['id_kelas'] ? 'selected' : ''; ?>><?= $k['nama_kelas']; ?></option>
                                                <?php endwhile; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <div class="form-group">
                                            <label>Guru Pengampu <span class="text-danger">*</span></label>
                                            <select name="id_guru" class="form-control" required>
                                                <?php while($g = mysqli_fetch_assoc($res_guru)): ?>
                                                <option value="<?= $g['id_user']; ?>" <?= $data['id_guru'] == $g['id_user'] ? 'selected' : ''; ?>><?= $g['nama_guru']; ?></option>
                                                <?php endwhile; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <div class="form-group">
                                            <label>Deskripsi Kegiatan</label>
                                            <textarea name="deskripsi" class="form-control" rows="3"><?= htmlspecialchars($data['deskripsi']); ?></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <label>Warna Aksen</label>
                                        <div class="d-flex gap-3 mt-2">
                                            <label><input type="radio" name="warna" value="info" <?= $data['warna'] == 'info' ? 'checked' : ''; ?>> <span class="badge bg-info">Biru</span></label>
                                            <label><input type="radio" name="warna" value="warning" <?= $data['warna'] == 'warning' ? 'checked' : ''; ?>> <span class="badge bg-warning">Oranye</span></label>
                                            <label><input type="radio" name="warna" value="purple" <?= $data['warna'] == 'purple' ? 'checked' : ''; ?>> <span class="badge" style="background: #8b5cf6; color:#fff">Ungu</span></label>
                                            <label><input type="radio" name="warna" value="success" <?= $data['warna'] == 'success' ? 'checked' : ''; ?>> <span class="badge bg-success">Hijau</span></label>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <div class="d-flex justify-content-end" style="gap: 10px;">
                                    <a href="agenda.php" class="btn btn-secondary">Batal</a>
                                    <button type="submit" class="btn btn-warning">Simpan Perubahan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="../js/script.js"></script>
</body>
</html>
