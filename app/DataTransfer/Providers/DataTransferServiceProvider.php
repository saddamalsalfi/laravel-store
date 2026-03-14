<?php

namespace App\DataTransfer\Providers;

use Illuminate\Support\ServiceProvider;

class DataTransferServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(config_path('datatransfer/importers.php'), 'importers');
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->loadTranslationsFrom(base_path('lang/data_transfer'), 'data_transfer');

        // Migrations moved to database/migrations
    }
}
