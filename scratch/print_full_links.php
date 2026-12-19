<?php
$files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator('resources/views/super'));

foreach ($files as $file) {
    if ($file->isFile() && $file->getExtension() === 'php') {
        $content = file_get_contents($file->getPathname());
        // Match <a ...>...</a>
        if (preg_match_all('/<a\b[^>]*>(?:(?!<\/a>)[\s\S])*<\/a>/i', $content, $matches)) {
            foreach ($matches[0] as $tag) {
                if (preg_match('/(batal|kembali|cancel)/i', $tag)) {
                    preg_match('/href="([^"]*)"|href=\'([^\']*)\'/i', $tag, $hrefMatch);
                    $href = $hrefMatch[1] ?? ($hrefMatch[2] ?? 'unknown');
                    echo "File: " . $file->getFilename() . "\n";
                    echo "  Tag: " . trim(preg_replace('/\s+/', ' ', $tag)) . "\n\n";
                }
            }
        }
    }
}
