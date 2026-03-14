<?php

namespace App\Checkout\Repositories;

use App\Core\Eloquent\Repository;

class CartRepository extends Repository
{
    /**
     * Specify Model class name
     */
    public function model(): string
    {
        return 'App\Checkout\Contracts\Cart';
    }
}
