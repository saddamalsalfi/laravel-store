<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$request = Illuminate\Http\Request::create('/', 'GET');
$response = $kernel->handle($request);

echo "Status: " . $response->getStatusCode() . "\n";
if ($response->getStatusCode() >= 400 && method_exists($response, 'exception') && $response->exception) {
    echo "Exception: " . $response->exception->getMessage() . "\n";
    echo $response->exception->getTraceAsString() . "\n";
} else {
    echo substr($response->getContent(), 0, 500);
}
