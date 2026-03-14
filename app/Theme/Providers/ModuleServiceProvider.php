<?php

namespace App\Theme\Providers;

use App\Core\Providers\CoreModuleServiceProvider;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Define the models
     *
     * @var array
     */
    protected $models = [
        \App\Theme\Models\ThemeCustomization::class,
        \App\Theme\Models\ThemeCustomizationTranslation::class,
    ];
}
