<?php

namespace App\Sitemap\Providers;

use App\Core\Providers\CoreModuleServiceProvider;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Models.
     *
     * @var array
     */
    protected $models = [
        \App\Sitemap\Models\Sitemap::class,
    ];
}
