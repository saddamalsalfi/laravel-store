<?php

namespace App\Product\Repositories;

class ProductVideoRepository extends ProductMediaRepository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return 'App\Product\Contracts\ProductVideo';
    }
}
