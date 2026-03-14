<?php

namespace App\Product\Repositories;

use App\Core\Eloquent\Repository;

class ProductPriceIndexRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return 'App\Product\Contracts\ProductPriceIndex';
    }
}
