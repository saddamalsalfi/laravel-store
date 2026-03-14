<?php

namespace App\Core\Repositories;

use App\Core\Eloquent\Repository;

class VisitRepository extends Repository
{
    /**
     * Specify Model class name
     */
    public function model(): string
    {
        return 'App\Core\Contracts\Visit';
    }
}
