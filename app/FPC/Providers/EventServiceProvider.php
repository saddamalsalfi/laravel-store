<?php

namespace App\FPC\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event handler mappings for the application.
     *
     * @var array
     */
    protected $listen = [
        'catalog.product.update.after' => [
            'App\FPC\Listeners\Product@afterUpdate',
        ],

        'catalog.product.delete.before' => [
            'App\FPC\Listeners\Product@beforeDelete',
        ],

        'catalog.category.update.after' => [
            'App\FPC\Listeners\Category@afterUpdate',
        ],

        'catalog.category.delete.before' => [
            'App\FPC\Listeners\Category@beforeDelete',
        ],

        'customer.review.update.after' => [
            'App\FPC\Listeners\Review@afterUpdate',
        ],

        'customer.review.create.after' => [
            'App\FPC\Listeners\Review@afterCreate',
        ],

        'customer.review.delete.before' => [
            'App\FPC\Listeners\Review@beforeDelete',
        ],

        'checkout.order.save.after' => [
            'App\FPC\Listeners\Order@afterCancelOrCreate',
        ],

        'sales.order.cancel.after' => [
            'App\FPC\Listeners\Order@afterCancelOrCreate',
        ],

        'sales.refund.save.after' => [
            'App\FPC\Listeners\Refund@afterCreate',
        ],

        'cms.page.update.after' => [
            'App\FPC\Listeners\Page@afterUpdate',
        ],

        'cms.page.delete.before' => [
            'App\FPC\Listeners\Page@beforeDelete',
        ],

        'theme_customization.create.after' => [
            'App\FPC\Listeners\ThemeCustomization@afterCreate',
        ],

        'theme_customization.update.after' => [
            'App\FPC\Listeners\ThemeCustomization@afterUpdate',
        ],

        'theme_customization.delete.before' => [
            'App\FPC\Listeners\ThemeCustomization@beforeDelete',
        ],

        'core.channel.update.after' => [
            'App\FPC\Listeners\Channel@afterUpdate',
        ],

        'core.configuration.save.after' => [
            'App\FPC\Listeners\CoreConfig@afterUpdate',
        ],

        'marketing.search_seo.url_rewrites.update.after' => [
            'App\FPC\Listeners\URLRewrite@afterUpdate',
        ],

        'marketing.search_seo.url_rewrites.delete.before' => [
            'App\FPC\Listeners\URLRewrite@beforeDelete',
        ],
    ];
}
