<?php

namespace App\DataTransfer\Providers;

use App\Core\Providers\CoreModuleServiceProvider;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Models.
     *
     * @var array
     */
    protected $models = [
        \App\DataTransfer\Models\Import::class,
        \App\DataTransfer\Models\ImportBatch::class,
    ];
}
