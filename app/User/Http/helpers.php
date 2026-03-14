<?php

use App\User\Facades\Bouncer as BouncerFacade;

if (! function_exists('bouncer')) {
    /**
     * Bouncer helper.
     *
     * @return \App\User\Bouncer
     */
    function bouncer()
    {
        return BouncerFacade::getFacadeRoot();
    }
}
