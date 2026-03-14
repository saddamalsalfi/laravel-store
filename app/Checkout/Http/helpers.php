<?php

use App\Checkout\Facades\Cart;

if (! function_exists('cart')) {
    /**
     * Cart helper.
     *
     * @return \App\Checkout\Cart
     */
    function cart()
    {
        return Cart::getFacadeRoot();
    }
}
