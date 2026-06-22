<?php
include '../includes/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_rppm  = mysqli_real_escape_string($koneksi, $_POST['id_rppm'] ?? 0);
    $bulan    = mysqli_real_escape_string($koneksi, $_POST['bulan'] ?? '');
    $bulan_ind = mysqli_real_escape_string($koneksi, $_POST['bulan_ind'] ?? '');
    $minggu   = mysqli_real_escape_string($koneksi, $_POST['minggu'] ?? '');
    $id_kelas = mysqli_real_escape_string($koneksi, $_POST['id_kelas'] ?? '');
    
    // Check if we are in PERIOD CREATE MODE (creating indicators for the week)
    $mode_create_period = isset($_POST['mode_create_period']);

    if ($mode_create_period) {
        $iktp_texts = $_POST['iktp_texts'] ?? [];
        $iktp_string = implode("\n", array_filter(array_map('trim', $iktp_texts)));
        $iktp_esc = mysqli_real_escape_string($koneksi, $iktp_string);

        if ($id_rppm) {
            mysqli_query($koneksi, "UPDATE tb_rppm SET iktp = '$iktp_esc' WHERE id_rppm = '$id_rppm'");
        } else {
            // Create RPPM if not exists
            mysqli_query($koneksi, "INSERT INTO tb_rppm (bulan, minggu, iktp) VALUES ('$bulan_ind', '$minggu', '$iktp_esc')");
        }

        header("Location: penilaian.php?bulan=$bulan&minggu=$minggu&status=indicators_saved");
        exit;

    } else {
        // EVALUATE MODE (Saving student results)
        // input names are muncul[id_siswa][indicator_name] and catatan[id_siswa][indicator_name]
        $muncul_data  = $_POST['muncul'] ?? [];  // [id_siswa => [indicator_text => val]]
        $catatan_data = $_POST['catatan'] ?? []; // [id_siswa => [indicator_text => text]]

        foreach ($muncul_data as $id_siswa => $indicators) {
            $id_siswa = (int)$id_siswa;
            foreach ($indicators as $nama_iktp => $val) {
                $nama_iktp = mysqli_real_escape_string($koneksi, $nama_iktp);
                $val = ($val === '' || $val === null) ? 'NULL' : (int)$val;
                $catatan = mysqli_real_escape_string($koneksi, $catatan_data[$id_siswa][$nama_iktp] ?? '');

                $query = "INSERT INTO tb_penilaian (id_siswa, id_rppm, nama_iktp, muncul, catatan)
                          VALUES ('$id_siswa', '$id_rppm', '$nama_iktp', $val, '$catatan')
                          ON DUPLICATE KEY UPDATE 
                            muncul = VALUES(muncul),
                            catatan = VALUES(catatan)";
                mysqli_query($koneksi, $query);
            }
        }

        header("Location: penilaian.php?bulan=$bulan&minggu=$minggu&id_kelas=$id_kelas&status=updated");
        exit;
    }
} else {
    header("Location: penilaian.php");
    exit;
}
?>
