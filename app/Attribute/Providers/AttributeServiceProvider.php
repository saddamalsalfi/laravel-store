<?php

namespace App\Attribute\Providers;

use Illuminate\Support\ServiceProvider;

class AttributeServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Migrations moved to database/migrations

        $this->loadTranslationsFrom(base_path('lang/attribute'), 'attribute');
    }
}
