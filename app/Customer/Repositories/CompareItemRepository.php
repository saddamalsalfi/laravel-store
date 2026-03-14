<?php

namespace App\Customer\Repositories;

use App\Core\Eloquent\Repository;
use App\Customer\Contracts\CompareItem;

class CompareItemRepository extends Repository
{
    /**
     * Specify Model class name
     */
    public function model(): string
    {
        return CompareItem::class;
    }
}
