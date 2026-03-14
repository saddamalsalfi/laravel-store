<?php

namespace App\Customer\Providers;

use Illuminate\Support\ServiceProvider;
use App\Customer\Facades\Captcha;

class CustomerServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap application services.
     *
     * @param  \Illuminate\Routing\Router  $router
     */
    public function boot(): void
    {
        // Migrations moved to database/migrations

        $this->loadTranslationsFrom(base_path('lang/customer'), 'customer');

        $this->loadViewsFrom(resource_path('views/customer'), 'customer');

        $this->app['validator']->extend('captcha', function ($attribute, $value, $parameters) {
            return Captcha::getFacadeRoot()->validateResponse($value);
        });
    }
}
