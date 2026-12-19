<?php
$content = file_get_contents('resources/views/super/container_detail.blade.php');
$lines = explode("\n", $content);
foreach ($lines as $i => $line) {
    if (stripos($line, 'edit') !== false) {
        echo ($i + 1) . ": " . trim($line) . "\n";
    }
}

