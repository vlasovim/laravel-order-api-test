<?php

namespace App\Providers;

use App\Services\Export\ExportOrderApiClient;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(ExportOrderApiClient::class, function () {
            return new ExportOrderApiClient(config('services.export.url'));
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
