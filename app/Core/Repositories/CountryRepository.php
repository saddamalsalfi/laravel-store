<?php

namespace App\Core\Repositories;

use App\Core\Eloquent\Repository;

class CountryRepository extends Repository
{
    /**
     * Specify Model class name
     */
    public function model(): string
    {
        return 'App\Core\Contracts\Country';
    }
}
