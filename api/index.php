<?php

/*
 * Entry point untuk Vercel (runtime vercel-php).
 * Di serverless, filesystem read-only kecuali /tmp — jadi semua path
 * cache/compiled-view diarahkan ke /tmp sebelum Laravel di-boot.
 */

if (getenv('VERCEL') !== false || isset($_SERVER['VERCEL'])) {
    $cacheEnv = [
        'APP_CONFIG_CACHE'   => '/tmp/storage/framework/cache/config.php',
        'APP_ROUTES_CACHE'   => '/tmp/storage/framework/cache/routes.php',
        'APP_EVENTS_CACHE'   => '/tmp/storage/framework/cache/events.php',
        'APP_PACKAGES_CACHE' => '/tmp/storage/framework/cache/packages.php',
        'APP_SERVICES_CACHE' => '/tmp/storage/framework/cache/services.php',
        'VIEW_COMPILED_PATH' => '/tmp/storage/framework/views',
    ];
    foreach ($cacheEnv as $key => $value) {
        putenv("{$key}={$value}");
        $_ENV[$key] = $value;
        $_SERVER[$key] = $value;
    }

    foreach ([
        '/tmp/storage/framework/views',
        '/tmp/storage/framework/cache/data',
        '/tmp/storage/framework/sessions',
        '/tmp/storage/logs',
        '/tmp/storage/app/public',
    ] as $dir) {
        if (! is_dir($dir)) {
            @mkdir($dir, 0777, true);
        }
    }
}

require __DIR__ . '/../public/index.php';
