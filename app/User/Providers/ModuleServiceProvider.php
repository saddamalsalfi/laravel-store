<?php

namespace App\User\Providers;

use App\Core\Providers\CoreModuleServiceProvider;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Models.
     *
     * @var array
     */
    protected $models = [
        \App\User\Models\Admin::class,
        \App\User\Models\Role::class,
    ];
}
