<?php

namespace App\CartRule\Repositories;

use App\Core\Eloquent\Repository;

class CartRuleCouponUsageRepository extends Repository
{
    /**
     * Specify Model class name
     */
    public function model(): string
    {
        return 'App\CartRule\Contracts\CartRuleCouponUsage';
    }
}
