<?php
$files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator('resources/views/super'));
$results = [];

foreach ($files as $file) {
    if ($file->isFile() && $file->getExtension() === 'php') {
        $content = file_get_contents($file->getPathname());
        // Match <a href="..." ...> containing Batal or Kembali or Cancel
        if (preg_match_all('/<a\s+[^>]*href=["\']([^"\']*)["\'][^>]*>([\s\S]*?)<\/a>/i', $content, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $m) {
                $text = strip_tags($m[2]);
                if (preg_match('/(batal|kembali|cancel)/i', $text)) {
                    $results[] = [
                        'file' => $file->getFilename(),
                        'href' => $m[1],
                        'text' => trim(preg_replace('/\s+/', ' ', $text)),
                        'tag' => trim(preg_replace('/\s+/', ' ', $m[0]))
                    ];
                }
            }
        }
    }
}

foreach ($results as $r) {
    echo "File: " . $r['file'] . "\n";
    echo "  Text: " . $r['text'] . "\n";
    echo "  Href: " . $r['href'] . "\n\n";
}

