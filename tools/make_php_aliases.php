<?php
// Create .php aliases for every .html file in export/ so URLs like /about.php resolve.
$base = realpath(__DIR__ . '/../export');
if (!$base || !is_dir($base)) {
    echo "export/ directory not found. Run export first.\n";
    exit(1);
}

$rii = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($base, RecursiveDirectoryIterator::SKIP_DOTS));
$count = 0;
foreach ($rii as $file) {
    if ($file->isDir()) continue;
    $path = $file->getPathname();
    if (strtolower($file->getExtension()) !== 'html') continue;
    $phpPath = preg_replace('/\.html$/i', '.php', $path);
    if (!file_exists($phpPath)) {
        copy($path, $phpPath);
        $count++;
    }
}
echo "Created $count .php aliases in export/.\n";

?>