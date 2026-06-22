<?php
// Script to globally update school name
$oldName = "KB-BA-TPA Restu 2 Malang";
$newName = "KB-BA-TPA Restu 2 Malang";

$directories = ['admin', 'guru', 'ortu', 'tu', 'includes', '.'];

foreach ($directories as $dir) {
    if (!is_dir($dir)) continue;
    
    $files = scandir($dir);
    foreach ($files as $file) {
        if ($file === '.' || $file === '..') continue;
        
        $path = $dir === '.' ? $file : $dir . DIRECTORY_SEPARATOR . $file;
        
        if (is_file($path) && pathinfo($path, PATHINFO_EXTENSION) === 'php') {
            $content = file_get_contents($path);
            if (strpos($content, $oldName) !== false) {
                $newContent = str_replace($oldName, $newName, $content);
                file_put_contents($path, $newContent);
                echo "Updated: $path\n";
            }
        }
    }
}
echo "Global update finished.\n";
?>
