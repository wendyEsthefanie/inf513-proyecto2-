<?php

namespace App\Providers;

use App\Database\RepositorioMigraciones;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->extend('migration.repository', fn($repo, $app) => new RepositorioMigraciones($app['db'], 'migraciones'));
    }

    public function boot(): void
    {
        if (request()->header('x-forwarded-proto') === 'https' || str_starts_with(config('app.url', ''), 'https://')) {
            URL::forceScheme('https');
        }
    }
}