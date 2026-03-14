<?php

use Illuminate\Support\Facades\Route;

$localePattern = '[a-zA-Z]{2}(?:-[A-Za-z]{2})?';

$registerShopRoutes = function () {
    /**
     * Customer routes. All routes related to customer
     * in storefront will be placed here.
     */
    require __DIR__ . '/shop_customer-routes.php';

    /**
     * Checkout routes. All routes related to checkout like
     * cart, coupons, etc will be placed here.
     */
    require __DIR__ . '/shop_checkout-routes.php';

    /**
     * Store front routes.
     *
     * Keep this registration last because it contains the
     * product/category catch-all route.
     */
    require __DIR__ . '/shop_store-front-routes.php';
};

/**
 * Secondary locale routes (with prefix like /en).
 */
Route::middleware('shop_locale')
    ->prefix('{localeCode}')
    ->where(['localeCode' => $localePattern])
    ->as('localized.')
    ->group($registerShopRoutes);

/**
 * Default locale routes (no prefix).
 */
Route::middleware('shop_locale')->group($registerShopRoutes);
