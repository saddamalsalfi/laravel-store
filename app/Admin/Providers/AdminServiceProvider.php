<?php

namespace App\Admin\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use App\Core\Http\Middleware\PreventRequestsDuringMaintenance;

class AdminServiceProvider extends ServiceProvider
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
    public function boot(): void
    {
        Route::middleware(['web', PreventRequestsDuringMaintenance::class])->group(base_path('routes/admin_web.php'));

        $this->loadTranslationsFrom(base_path('lang/admin'), 'admin');

        $this->loadViewsFrom(resource_path('views/admin'), 'admin');

        Blade::anonymousComponentPath(resource_path('views/admin/components'), 'admin');

        $this->app->register(EventServiceProvider::class);
    }

    /**
     * Register package config.
     */
    protected function registerConfig(): void
    {
        $this->mergeConfigFrom(config_path('admin/menu.php'), 'menu.admin'
        );

        $this->mergeConfigFrom(config_path('admin/acl.php'), 'acl'
        );

        $this->mergeConfigFrom(config_path('admin/system.php'), 'core'
        );
    }
}
