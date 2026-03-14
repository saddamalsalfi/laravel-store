<?php

namespace App\CMS\Providers;

use App\Core\Providers\CoreModuleServiceProvider;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Models.
     *
     * @var array
     */
    protected $models = [
        \App\CMS\Models\Page::class,
        \App\CMS\Models\PageTranslation::class,
    ];
}
