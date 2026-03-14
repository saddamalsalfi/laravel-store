<?php

namespace App\Marketing\Providers;

use App\Core\Providers\CoreModuleServiceProvider;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Models.
     *
     * @var array
     */
    protected $models = [
        \App\Marketing\Models\Campaign::class,
        \App\Marketing\Models\Event::class,
        \App\Marketing\Models\SearchSynonym::class,
        \App\Marketing\Models\SearchTerm::class,
        \App\Marketing\Models\Template::class,
        \App\Marketing\Models\URLRewrite::class,
    ];
}
