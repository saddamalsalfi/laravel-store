<?php

namespace App\Product\Repositories;

use App\Core\Eloquent\Repository;

class ProductFlatRepository extends Repository
{
    /**
     * Specify model.
     */
    public function model(): string
    {
        return 'App\Product\Contracts\ProductFlat';
    }
}
