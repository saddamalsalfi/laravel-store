<?php

namespace App\CartRule\Providers;

use Illuminate\Support\ServiceProvider;

class CartRuleServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        // Migrations moved to database/migrations

        $this->app->register(EventServiceProvider::class);
    }
}
