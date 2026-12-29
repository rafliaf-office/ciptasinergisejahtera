<?php
$files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator('resources/views/super'));
foreach ($files as $file) {
    if ($file->isFile() && $file->getExtension() === 'php') {
        $content = file_get_contents($file->getPathname());
        if (preg_match_all('/(<(?:a|button)[^>]*>[\s\S]*?(?:batal|kembali|cancel)[\s\S]*?<\/(?:a|button)>)/i', $content, $matches, PREG_OFFSET_CAPTURE)) {
            echo "=== " . $file->getFilename() . " ===\n";
            foreach ($matches[1] as $m) {
                $snippet = trim(preg_replace('/\s+/', ' ', $m[0]));
                // get line number
                $lineNum = substr_count(substr($content, 0, $m[1]), "\n") + 1;
                echo "Line $lineNum: " . substr($snippet, 0, 150) . "...\n";
            }
        }
    }
}

