<?php

namespace App\CatalogRule\Repositories;

use App\Core\Eloquent\Repository;

class CatalogRuleProductRepository extends Repository
{
    /**
     * Specify Model class name
     */
    public function model(): string
    {
        return 'App\CatalogRule\Contracts\CatalogRuleProduct';
    }
}
