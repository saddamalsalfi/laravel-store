<?php

namespace App\Checkout\Providers;

use App\Core\Providers\CoreModuleServiceProvider;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Models.
     *
     * @var array
     */
    protected $models = [
        \App\Checkout\Models\Cart::class,
        \App\Checkout\Models\CartAddress::class,
        \App\Checkout\Models\CartItem::class,
        \App\Checkout\Models\CartPayment::class,
        \App\Checkout\Models\CartShippingRate::class,
    ];
}
