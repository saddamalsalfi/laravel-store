<?php

use Illuminate\Support\Facades\Route;
use App\Shop\Http\Controllers\BookingProductController;
use App\Shop\Http\Controllers\CompareController;
use App\Shop\Http\Controllers\HomeController;
use App\Shop\Http\Controllers\PageController;
use App\Shop\Http\Controllers\ProductController;
use App\Shop\Http\Controllers\ProductsCategoriesProxyController;
use App\Shop\Http\Controllers\SearchController;
use App\Shop\Http\Controllers\SitemapController as ShopSitemapController;
use App\Shop\Http\Controllers\SubscriptionController;

try {
    $allLocaleCodes = \Illuminate\Support\Facades\Schema::hasTable('locales')
        ? \Illuminate\Support\Facades\DB::table('locales')
            ->pluck('code')
            ->filter()
            ->unique()
            ->values()
            ->all()
        : [];
} catch (\Throwable) {
    $allLocaleCodes = [];
}

$localeAlternation = implode('|', array_map(
    static fn ($code) => preg_quote((string) $code, '/'),
    $allLocaleCodes
));

$nonLocaleSlugPattern = $localeAlternation
    ? '^(?!(?:'.$localeAlternation.')$).+'
    : '.+';

$lsCacheMiddlewares = ['lscache:max-age=600;public', 'lstags:public:shop'];

/**
 * CMS pages.
 */
Route::get('page/{slug}', [PageController::class, 'view'])
    ->name('shop.cms.page')
    ->middleware(array_merge(['cache.response'], $lsCacheMiddlewares));

/**
 * Image Cache route (Dynamically resizes images).
 * Placed here to prevent being overridden by the fallback route below.
 */
Route::get('cache/{template}/{path}', [\App\Http\Controllers\ImageCacheController::class, 'handle'])
    ->where('path', '.*')
    ->name('imagecache');

/**
 * Store front home.
 */
Route::get('/', [HomeController::class, 'index'])
    ->name('shop.home.index')
    ->middleware(array_merge(['cache.response'], $lsCacheMiddlewares));

Route::get('contact-us', [HomeController::class, 'contactUs'])
    ->name('shop.home.contact_us')
    ->middleware(array_merge(['cache.response'], $lsCacheMiddlewares));

Route::post('contact-us/send-mail', [HomeController::class, 'sendContactUsMail'])
    ->name('shop.home.contact_us.send_mail')
    ->middleware('cache.response');

/**
 * Store front search.
 */
Route::get('search', [SearchController::class, 'index'])
    ->name('shop.search.index')
    ->middleware(array_merge(['cache.response'], $lsCacheMiddlewares));

/**
 * Public sitemap endpoint.
 */
Route::get('sitemap.xml', [ShopSitemapController::class, 'index'])
    ->name('shop.sitemap.index')
    ->middleware(array_merge(['cache.response'], $lsCacheMiddlewares));

Route::get('sitemap-files/{path}', [ShopSitemapController::class, 'file'])
    ->where('path', '.*')
    ->name('shop.sitemap.file')
    ->middleware(array_merge(['cache.response'], $lsCacheMiddlewares));

Route::post('search/upload', [SearchController::class, 'upload'])->name('shop.search.upload');

/**
 * Subscription routes.
 */
Route::controller(SubscriptionController::class)->group(function () {
    Route::post('subscription', 'store')->name('shop.subscription.store');

    Route::get('subscription/{token}', 'destroy')->name('shop.subscription.destroy');
});

/**
 * Compare products
 */
Route::get('compare', [CompareController::class, 'index'])
    ->name('shop.compare.index')
    ->middleware(array_merge(['cache.response'], $lsCacheMiddlewares));

/**
 * Downloadable products
 */
Route::controller(ProductController::class)->group(function () {
    Route::get('downloadable/download-sample/{type}/{id}', 'downloadSample')->name('shop.downloadable.download_sample');

    Route::get('product/{id}/{attribute_id}', 'download')->name('shop.product.file.download');
});

/**
 * Booking products
 */
Route::get('booking-slots/{id}', [BookingProductController::class, 'index'])
    ->name('shop.booking-product.slots.index');

/**
 * Storefront product/category catch-all route.
 *
 * Note: We avoid Route::fallback here because with optional locale prefixes,
 * locale-only URLs such as /en can be swallowed before home resolution.
 */
Route::get('{fallbackPlaceholder}', [ProductsCategoriesProxyController::class, 'index'])
    ->where('fallbackPlaceholder', $nonLocaleSlugPattern)
    ->name('shop.product_or_category.index')
    ->middleware(array_merge(['cache.response'], $lsCacheMiddlewares));
