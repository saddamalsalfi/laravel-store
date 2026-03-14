<?php

use App\Payment\Facades\Payment;

if (! function_exists('payment')) {
    /**
     * Payment helper.
     *
     * @return \App\Payment\Payment
     */
    function payment()
    {
        return Payment::getFacadeRoot();
    }
}
