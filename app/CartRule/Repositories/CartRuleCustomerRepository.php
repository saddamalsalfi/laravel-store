<?php

namespace App\CartRule\Repositories;

use App\Core\Eloquent\Repository;

class CartRuleCustomerRepository extends Repository
{
    /**
     * Specify Model class name
     */
    public function model(): string
    {
        return 'App\CartRule\Contracts\CartRuleCustomer';
    }
}
