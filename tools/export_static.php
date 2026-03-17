<?php
// Simple exporter: fetches PHP pages from local server and writes static HTML to export/
set_time_limit(0);
$base = realpath(__DIR__ . '/../');
$exportDir = $base . DIRECTORY_SEPARATOR . 'export';
if (!is_dir($exportDir)) mkdir($exportDir, 0755, true);

function is_excluded($path) {
    $p = str_replace('\\', '/', $path);
    if (strpos($p, '/admin/') !== false) return true;
    if (preg_match('#/admin$#', $p)) return true;
    if (strpos($p, '/export/') !== false) return true;
    if (strpos($p, '/tools/') !== false) return true;
    return false;
}

// Collect all .php files (top-level and subfolders)
$rii = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($base));
$pages = [];
foreach ($rii as $file) {
    if ($file->isDir()) continue;
    $fn = $file->getPathname();
    if (is_excluded($fn)) continue;
    if (strtolower($file->getExtension()) === 'php') {
        // skip files in includes/ to avoid saving fragments
        if (strpos($fn, DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR) !== false) continue;
        $pages[] = $fn;
    }
}

// Ensure asset dirs are copied
$assetDirs = ['css','js','images'];
foreach ($assetDirs as $d) {
    $src = $base . DIRECTORY_SEPARATOR . $d;
    $dst = $exportDir . DIRECTORY_SEPARATOR . $d;
    if (is_dir($src)) {
        // recursive copy
        $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($src, RecursiveDirectoryIterator::SKIP_DOTS), RecursiveIteratorIterator::SELF_FIRST);
        foreach ($it as $item) {
            $destPath = $dst . DIRECTORY_SEPARATOR . substr($item->getPathname(), strlen($src)+1);
            if ($item->isDir()) {
                if (!is_dir($destPath)) mkdir($destPath, 0755, true);
            } else {
                if (!is_dir(dirname($destPath))) mkdir(dirname($destPath), 0755, true);
                copy($item->getPathname(), $destPath);
            }
        }
    }
}

echo "Found " . count($pages) . " PHP pages to try exporting.\n";

foreach ($pages as $phpFile) {
    $rel = substr($phpFile, strlen($base));
    $rel = str_replace('\\', '/', $rel);
    if (strpos($rel, '/') === 0) $rel = substr($rel,1);

    // build URL path
    $urlPath = '/' . $rel;
    // map index.php at root to /
    if (basename($urlPath) === 'index.php' && dirname($urlPath) === '/') {
        $url = 'http://localhost:8000/';
        $outPath = $exportDir . DIRECTORY_SEPARATOR . 'index.html';
    } else {
        $url = 'http://localhost:8000/' . $rel;
        // convert filename to .html
        $outRel = preg_replace('#\.php$#', '.html', $rel);
        $outPath = $exportDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $outRel);
    }

    echo "Fetching $url ... ";
    $opts = ['http' => ['timeout' => 10, 'ignore_errors' => true]];
    $ctx = stream_context_create($opts);
    $html = @file_get_contents($url, false, $ctx);
    if ($html === false) {
        echo "failed\n";
        continue;
    }
    // Basic sanity: skip fragments
    if (stripos($html, '<html') === false) {
        echo "skipped (no <html>)\n";
        continue;
    }
    if (!is_dir(dirname($outPath))) mkdir(dirname($outPath), 0755, true);
    file_put_contents($outPath, $html);
    echo "saved to " . substr($outPath, strlen($base)+1) . "\n";
}

echo "Export complete. Check the 'export/' directory.\n";

?>