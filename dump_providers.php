<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$providers = array_keys($app->getLoadedProviders());
foreach ($providers as $p) {
    if (strpos($p, 'App\\') === 0 || strpos($p, 'Konekt') === 0) {
        echo $p . "\n";
    }
}
