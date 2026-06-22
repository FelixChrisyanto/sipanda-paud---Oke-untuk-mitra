<?php
include 'includes/koneksi.php';

// Check indexes
$indexes = [];
$res = mysqli_query($koneksi, "SHOW INDEX FROM tb_perkembangan");
while($row = mysqli_fetch_assoc($res)) {
    if (!$row['Non_unique']) { // Unique index
        $indexes[] = $row['Key_name'];
    }
}

foreach($indexes as $idx) {
    if ($idx == 'PRIMARY') continue;
    echo "Dropping unique index: $idx ... ";
    if (mysqli_query($koneksi, "ALTER TABLE tb_perkembangan DROP INDEX $idx")) {
        echo "Success\n";
    } else {
        echo "Failed: " . mysqli_error($koneksi) . "\n";
    }
}

// Add id if not present (just in case)
$res = mysqli_query($koneksi, "SHOW COLUMNS FROM tb_perkembangan LIKE 'id_perkembangan'");
if (mysqli_num_rows($res) == 0) {
    echo "Adding id_perkembangan column...\n";
    mysqli_query($koneksi, "ALTER TABLE tb_perkembangan ADD id_perkembangan INT AUTO_INCREMENT PRIMARY KEY FIRST");
}

echo "Migration finished.";
?>
