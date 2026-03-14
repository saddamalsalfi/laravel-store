<?php

namespace App\Marketing\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event handler mappings for the application.
     *
     * @var array
     */
    protected $listen = [
        /**
         * Product Events
         */
        'catalog.product.update.before' => [
            'App\Marketing\Listeners\Product@beforeUpdate',
        ],

        'catalog.product.delete.before' => [
            'App\Marketing\Listeners\Product@beforeDelete',
        ],

        /**
         * Category Events
         */
        'catalog.category.create.after' => [
            'App\Marketing\Listeners\Category@afterCreate',
        ],

        'catalog.category.update.before' => [
            'App\Marketing\Listeners\Category@beforeUpdate',
        ],

        'catalog.category.delete.before' => [
            'App\Marketing\Listeners\Category@beforeDelete',
        ],

        /**
         * CMS Page Events
         */
        'cms.page.create.after' => [
            'App\Marketing\Listeners\Page@afterCreate',
        ],

        'cms.page.update.before' => [
            'App\Marketing\Listeners\Page@beforeUpdate',
        ],

        'cms.page.delete.before' => [
            'App\Marketing\Listeners\Page@beforeDelete',
        ],
    ];
}
