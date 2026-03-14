<?php

namespace App\Attribute\Providers;

use App\Core\Providers\CoreModuleServiceProvider;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Models.
     *
     * @var array
     */
    protected $models = [
        \App\Attribute\Models\Attribute::class,
        \App\Attribute\Models\AttributeFamily::class,
        \App\Attribute\Models\AttributeGroup::class,
        \App\Attribute\Models\AttributeOption::class,
        \App\Attribute\Models\AttributeOptionTranslation::class,
        \App\Attribute\Models\AttributeTranslation::class,
    ];
}
