<?php

namespace App\Sitemap\Providers;

use Illuminate\Support\ServiceProvider;

class SitemapServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        // Migrations moved to database/migrations

        $this->app->register(ModuleServiceProvider::class);
    }
}
