<?php

namespace App\Core\Facades;

use Illuminate\Support\Facades\Facade;
use App\Core\SystemConfig as BaseSystemConfig;

class SystemConfig extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return BaseSystemConfig::class;
    }
}
