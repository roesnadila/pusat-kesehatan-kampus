<?php

declare(strict_types=1);

// Siapkan direktori writable di /tmp untuk runtime serverless Vercel
$tmpDirs = [
    '/tmp/views',
    '/tmp/storage/framework/views',
    '/tmp/storage/framework/cache/data',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/logs',
];

foreach ($tmpDirs as $dir) {
    if (! is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
}

$_ENV['VIEW_COMPILED_PATH'] = $_ENV['VIEW_COMPILED_PATH'] ?? '/tmp/views';
putenv('VIEW_COMPILED_PATH='.$_ENV['VIEW_COMPILED_PATH']);

// Teruskan seluruh request ke front controller Laravel
require __DIR__.'/../public/index.php';
