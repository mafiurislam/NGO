<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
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

        $this->ensureDatabaseInitialized();
    }

    /**
     * Automatically run migrations and initial seed on first web request if SQLite is empty.
     */
    private function ensureDatabaseInitialized(): void
    {
        if ($this->app->runningInConsole() || config('database.default') !== 'sqlite') {
            return;
        }

        $marker = storage_path('app/.db_initialized');
        if (is_file($marker)) {
            return;
        }

        $dbFile = config('database.connections.sqlite.database');
        if ($dbFile && !is_file($dbFile)) {
            @mkdir(dirname($dbFile), 0775, true);
            @touch($dbFile);
        }

        if (!Schema::hasTable('admins')) {
            Artisan::call('migrate', ['--force' => true]);
        }

        if (Schema::hasTable('admins') && DB::table('admins')->count() === 0) {
            Artisan::call('db:seed', ['--force' => true]);
        }

        @file_put_contents($marker, '1');
    }
}
