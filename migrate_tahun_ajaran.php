<?php
include 'includes/koneksi.php';

echo "Starting migration for Tahun Ajaran...\n";

// 1. Create tb_tahun_ajaran table
$sql_create = "CREATE TABLE IF NOT EXISTS tb_tahun_ajaran (
    id_tahun_ajaran INT(11) AUTO_INCREMENT PRIMARY KEY,
    tahun_ajaran VARCHAR(20) NOT NULL UNIQUE,
    status ENUM('Aktif', 'Tidak Aktif') DEFAULT 'Aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if (mysqli_query($koneksi, $sql_create)) {
    echo "Table tb_tahun_ajaran created or already exists.\n";
} else {
    die("Error creating table: " . mysqli_error($koneksi) . "\n");
}

// 2. Extract unique academic years from tb_siswa
$res_ta = mysqli_query($koneksi, "SELECT DISTINCT tahun_ajaran FROM tb_siswa WHERE tahun_ajaran IS NOT NULL AND tahun_ajaran != ''");
while ($row = mysqli_fetch_assoc($res_ta)) {
    $ta = $row['tahun_ajaran'];
    mysqli_query($koneksi, "INSERT IGNORE INTO tb_tahun_ajaran (tahun_ajaran, status) VALUES ('$ta', 'Aktif')");
}
echo "Existing academic years migrated to tb_tahun_ajaran.\n";

// Ensure current year is there
$curr = date('Y');
$curr_val = $curr . '/' . ($curr + 1);
mysqli_query($koneksi, "INSERT IGNORE INTO tb_tahun_ajaran (tahun_ajaran, status) VALUES ('$curr_val', 'Aktif')");

// 3. Add id_tahun_ajaran column to tb_siswa if it doesn't exist
$check_col = mysqli_query($koneksi, "SHOW COLUMNS FROM tb_siswa LIKE 'id_tahun_ajaran'");
if (mysqli_num_rows($check_col) == 0) {
    $sql_alter = "ALTER TABLE tb_siswa ADD COLUMN id_tahun_ajaran INT(11) AFTER id_kelas";
    if (mysqli_query($koneksi, $sql_alter)) {
        echo "Column id_tahun_ajaran added to tb_siswa.\n";
    } else {
        die("Error adding column: " . mysqli_error($koneksi) . "\n");
    }
} else {
    echo "Column id_tahun_ajaran already exists in tb_siswa.\n";
}

// 4. Update tb_siswa.id_tahun_ajaran based on mapping
$res_map = mysqli_query($koneksi, "SELECT id_tahun_ajaran, tahun_ajaran FROM tb_tahun_ajaran");
while ($row = mysqli_fetch_assoc($res_map)) {
    $id = $row['id_tahun_ajaran'];
    $ta = $row['tahun_ajaran'];
    mysqli_query($koneksi, "UPDATE tb_siswa SET id_tahun_ajaran = $id WHERE tahun_ajaran = '$ta'");
}
echo "Migration completed successfully.\n";
?>
