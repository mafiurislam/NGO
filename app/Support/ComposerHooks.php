<?php

namespace App\Support;

use Composer\Script\Event;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Foundation\PackageManifest;

class ComposerHooks
{
    /**
     * Run package discovery in-process without spawning a subprocess via proc_open.
     */
    public static function postAutoloadDump(Event $event): void
    {
        $vendorDir = $event->getComposer()->getConfig()->get('vendor-dir');
        require_once $vendorDir . '/autoload.php';

        $basePath = getcwd() ?: dirname(__DIR__, 2);
        self::ensureDirectory($basePath . '/bootstrap/cache');

        $manifest = new PackageManifest(
            new Filesystem(),
            $basePath,
            $basePath . '/bootstrap/cache/packages.php'
        );
        $manifest->build();
    }

    /**
     * Prepare .env, APP_KEY, SQLite database file, and storage directories in-process.
     */
    public static function postInstall(Event $event): void
    {
        $basePath = getcwd() ?: dirname(__DIR__, 2);
        self::prepareEnvironment($basePath);
    }

    /**
     * Ensure .env exists when creating a project from root package.
     */
    public static function ensureEnv(Event $event): void
    {
        $basePath = getcwd() ?: dirname(__DIR__, 2);
        self::prepareEnvironment($basePath);
    }

    private static function prepareEnvironment(string $basePath): void
    {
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
            self::ensureDirectory($basePath . $dir);
        }

        $envPath = $basePath . '/.env';
        $examplePath = $basePath . '/.env.example';
        if (!file_exists($envPath) && file_exists($examplePath)) {
            @copy($examplePath, $envPath);
        }

        if (file_exists($envPath)) {
            $contents = file_get_contents($envPath);
            if ($contents !== false && preg_match('/^APP_KEY=\s*$/m', $contents)) {
                $key = 'base64:' . base64_encode(random_bytes(32));
                $updated = preg_replace('/^APP_KEY=\s*$/m', 'APP_KEY=' . $key, $contents, 1);
                if ($updated !== null) {
                    file_put_contents($envPath, $updated);
                }
            }
        }

        $sqlitePath = $basePath . '/database/database.sqlite';
        if (!file_exists($sqlitePath)) {
            @touch($sqlitePath);
        }

        $publicStorage = $basePath . '/public/storage';
        $targetStorage = $basePath . '/storage/app/public';
        if (!file_exists($publicStorage) && is_dir($targetStorage) && function_exists('symlink')) {
            @symlink($targetStorage, $publicStorage);
        }
    }

    private static function ensureDirectory(string $path): void
    {
        if (!is_dir($path)) {
            @mkdir($path, 0775, true);
        }
    }
}
