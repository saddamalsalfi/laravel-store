<?php

namespace App\Category\Providers;

use App\Core\Providers\CoreModuleServiceProvider;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Models.
     *
     * @var array
     */
    protected $models = [
        \App\Category\Models\Category::class,
        \App\Category\Models\CategoryTranslation::class,
    ];
}
