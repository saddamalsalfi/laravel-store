<?php

namespace App\Category\Providers;

use Illuminate\Support\ServiceProvider;
use App\Category\Models\CategoryProxy;
use App\Category\Observers\CategoryObserver;

class CategoryServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Migrations moved to database/migrations

        CategoryProxy::observe(CategoryObserver::class);
    }
}
