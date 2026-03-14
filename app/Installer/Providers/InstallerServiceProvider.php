<?php

namespace App\Installer\Providers;

use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use App\Installer\Console\Commands\Installer as InstallerCommand;
use App\Installer\Http\Middleware\CanInstall;
use App\Installer\Http\Middleware\Locale;

class InstallerServiceProvider extends ServiceProvider
{
    /**
     * Register the service provider.
     *
     * @return void
     */
    public function register()
    {
        $this->registerCommands();
    }

    /**
     * Bootstrap the application events.
     *
     * @return void
     */
    public function boot(Router $router)
    {
        $router->middlewareGroup('install', [CanInstall::class]);

        $router->aliasMiddleware('installer_locale', Locale::class);

        $this->loadRoutesFrom(base_path('routes/installer_web.php'));

        $this->loadViewsFrom(resource_path('views/installer'), 'installer');

        $this->loadTranslationsFrom(base_path('lang/installer'), 'installer');

        Event::listen('alashab.installed', 'App\Installer\Listeners\Installer@installed');
        Event::listen('bagisto.installed', 'App\Installer\Listeners\Installer@installed');
    }

    /**
     * Register the Installer Commands of this package.
     */
    protected function registerCommands(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                InstallerCommand::class,
            ]);
        }
    }
}
