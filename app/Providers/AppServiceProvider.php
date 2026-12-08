<?php

namespace App\Providers;

use Database\Seeders\PortfolioSeeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $isVercel = (bool) (env('VERCEL') || getenv('VERCEL'));

        if ($isVercel || request()->header('x-forwarded-proto') === 'https') {
            URL::forceScheme('https');
        }

        if ($isVercel && ! $this->app->runningInConsole()) {
            $this->ensureServerlessDatabaseReady();
        }
    }

    private function ensureServerlessDatabaseReady(): void
    {
        try {
            if (config('database.default') === 'sqlite') {
                $dbPath = config('database.connections.sqlite.database');
                if ($dbPath && $dbPath !== ':memory:' && ! file_exists($dbPath)) {
                    $dir = dirname($dbPath);
                    if (! is_dir($dir)) {
                        @mkdir($dir, 0755, true);
                    }
                    touch($dbPath);
                }
            }

            if (! Schema::hasTable('profiles')) {
                Artisan::call('migrate', ['--force' => true]);
                Artisan::call('db:seed', ['--class' => PortfolioSeeder::class, '--force' => true]);
            }
        } catch (Throwable) {
            // Let standard exception handling surface database configuration errors if any.
        }
    }
}
