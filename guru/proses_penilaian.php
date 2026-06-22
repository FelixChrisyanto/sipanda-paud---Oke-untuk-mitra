<?php
include '../includes/koneksi.php';

$id_rppm    = (int)($_POST['id_rppm'] ?? 0);
$bulan      = $_POST['bulan']    ?? date('Y-m');
$minggu     = (int)($_POST['minggu']   ?? 1);
$id_kelas   = $_POST['id_kelas'] ?? '';
$id_siswa_arr = $_POST['id_siswa'] ?? [];
$muncul_arr   = $_POST['muncul']   ?? [];  // [id_siswa][iktp_index] => 0|1|''
$catatan_arr  = $_POST['catatan']  ?? [];  // [id_siswa][iktp_index] => string

if (!$id_rppm) {
    die("id_rppm tidak valid.");
}

foreach ($id_siswa_arr as $sid) {
    $sid = (int)$sid;
    if (!$sid) continue;

    $muncul_siswa  = $muncul_arr[$sid]  ?? [];
    $catatan_siswa = $catatan_arr[$sid] ?? [];

    // Get all IKTP indices submitted
    $all_indices = array_unique(array_merge(array_keys($muncul_siswa), array_keys($catatan_siswa)));

    foreach ($all_indices as $idx) {
        $idx     = (int)$idx;
        $m_raw   = $muncul_siswa[$idx]  ?? '';
        $catatan = mysqli_real_escape_string($koneksi, $catatan_siswa[$idx] ?? '');

        // muncul: '1' or '0'; '' means not yet assessed
        if ($m_raw === '1' || $m_raw === 1) {
            $muncul_val = 1;
        } elseif ($m_raw === '0' || $m_raw === 0) {
            $muncul_val = 0;
        } else {
            $muncul_val = 'NULL';
        }

        // Check existing record
        $cek = mysqli_query($koneksi, "SELECT id_penilaian FROM tb_penilaian WHERE id_siswa=$sid AND id_rppm=$id_rppm AND iktp_index=$idx");
        if (mysqli_num_rows($cek) > 0) {
            // Update
            $row = mysqli_fetch_assoc($cek);
            mysqli_query($koneksi, "UPDATE tb_penilaian SET muncul=$muncul_val, catatan='$catatan' WHERE id_penilaian='{$row['id_penilaian']}'");
        } else {
            // Insert
            mysqli_query($koneksi, "INSERT INTO tb_penilaian (id_siswa, id_rppm, iktp_index, muncul, catatan)
                VALUES ($sid, $id_rppm, $idx, $muncul_val, '$catatan')");
        }
    }
}

// Redirect back
$redir = "penilaian.php?bulan=" . urlencode($bulan) . "&minggu=$minggu" . ($id_kelas ? "&id_kelas=$id_kelas" : '') . "&status=simpan_sukses";
header("Location: $redir");
exit;
?>
