<?php

namespace App\Checkout\Repositories;

use App\Core\Eloquent\Repository;

class CartAddressRepository extends Repository
{
    /**
     * Specify Model class name
     */
    public function model(): string
    {
        return 'App\Checkout\Contracts\CartAddress';
    }
}
