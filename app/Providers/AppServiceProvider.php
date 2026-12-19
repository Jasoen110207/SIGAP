<?php

namespace App\Providers;

use App\Services\AuditLogger;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(AuditLogger::class, fn () => new AuditLogger());
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (is_dir('/data')) {
            config([
                'filesystems.default' => 'public',
                'filesystems.disks.public.root' => '/data',
            ]);
        }

        Paginator::useBootstrapFive();

        if (config('app.locale') !== 'id') {
            app()->setLocale('id');
        }
    }
}
