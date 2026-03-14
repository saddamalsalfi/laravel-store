<?php

namespace App\Notification\Providers;

use Illuminate\Support\ServiceProvider;

class NotificationServiceProvider extends ServiceProvider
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
