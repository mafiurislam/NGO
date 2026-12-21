<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Self-healing shared-hosting bootstrap: ensure .env, APP_KEY, writable dirs & SQLite file exist
$basePath = dirname(__DIR__);
foreach ([
    '/bootstrap/cache',
    '/database',
    '/storage/app/private',
    '/storage/app/public',
    '/storage/framework/cache/data',
    '/storage/framework/sessions',
    '/storage/framework/views',
    '/storage/logs',
] as $dir) {
    if (!is_dir($basePath.$dir)) {
        @mkdir($basePath.$dir, 0775, true);
    }
}

$envFile = $basePath.'/.env';
$envExample = $basePath.'/.env.example';
if (!file_exists($envFile) && file_exists($envExample)) {
    @copy($envExample, $envFile);
}
if (file_exists($envFile)) {
    $envContent = @file_get_contents($envFile);
    if ($envContent !== false && preg_match('/^APP_KEY=\s*$/m', $envContent)) {
        $generatedKey = 'base64:'.base64_encode(random_bytes(32));
        $updatedEnv = preg_replace('/^APP_KEY=\s*$/m', 'APP_KEY='.$generatedKey, $envContent, 1);
        if ($updatedEnv !== null) {
            @file_put_contents($envFile, $updatedEnv);
        }
    }
}

$sqliteFile = $basePath.'/database/database.sqlite';
if (!file_exists($sqliteFile)) {
    @touch($sqliteFile);
}

require __DIR__.'/../vendor/autoload.php';

(require_once __DIR__.'/../bootstrap/app.php')
    ->handleRequest(Request::capture());
