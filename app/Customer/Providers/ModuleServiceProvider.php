<?php

namespace App\Customer\Providers;

use App\Core\Providers\CoreModuleServiceProvider;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Models.
     *
     * @var array
     */
    protected $models = [
        \App\Customer\Models\CompareItem::class,
        \App\Customer\Models\Customer::class,
        \App\Customer\Models\CustomerAddress::class,
        \App\Customer\Models\CustomerGroup::class,
        \App\Customer\Models\CustomerNote::class,
        \App\Customer\Models\Wishlist::class,
    ];
}
