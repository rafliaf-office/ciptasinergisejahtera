<?php
$content = file_get_contents('routes/web.php');
$lines = explode("\n", $content);
foreach ($lines as $i => $line) {
    if (strpos($line, 'container_edit') !== false || strpos($line, 'customer_container_edit') !== false) {
        echo ($i + 1) . ": " . trim($line) . "\n";
    }
}

