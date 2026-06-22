<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$replacements = [
    'KB-BA-TPA Restu 2 Malang' => 'KB-BA-TPA Restu 2 Malang',
    'KB-BA-TPA Restu 2 Malang' => 'KB-BA-TPA Restu 2 Malang',
    'KB-BA-TPA Restu 2 Malang' => 'KB-BA-TPA Restu 2 Malang',
    'admin panel &bull; Restu 2 Malang Malang' => 'admin panel &bull; Restu 2 Malang Malang Malang'
];

$directories = ['admin', 'guru', 'ortu', 'tu', 'includes', '.'];

foreach ($directories as $dir) {
    if (!is_dir($dir)) continue;
    
    $items = scandir($dir);
    foreach ($items as $item) {
        if ($item === '.' || $item === '..') continue;
        
        $path = $dir === '.' ? $item : $dir . DIRECTORY_SEPARATOR . $item;
        
        if (is_file($path) && pathinfo($path, PATHINFO_EXTENSION) === 'php') {
            $content = file_get_contents($path);
            $newContent = $content;
            $changed = false;
            
            foreach ($replacements as $old => $new) {
                if (strpos($newContent, $old) !== false) {
                    $newContent = str_replace($old, $new, $newContent);
                    $changed = true;
                }
            }
            
            if ($changed) {
                file_put_contents($path, $newContent);
                echo "Updated: $path\n";
            }
        }
    }
}
echo "Comprehensive update finished.\n";
?>
