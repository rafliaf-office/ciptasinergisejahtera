<?php
$content = file_get_contents('app/Http/Controllers/SuperController.php');
$lines = explode("\n", $content);
foreach ($lines as $i => $line) {
    if (preg_match('/function\s+container_edit\s*\(/', $line)) {
        echo ($i + 1) . ": " . trim($line) . "\n";
    }
}

