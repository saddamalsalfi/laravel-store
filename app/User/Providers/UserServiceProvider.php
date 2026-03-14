<?php

namespace App\User\Providers;

use Illuminate\Routing\Router;
use Illuminate\Support\ServiceProvider;
use App\User\Http\Middleware\Bouncer as BouncerMiddleware;

class UserServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        include __DIR__.'/../Http/helpers.php';
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot(Router $router)
    {
        $router->aliasMiddleware('admin', BouncerMiddleware::class);

        // Migrations moved to database/migrations
    }
}
