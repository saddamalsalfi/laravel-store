<?php

namespace App\Marketing\Repositories;

use App\Core\Eloquent\Repository;

class SearchTermRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return 'App\Marketing\Contracts\SearchTerm';
    }
}
