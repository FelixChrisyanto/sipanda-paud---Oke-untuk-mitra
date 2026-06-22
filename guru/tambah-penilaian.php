<?php
include '../includes/cek_login.php';
include '../includes/koneksi.php';

// Fix: Auto-add nama_iktp column if missing
$check_col = mysqli_query($koneksi, "SHOW COLUMNS FROM `tb_penilaian` LIKE 'nama_iktp'");
if (mysqli_num_rows($check_col) == 0) {
    mysqli_query($koneksi, "ALTER TABLE `tb_penilaian` ADD `nama_iktp` VARCHAR(255) DEFAULT NULL;");
}
// Fix: Update UNIQUE KEY
$check_key = mysqli_query($koneksi, "SHOW INDEX FROM `tb_penilaian` WHERE Key_name = 'uq_siswa_rppm_iktp'");
$key_cols = [];
while ($row = mysqli_fetch_assoc($check_key))
    $key_cols[] = $row['Column_name'];
if (!in_array('nama_iktp', $key_cols)) {
    mysqli_query($koneksi, "ALTER TABLE `tb_penilaian` DROP INDEX `uq_siswa_rppm_iktp` ;");
    mysqli_query($koneksi, "ALTER TABLE `tb_penilaian` ADD UNIQUE KEY `uq_siswa_rppm_iktp` (`id_siswa`,`id_rppm`,`iktp_index`, `nama_iktp`);");
}

// ============================================================
// Helpers & Params
// ============================================================
$ind_months = [
    '01' => 'Januari',
    '02' => 'Februari',
    '03' => 'Maret',
    '04' => 'April',
    '05' => 'Mei',
    '06' => 'Juni',
    '07' => 'Juli',
    '08' => 'Agustus',
    '09' => 'September',
    '10' => 'Oktober',
    '11' => 'November',
    '12' => 'Desember'
];

$bulan_param = $_GET['bulan'] ?? date('Y-m');
if (preg_match('/^\d{4}-\d{2}$/', $bulan_param)) {
    $year = substr($bulan_param, 0, 4);
    $mn = substr($bulan_param, 5, 2);
    $bulan_ind = $ind_months[$mn];
    $bulan = $bulan_param;
} else {
    $bulan_ind = $_GET['bulan'] ?? $ind_months[date('m')];
    $year = date('Y');
    $mn = array_search($bulan_ind, $ind_months) ?: date('m');
    $bulan = $year . '-' . $mn;
}
$minggu = max(1, min(5, (int) ($_GET['minggu'] ?? 1)));

// ============================================================
// Fetch Data
// ============================================================
// Fetch Current Teacher's Class
$id_user = $_SESSION['user_id'] ?? 0;
$res_my_kelas = mysqli_query($koneksi, "SELECT id_kelas FROM tb_kelas WHERE id_guru = '$id_user' LIMIT 1");
$my_kelas = mysqli_fetch_assoc($res_my_kelas);
$id_kelas_own = $my_kelas['id_kelas'] ?? 0;

// RPP for the period (specific to this teacher's class)
$esc_bulan_ind = mysqli_real_escape_string($koneksi, $bulan_ind);
$res_rppm = mysqli_query($koneksi, "SELECT * FROM tb_rppm WHERE bulan = '$esc_bulan_ind' AND minggu = '$minggu' AND id_kelas = '$id_kelas_own' LIMIT 1");
$rppm = mysqli_fetch_assoc($res_rppm);
$id_rppm = $rppm['id_rppm'] ?? 0;

// Parse IKTP from RPPM
$iktp_rppm = [];
if ($rppm && !empty($rppm['iktp'])) {
    foreach (explode("\n", $rppm['iktp']) as $line) {
        $line = trim($line);
        if ($line)
            $iktp_rppm[] = $line;
    }
}

