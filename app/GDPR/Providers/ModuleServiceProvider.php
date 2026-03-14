<?php

namespace App\GDPR\Providers;

use App\Core\Providers\CoreModuleServiceProvider;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Models.
     *
     * @var array
     */
    protected $models = [
        \App\GDPR\Models\GDPRDataRequest::class,
    ];
}
