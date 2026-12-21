<?php

namespace App\Providers;

use App\Models\WebsiteSetting;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useTailwind();

        // Respect HTTPS behind Hostinger/reverse proxies so asset() and route() match request scheme
        if (!$this->app->runningInConsole()) {
            $httpsOn = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
                || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
                || ((string) ($_SERVER['SERVER_PORT'] ?? '') === '443');
            if ($httpsOn) {
                URL::forceScheme('https');
            }
        }

        $this->ensureDatabaseInitialized();

        View::composer('partials.favicon', function ($view) {
            if (!array_key_exists('settings', $view->getData()) && !array_key_exists('settings', View::getShared())) {
                try {
                    $view->with('settings', WebsiteSetting::first());
                } catch (\Throwable) {
                    $view->with('settings', null);
                }
            }
        });
    }

    /**
     * Automatically run migrations and initial seed on first web request if SQLite is empty.
     */
    private function ensureDatabaseInitialized(): void
    {
        if ($this->app->runningInConsole() || config('database.default') !== 'sqlite') {
            return;
        }

        $dbFile = config('database.connections.sqlite.database');
        if ($dbFile && !is_file($dbFile)) {
            @mkdir(dirname($dbFile), 0775, true);
            @touch($dbFile);
        }

        $marker = storage_path('app/.db_initialized');
        if (
            is_file($marker)
            && Schema::hasTable('admins')
            && Schema::hasTable('website_settings')
            && Schema::hasTable('members')
            && Schema::hasColumn('members', 'photo_path')
            && Schema::hasColumn('members', 'aadhaar_path')
        ) {
            return;
        }

        if (
            !Schema::hasTable('admins')
            || !Schema::hasTable('website_settings')
            || !Schema::hasTable('members')
            || !Schema::hasColumn('members', 'photo_path')
            || !Schema::hasColumn('members', 'aadhaar_path')
        ) {
            Artisan::call('migrate', ['--force' => true]);
        }

        if (Schema::hasTable('admins') && DB::table('admins')->count() === 0) {
            Artisan::call('db:seed', ['--force' => true]);
        }

        @file_put_contents($marker, '1');
    }
}
