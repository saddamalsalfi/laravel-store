<?php

namespace App\Tax\Repositories;

use App\Core\Eloquent\Repository;

class TaxRateRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return 'App\Tax\Contracts\TaxRate';
    }
}
