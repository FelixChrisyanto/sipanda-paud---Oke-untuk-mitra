<?php
$files = [
    'c:\\laragon\\www\\SIPANDA\\tu\\tambah-siswa.php',
    'c:\\laragon\\www\\SIPANDA\\tu\\edit-siswa.php',
    'c:\\laragon\\www\\SIPANDA\\kepsek\\tambah-siswa.php',
    'c:\\laragon\\www\\SIPANDA\\admin\\tambah-siswa.php',
    'c:\\laragon\\www\\SIPANDA\\admin\\edit-siswa.php'
];

foreach ($files as $file) {
    if (!file_exists($file)) continue;
    $content = file_get_contents($file);

    // Remove the asterisk from the labels for No. Telp Ayah and No. Telp Ibu
    $content = str_replace('<label class="small font-weight-bold">No. Telp Ayah <span class="text-danger">*</span></label>', '<label class="small font-weight-bold">No. Telp Ayah</label>', $content);
    $content = str_replace('<label class="small font-weight-bold">No. Telp Ibu <span class="text-danger">*</span></label>', '<label class="small font-weight-bold">No. Telp Ibu</label>', $content);

    // Remove required from the inputs for no_telp_ayah and no_telp_ibu
    $content = preg_replace('/(<input[^>]+name="no_telp_ayah"[^>]+)\s*required\s*(>)/i', '$1$2', $content);
    $content = preg_replace('/(<input[^>]+name="no_telp_ibu"[^>]+)\s*required\s*(>)/i', '$1$2', $content);

    file_put_contents($file, $content);
    echo "Updated $file\n";
}
echo "Done.";
?>
