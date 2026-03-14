<?php

namespace App\DataTransfer\Repositories;

use App\Core\Eloquent\Repository;
use App\DataTransfer\Contracts\Import;

class ImportRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return Import::class;
    }
}
