<?php

return [

    /**
     * The path of the convention file.
     */
    'convention' => App\Core\CoreConvention::class,

    /**
     * Example:
     *
     * VendorA\ModuleX\Providers\ModuleServiceProvider::class,
     * VendorB\ModuleY\Providers\ModuleServiceProvider::class,
     */
    'modules' => [
        \App\Admin\Providers\ModuleServiceProvider::class,
        \App\Attribute\Providers\ModuleServiceProvider::class,
        \App\BookingProduct\Providers\ModuleServiceProvider::class,
        \App\CMS\Providers\ModuleServiceProvider::class,
        \App\CartRule\Providers\ModuleServiceProvider::class,
        \App\CatalogRule\Providers\ModuleServiceProvider::class,
        \App\Category\Providers\ModuleServiceProvider::class,
        \App\Checkout\Providers\ModuleServiceProvider::class,
        \App\Core\Providers\ModuleServiceProvider::class,
        \App\Customer\Providers\ModuleServiceProvider::class,
        \App\DataGrid\Providers\ModuleServiceProvider::class,
        \App\DataTransfer\Providers\ModuleServiceProvider::class,
        \App\GDPR\Providers\ModuleServiceProvider::class,
        \App\Inventory\Providers\ModuleServiceProvider::class,
        \App\Marketing\Providers\ModuleServiceProvider::class,
        \App\Notification\Providers\ModuleServiceProvider::class,
        \App\Payment\Providers\ModuleServiceProvider::class,
        \App\Paypal\Providers\ModuleServiceProvider::class,
        \App\Product\Providers\ModuleServiceProvider::class,
        \App\Rule\Providers\ModuleServiceProvider::class,
        \App\Sales\Providers\ModuleServiceProvider::class,
        \App\Shipping\Providers\ModuleServiceProvider::class,
        \App\Shop\Providers\ModuleServiceProvider::class,
        \App\Sitemap\Providers\ModuleServiceProvider::class,
        \App\SocialLogin\Providers\ModuleServiceProvider::class,
        \App\Tax\Providers\ModuleServiceProvider::class,
        \App\Theme\Providers\ModuleServiceProvider::class,
        \App\User\Providers\ModuleServiceProvider::class,
    ],

];
