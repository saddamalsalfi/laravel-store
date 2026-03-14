<?php

use Illuminate\Support\Facades\Route;
use App\Core\Http\Middleware\NoCacheMiddleware;

/**
 * Auth routes.
 */
require __DIR__ . '/admin_auth-routes.php';

Route::group(['middleware' => ['admin', 'admin_locale', NoCacheMiddleware::class], 'prefix' => config('app.admin_url')], function () {
    /**
     * Sales routes.
     */
    require __DIR__ . '/admin_sales-routes.php';

    /**
     * Catalog routes.
     */
    require __DIR__ . '/admin_catalog-routes.php';

    /**
     * Customers routes.
     */
    require __DIR__ . '/admin_customers-routes.php';

    /**
     * Marketing routes.
     */
    require __DIR__ . '/admin_marketing-routes.php';

    /**
     * CMS routes.
     */
    require __DIR__ . '/admin_cms-routes.php';

    /**
     * Reporting routes.
     */
    require __DIR__ . '/admin_reporting-routes.php';

    /**
     * Settings routes.
     */
    require __DIR__ . '/admin_settings-routes.php';

    /**
     * Configuration routes.
     */
    require __DIR__ . '/admin_configuration-routes.php';

    /**
     * Notification routes.
     */
    require __DIR__ . '/admin_notification-routes.php';

    /**
     * Remaining routes.
     */
    require __DIR__ . '/admin_rest-routes.php';
});
