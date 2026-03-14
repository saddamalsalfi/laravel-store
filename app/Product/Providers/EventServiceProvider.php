<?php

namespace App\Product\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event handler mappings for the application.
     *
     * @var array
     */
    protected $listen = [
        'catalog.product.create.after' => [
            'App\Product\Listeners\Product@afterCreate',
        ],
        'catalog.product.update.after' => [
            'App\Product\Listeners\Product@afterUpdate',
        ],
        'catalog.product.delete.before' => [
            'App\Product\Listeners\Product@beforeDelete',
        ],
        'checkout.order.save.after' => [
            'App\Product\Listeners\Order@afterCancelOrCreate',
        ],
        'sales.order.cancel.after' => [
            'App\Product\Listeners\Order@afterCancelOrCreate',
        ],
        'sales.refund.save.after' => [
            'App\Product\Listeners\Refund@afterCreate',
        ],
    ];
}