// Week dates for display
function weekDates($year, $mn, $wk)
{
    $fd = mktime(0, 0, 0, (int) $mn, 1, (int) $year);
    $dw = date('N', $fd);
    $mon = $fd - (($dw - 1) * 86400);
    $s = $mon + (($wk - 1) * 7 * 86400);
    $e = $s + 4 * 86400;
    return [date('j', $s), date('j', $e)];
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atur Umpan Balik - SIPANDA</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .form-section {
            background: #fff;
            border-radius: 16px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        }

        .form-title {
            font-size: 0.9rem;
            font-weight: 800;
            color: #1e293b;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .grid-selects {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        .select-group label {
            display: block;
            font-size: 0.72rem;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .custom-select {
            width: 100%;
            padding: 10px 14px;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            font-size: 0.9rem;
            background: #fff;
            outline: none;
        }

        .indicator-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 20px;
        }

        .indicator-row {
            display: flex;
            gap: 10px;
        }

        .indicator-input {
            flex: 1;
            padding: 12px 15px;
            border: 2px solid #f1f5f9;
            border-radius: 12px;
            font-size: 0.95rem;
            outline: none;
            transition: all 0.2s;
        }

        .indicator-input:focus {
            border-color: #059669;
            background: #f0fdf4;
        }

        .btn-add {
            background: #f0f9ff;
            color: #0369a1;
            border: 2px dashed #bae6fd;
            width: 100%;
            padding: 12px;
            border-radius: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-add:hover {
            background: #e0f2fe;
            border-color: #7dd3fc;
        }

        .btn-remove {
            background: #fef2f2;
            color: #dc2626;
            border: none;
            width: 44px;
            height: 44px;
            border-radius: 12px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
        }

        .info-strip {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            display: flex;
            gap: 30px;
        }

        .info-item label {
            display: block;
            font-size: 0.65rem;
            color: #64748b;
            text-transform: uppercase;
            font-weight: 800;
        }

        .info-item span {
            font-weight: 700;
            color: #1e293b;
            font-size: 0.95rem;
        }

        .btn-submit {
            background: #059669;
            color: #fff;
            border: none;
            padding: 12px 25px;
            border-radius: 12px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(5, 150, 105, 0.3);
        }

        .form-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 30px;
        }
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
                        <a href="penilaian.php?bulan=<?= $bulan ?>&minggu=<?= $minggu ?>"
                            style="color:#059669; font-weight:600; text-decoration:none;"><i
                                class="fas fa-arrow-left"></i> Kembali</a>
                        <span style="color:#cbd5e1;">·</span>
                        <span style="color:#64748b;">Buat Umpan Balik</span>
                    </div>
                    <h1 style="font-size:1.4rem; font-weight:800; color:#1e293b;">Buat Pertanyaan / Umpan Balik</h1>
                </div>
            </div>

            <div class="content">
                <div class="container-fluid" style="max-width:800px;">

                    <form action="" method="GET">
                        <div class="form-section">
                            <div class="form-title"><i class="fas fa-calendar-alt"></i> Pilih Periode (Bulan & Minggu)
                            </div>
                            <div class="grid-selects">
                                <div class="select-group">
                                    <label>Bulan / Tahun</label>
                                    <input type="month" name="bulan" class="custom-select" value="<?= $bulan ?>"
                                        onchange="this.form.submit()">
                                </div>
                                <div class="select-group">
                                    <label>Minggu Ke-</label>
                                    <select name="minggu" class="custom-select" onchange="this.form.submit()">
                                        <?php for ($i = 1; $i <= 5; $i++):
                                            list($sd, $ed) = weekDates($year, $mn, $i); ?>
                                            <option value="<?= $i ?>" <?= $minggu == $i ? 'selected' : '' ?>>Minggu <?= $i ?>
                                                (<?= $sd ?>-<?= $ed ?>)</option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                            </div>
                            <div style="font-size:0.85rem; color:#64748b; margin-top:5px;">
                                <i class="fas fa-info-circle"></i> Pertanyaan yang Anda buat di sini akan berlaku untuk
                                <strong>seluruh siswa</strong> pada minggu yang dipilih.
                            </div>
                        </div>
                    </form>

                    <div class="info-strip" style="background:#f0fdf4; border-color:#86efac;">
                        <div class="info-item"><label>Status
                                RPP</label><span><?= $id_rppm ? '<i class="fas fa-check-circle text-success" style="color:#059669;"></i> Tersedia' : '<i class="fas fa-times-circle text-danger"></i> Tidak Tersedia' ?></span>
                        </div>
                        <div class="info-item"><label>Periode Aktif</label><span><?= htmlspecialchars($bulan_ind) ?>,
                                Minggu <?= $minggu ?></span></div>
                    </div>

                    <form action="proses_aksi_penilaian.php" method="POST">
                        <input type="hidden" name="id_rppm" value="<?= $id_rppm ?>">
                        <input type="hidden" name="bulan" value="<?= $bulan ?>">
                        <input type="hidden" name="bulan_ind" value="<?= $bulan_ind ?>">
                        <input type="hidden" name="minggu" value="<?= $minggu ?>">
                        <input type="hidden" name="mode_create_period" value="1">

                        <div class="form-section">
                            <div class="form-title" style="justify-content:space-between;">
                                <span><i class="fas fa-edit"></i> Daftar Pertanyaan / Umpan Balik</span>
                                <button type="button" id="btnGenFromAgenda"
                                    style="font-size:0.75rem; padding:6px 12px; background:#f0fdf4; border:1.5px solid #86efac; color:#059669; border-radius:10px; cursor:pointer; font-weight:800; display:flex; align-items:center; gap:6px; transition:all 0.2s;">
                                    <i class="fas fa-magic"></i> <span id="genText">Generate dari Agenda</span>
                                </button>
                            </div>

                            <div class="indicator-list" id="indicatorList">
                                <?php
                                $indicators_to_show = !empty($iktp_rppm) ? $iktp_rppm : [''];
                                foreach ($indicators_to_show as $ind): ?>
                                    <div class="indicator-row">
                                        <input type="text" name="iktp_texts[]" class="indicator-input"
                                            placeholder="Masukkan umpan balik (Contoh: Mampu berhitung 1-10)..."
                                            value="<?= htmlspecialchars($ind) ?>" required>
                                        <button type="button" class="btn-remove" onclick="this.parentElement.remove()"><i
                                                class="fas fa-times"></i></button>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <button type="button" class="btn-add" id="btnAddIndicator">
                                <i class="fas fa-plus"></i> Tambah Pertanyaan Baru
                            </button>

                            <div
                                style="margin-top:20px; padding:15px; background:#f8fafc; border-radius:10px; font-size:0.8rem; color:#64748b; line-height:1.5;">
                                <i class="fas fa-lightbulb" style="color:#eab308;"></i> <strong>Tips:</strong>
                                Pertanyaan ini akan muncul sebagai kolom penilaian di halaman utama. Anda bisa membuat
                                lebih dari satu pertanyaan untuk satu minggu pembelajaran.
                            </div>
                        </div>

                        <div class="form-actions">
                            <a href="penilaian.php?bulan=<?= $bulan ?>&minggu=<?= $minggu ?>"
                                style="color:#64748b; text-decoration:none; font-weight:600;">Batal</a>
                            <button type="submit" class="btn-submit"><i class="fas fa-save mr-2"></i> Simpan Daftar
                                Pertanyaan</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
        <footer class="main-footer"><strong>Copyright &copy; 2026 SIPANDA.</strong></footer>
    </div>

    <script>
        document.getElementById('btnAddIndicator')?.addEventListener('click', function () {
            const list = document.getElementById('indicatorList');
            const row = document.createElement('div');
            row.className = 'indicator-row';
            row.innerHTML = `
        <input type="text" name="iktp_texts[]" class="indicator-input" placeholder="Masukkan umpan balik..." required>
        <button type="button" class="btn-remove" onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
    `;
            list.appendChild(row);
        });

        // AI IKTP Generation Logic from Agenda
        document.getElementById('btnGenFromAgenda').addEventListener('click', async function () {
            const btn = this;
            const icon = btn.querySelector('i');
            const textSpan = btn.querySelector('#genText');
            const id_rppm = document.querySelector('input[name="id_rppm"]').value;

            if (id_rppm === '0') {
                alert('RPP belum tersedia untuk minggu ini. Silakan buat RPP/Agenda terlebih dahulu.');
                return;
            }

            // Loading State
            btn.disabled = true;
            btn.style.opacity = '0.7';
            icon.className = 'fas fa-spinner fa-spin';
            textSpan.innerText = 'Generating...';

            try {
                const response = await fetch('api_generate_iktp.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id_rppm: id_rppm })
                });

                const res = await response.json();

                if (res.success) {
                    const list = document.getElementById('indicatorList');
                    const lines = res.iktp.split("\n");

                    // If the first input is empty, clear the list first
                    const firstInput = list.querySelector('.indicator-input');
                    if (firstInput && firstInput.value.trim() === '') {
                        list.innerHTML = '';
                    }

                    lines.forEach(line => {
                        if (line.trim() === '') return;

                        const row = document.createElement('div');
                        row.className = 'indicator-row';

                        const input = document.createElement('input');
                        input.type = 'text';
                        input.name = 'iktp_texts[]';
                        input.className = 'indicator-input';
                        input.placeholder = 'Masukkan umpan balik...';
                        input.value = line; // 100% safe from quote breakage
                        input.required = true;

                        const btnRemove = document.createElement('button');
                        btnRemove.type = 'button';
                        btnRemove.className = 'btn-remove';
                        btnRemove.innerHTML = '<i class="fas fa-times"></i>';
                        btnRemove.onclick = function () { this.parentElement.remove(); };

                        row.appendChild(input);
                        row.appendChild(btnRemove);
                        list.appendChild(row);
                    });
                } else {
                    alert('Gagal: ' + res.message);
                }
            } catch (e) {
                console.error(e);
                alert('Terjadi kesalahan saat menghubungi server.');
            } finally {
                // Cooldown 30 seconds to prevent 429
                let cooldown = 30;
                btn.disabled = true;
                const timer = setInterval(() => {
                    cooldown--;
                    textSpan.innerText = `Tunggu (${cooldown}s)`;
                    if (cooldown <= 0) {
                        clearInterval(timer);
                        btn.disabled = false;
                        btn.style.opacity = '1';
                        icon.className = 'fas fa-magic';
                        textSpan.innerText = 'Generate dari Agenda';
                    }
                }, 1000);
            }
        });
    </script>
    <script src="../js/script.js"></script>
</body>

</html>