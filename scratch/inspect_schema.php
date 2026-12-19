<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

foreach (['container', 'container_detail', 'container_size'] as $table) {
    echo "=== $table ===" . PHP_EOL;
    echo implode(', ', \Illuminate\Support\Facades\Schema::getColumnListing($table)) . PHP_EOL;
}

