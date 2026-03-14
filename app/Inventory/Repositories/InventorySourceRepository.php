<?php

namespace App\Inventory\Repositories;

use App\Core\Eloquent\Repository;

class InventorySourceRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return 'App\Inventory\Contracts\InventorySource';
    }
}
