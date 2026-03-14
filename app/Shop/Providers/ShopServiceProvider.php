<?php

namespace App\Shop\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use App\Core\Http\Middleware\PreventRequestsDuringMaintenance;
use App\Shop\Http\Middleware\AuthenticateCustomer;
use App\Shop\Http\Middleware\CacheResponse;
use App\Shop\Http\Middleware\Currency;
use App\Shop\Http\Middleware\Locale;
use App\Shop\Http\Middleware\Theme;

class ShopServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->registerConfig();
    }

    /**
     * Bootstrap services.
     */
    public function boot(Router $router): void
    {
        $router->middlewareGroup('shop', [
            Theme::class,
            Locale::class,
            Currency::class,
        ]);

        $router->aliasMiddleware('theme', Theme::class);
        $router->aliasMiddleware('locale', Locale::class);
        $router->aliasMiddleware('currency', Currency::class);
        $router->aliasMiddleware('cache.response', CacheResponse::class);
        $router->aliasMiddleware('customer', AuthenticateCustomer::class);

        // Register API routes before storefront web routes so catch-all storefront
        // routes don't swallow `/api/*` endpoints.
        Route::middleware(['web', 'shop', PreventRequestsDuringMaintenance::class])->group(base_path('routes/shop_api.php'));
        Route::middleware(['web', 'shop', PreventRequestsDuringMaintenance::class])->group(base_path('routes/shop_web.php'));

        // Migrations moved to database/migrations

        $this->loadTranslationsFrom(base_path('lang/shop'), 'shop');

        $this->loadViewsFrom(resource_path('views/shop'), 'shop');

        Paginator::defaultView('shop::partials.pagination');
        Paginator::defaultSimpleView('shop::partials.pagination');

        Blade::anonymousComponentPath(resource_path('views/shop/components'), 'shop');

        $this->app->register(EventServiceProvider::class);
    }

    /**
     * Register package config.
     */
    protected function registerConfig(): void
    {
        $this->mergeConfigFrom(
            config_path('shop/menu.php'),
            'menu.customer'
        );
    }
}
