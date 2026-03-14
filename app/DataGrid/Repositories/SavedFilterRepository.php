<?php

namespace App\DataGrid\Repositories;

use App\Core\Eloquent\Repository;
use App\DataGrid\Contracts\SavedFilter;

class SavedFilterRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return SavedFilter::class;
    }
}
