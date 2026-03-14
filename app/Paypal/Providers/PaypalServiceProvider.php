<?php

namespace App\Paypal\Providers;

use Illuminate\Support\ServiceProvider;

class PaypalServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->registerConfig();
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        $this->loadRoutesFrom(base_path('routes/paypal_routes.php'));

        $this->loadTranslationsFrom(base_path('lang/paypal'), 'paypal');

        $this->loadViewsFrom(resource_path('views/paypal'), 'paypal');

        $this->app->register(EventServiceProvider::class);
    }

    /**
     * Register package config.
     *
     * @return void
     */
    protected function registerConfig()
    {
        $this->mergeConfigFrom(config_path('paypal/paymentmethods.php'), 'payment_methods'
        );
    }
}
