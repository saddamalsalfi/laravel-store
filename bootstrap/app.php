<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => \App\User\Http\Middleware\Bouncer::class,
            'admin_locale' => \App\Admin\Http\Middleware\Locale::class,
            'shop_locale' => \App\Shop\Http\Middleware\Locale::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\NotFoundHttpException $e, \Illuminate\Http\Request $request) {
            if (strpos($request->path(), 'cache/') === 0) {
                return response('LARAVEL_404: Path requested was [' . $request->path() . ']', 404);
            }
        });
    })->create();
