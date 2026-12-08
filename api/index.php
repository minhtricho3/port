<?php

foreach ([
    '/tmp/cache',
    '/tmp/views',
    '/tmp/storage/app/public',
    '/tmp/storage/framework/cache/data',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/framework/views',
    '/tmp/storage/logs',
] as $dir) {
    if (! is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
}

// Fallback APP_KEY if not explicitly configured in Vercel Project Environment Variables.
if (! getenv('APP_KEY') && empty($_ENV['APP_KEY']) && empty($_SERVER['APP_KEY'])) {
    $seed = (getenv('VERCEL_PROJECT_ID') ?: 'tri-dang-portfolio').'|'.(getenv('VERCEL_ENV') ?: 'production');
    $fallbackKey = 'base64:'.base64_encode(hash('sha256', $seed, true));
    putenv("APP_KEY={$fallbackKey}");
    $_ENV['APP_KEY'] = $fallbackKey;
    $_SERVER['APP_KEY'] = $fallbackKey;
}

require __DIR__.'/../public/index.php';
