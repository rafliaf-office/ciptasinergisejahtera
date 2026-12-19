<?php
$files = [
    'customer_edit.blade.php',
    'customer_container_edit.blade.php',
    'container_edit_yard.blade.php',
    'container_receiving_create.blade.php',
    'container_delivery_create.blade.php',
    'customer_detail.blade.php',
];
foreach ($files as $f) {
    $path = 'resources/views/super/' . $f;
    if (file_exists($path)) {
        $content = file_get_contents($path);
        $lines = explode("\n", $content);
        foreach ($lines as $i => $line) {
            if (stripos($line, 'batal') !== false || stripos($line, 'kembali') !== false) {
                echo "$f:" . ($i + 1) . ": " . trim($line) . "\n";
            }
        }
    }
}

