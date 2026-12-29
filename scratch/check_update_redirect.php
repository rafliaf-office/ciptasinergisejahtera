<?php
$content = file_get_contents('app/Http/Controllers/SuperController.php');
$lines = explode("\n", $content);
$inFunc = false;
foreach ($lines as $i => $line) {
    if (strpos($line, 'function customer_container_update') !== false) $inFunc = true;
    if ($inFunc) {
        if (strpos($line, 'redirect(') !== false) {
            echo ($i + 1) . ": " . trim($line) . "\n";
        }
        if (strpos($line, 'public function') !== false && strpos($line, 'function customer_container_update') === false) {
            $inFunc = false;
        }
    }
}

