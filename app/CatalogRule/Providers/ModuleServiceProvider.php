<?php

namespace App\CatalogRule\Providers;

use App\Core\Providers\CoreModuleServiceProvider;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Models.
     *
     * @var array
     */
    protected $models = [
        \App\CatalogRule\Models\CatalogRule::class,
        \App\CatalogRule\Models\CatalogRuleProduct::class,
        \App\CatalogRule\Models\CatalogRuleProductPrice::class,
    ];
}
