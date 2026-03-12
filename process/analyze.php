<?php
// analyze.php - Letakkan di root project, lalu akses via browser

header('Content-Type: text/plain');

echo "=== PROJECT ANALYSIS ===\n\n";

// 1. Struktur Folder
echo "📁 FOLDER STRUCTURE:\n";
$dir = new RecursiveDirectoryIterator('.', RecursiveDirectoryIterator::SKIP_DOTS);
$iter = new RecursiveIteratorIterator($dir);
$files = [];

foreach ($iter as $file) {
    $path = $file->getPathname();
    // Skip vendor, node_modules, .git
    if (preg_match('/(vendor|node_modules|\.git)/', $path)) continue;
    
    if ($file->isFile() && $file->getExtension() === 'php') {
        $files[] = $path;
    }
}

sort($files);
foreach ($files as $f) {
    echo "  - $f\n";
}

echo "\n\n📊 STATISTICS:\n";
echo "Total PHP files: " . count($files) . "\n";

// 2. Analisis per file
echo "\n\n📄 FILE DETAILS:\n";
foreach (array_slice($files, 0, 20) as $file) { // 20 file pertama
    $content = file_get_contents($file);
    echo "\n--- $file ---\n";
    echo "Lines: " . count(file($file)) . "\n";
    echo "Size: " . round(filesize($file)/1024, 2) . " KB\n";
    echo "Has SQL: " . (preg_match('/SELECT|INSERT|UPDATE|DELETE/i', $content) ? 'YES' : 'NO') . "\n";
    echo "Has Session: " . (preg_match('/\$_SESSION|session_start/i', $content) ? 'YES' : 'NO') . "\n";
    echo "Has Include: " . (preg_match('/include|require/i', $content) ? 'YES' : 'NO') . "\n";
    
    // Extract functions
    preg_match_all('/function\s+(\w+)/i', $content, $matches);
    if ($matches[1]) {
        echo "Functions: " . implode(', ', $matches[1]) . "\n";
    }
}
?>