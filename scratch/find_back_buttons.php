<?php
$files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator('resources/views/super'));
foreach ($files as $file) {
    if ($file->isFile() && $file->getExtension() === 'php') {
        $content = file_get_contents($file->getPathname());
        $lines = explode("\n", $content);
        foreach ($lines as $i => $line) {
            if (preg_match('/(batal|kembali|cancel)/i', $line) && preg_match('/(<a|<button)/i', $line)) {
                echo $file->getFilename() . ":" . ($i + 1) . ": " . trim($line) . "\n";
            }
        }
    }
}

