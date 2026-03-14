<?php

namespace App\Tax\Repositories;

use App\Core\Eloquent\Repository;

class TaxMapRepository extends Repository
{
    /**
     * Specify Model class name
     */
    public function model(): string
    {
        return 'App\Tax\Contracts\TaxMap';
    }
}
