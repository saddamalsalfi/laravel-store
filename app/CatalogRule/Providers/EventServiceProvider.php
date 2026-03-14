<?php

namespace App\CatalogRule\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event handler mappings for the application.
     *
     * @var array
     */
    protected $listen = [
        'promotions.catalog_rule.create.after' => [
            'App\CatalogRule\Listeners\CatalogRule@afterUpdateCreate',
        ],

        'promotions.catalog_rule.update.after' => [
            'App\CatalogRule\Listeners\CatalogRule@afterUpdateCreate',
        ],

        'promotions.catalog_rule.update.before' => [
            'App\CatalogRule\Listeners\CatalogRule@beforeUpdate',
        ],

        'promotions.catalog_rule.delete.before' => [
            'App\CatalogRule\Listeners\CatalogRule@beforeDelete',
        ],

        'catalog.product.update.after' => [
            'App\CatalogRule\Listeners\Product@afterUpdate',
        ],
    ];
}
