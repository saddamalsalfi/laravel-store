<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__ . '/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__ . '/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
/** @var Application $app */
// Bootstrap Laravel
$app = require_once __DIR__ . '/../bootstrap/app.php';

// Capture Request and Boot Kernel
$request = Request::capture();
$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle($request);

// IMAGE CACHE REQUEST INTERCEPTOR (Bypassing Router but keeping Kernel)
if (strpos($_SERVER['REQUEST_URI'] ?? '', '/cache/') === 0 && $response->getStatusCode() === 404) {
    preg_match('#^/cache/(small|medium|large)/(.*)$#', parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), $matches);
    if (!empty($matches)) {
        try {
            $controller = $app->make(\App\Http\Controllers\ImageCacheController::class);
            $imgResponse = $controller->handle($request, $matches[1], $matches[2]);
            if ($imgResponse instanceof \Symfony\Component\HttpFoundation\Response) {
                $imgResponse->send();
            } else {
                echo $imgResponse;
            }
            $kernel->terminate($request, $imgResponse);
            exit;
        } catch (\Exception $e) {
            header("HTTP/1.0 500 Internal Server Error");
            echo "Image Cache Processing Error: " . $e->getMessage();
            exit;
        }
    }
}

$response->send();
$kernel->terminate($request, $response);
