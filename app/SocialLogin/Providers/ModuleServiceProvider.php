<?php

namespace App\SocialLogin\Providers;

use App\Core\Providers\CoreModuleServiceProvider;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Models.
     *
     * @var array
     */
    protected $models = [
        \App\SocialLogin\Models\CustomerSocialAccount::class,
    ];
}
