<?php
$files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator('resources/views/super'));
$list = [];

foreach ($files as $file) {
    if ($file->isFile() && $file->getExtension() === 'php') {
        $content = file_get_contents($file->getPathname());
        $lines = explode("\n", $content);
        foreach ($lines as $i => $line) {
            if (preg_match('/(batal|kembali|cancel)/i', $line)) {
                $list[] = [
                    'file' => $file->getFilename(),
                    'line' => $i + 1,
                    'content' => trim($line),
                ];
            }
        }
    }
}

$grouped = [];
foreach ($list as $item) {
    $grouped[$item['file']][] = $item['line'] . ": " . $item['content'];
}

foreach ($grouped as $fileName => $items) {
    echo "=== $fileName (" . count($items) . ") ===\n";
    foreach (array_slice($items, 0, 10) as $it) {
        echo "  $it\n";
    }
    if (count($items) > 10) {
        echo "  ... and " . (count($items) - 10) . " more\n";
    }
    echo "\n";
}

