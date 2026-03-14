<?php

use Illuminate\Support\Facades\Route;

Route::get('cache/{template}/{path}', [\App\Http\Controllers\ImageCacheController::class, 'handle'])
    ->where('path', '.*')
    ->name('imagecache');

Route::get("/test-cache", function () {
    try {
        return app(App\Http\Controllers\ImageCacheController::class)->handle(request(), "small", "product/2/MYKgwALVkgNVGoB8pJgibowGyW2DfdwfXTzs8enC.webp");
    } catch (\Exception $e) {
        return $e->getMessage();
    }
});

