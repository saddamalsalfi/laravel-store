<?php

namespace App\SocialLogin\Providers;

use Illuminate\Support\ServiceProvider;
use Laravel\Socialite\Contracts\Factory;
use App\SocialLogin\SocialiteManager;

class SocialLoginServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        $this->loadRoutesFrom(base_path('routes/sociallogin_routes.php'));

        // Migrations moved to database/migrations

        $viewPath = resource_path('views/sociallogin');

        if (! is_dir($viewPath)) {
            $viewPath = resource_path('views/social_login');
        }

        $this->loadViewsFrom($viewPath, 'social_login');

        $this->app->register(EventServiceProvider::class);
    }

    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        /**
         * Register custom `SocialiteManager` to override the default laravel socialite manager
         * to use the core config data for social login.
         */
        $this->app->singleton(Factory::class, function ($app) {
            return new SocialiteManager($app);
        });
    }

    /**
     * Get the services provided by the provider.
     *
     * @return array
     */
    public function provides()
    {
        return [Factory::class];
    }
}
