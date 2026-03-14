<?php

namespace App\Product\Repositories;

class ProductImageRepository extends ProductMediaRepository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return 'App\Product\Contracts\ProductImage';
    }
}
