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

    // Make sure we have the asterisk
    $content = preg_replace('/<label class="small font-weight-bold">(Nama Ayah|Pendidikan|Pekerjaan|No\. Telp Ayah|Nama Ibu|No\. Telp Ibu)(?! <span class="text-danger">\*<\/span>)<\/label>/i', '<label class="small font-weight-bold">$1 <span class="text-danger">*</span></label>', $content);

    // Make sure we add required to the inputs. We can look for name="nama_ayah" etc.
    $inputsToRequire = ['nama_ayah', 'strata_ayah', 'pekerjaan_ayah', 'no_telp_ayah', 'nama_ibu', 'strata_ibu', 'pekerjaan_ibu', 'no_telp_ibu'];
    
    foreach ($inputsToRequire as $inp) {
        // match <input or <select with that name, that doesn't already have required
        // We use preg_replace with a callback
        $content = preg_replace_callback('/<(input|select)([^>]+name="' . $inp . '"[^>]*)>/i', function($matches) {
            if (stripos($matches[0], 'required') === false) {
                return '<' . $matches[1] . $matches[2] . ' required>';
            }
            return $matches[0];
        }, $content);
    }

    file_put_contents($file, $content);
    echo "Updated $file\n";
}
echo "Done.";
?>
