<?php

namespace App\Tax\Providers;

use App\Core\Providers\CoreModuleServiceProvider;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Models.
     *
     * @var array
     */
    protected $models = [
        \App\Tax\Models\TaxCategory::class,
        \App\Tax\Models\TaxMap::class,
        \App\Tax\Models\TaxRate::class,
    ];
}
