<?php

namespace App\Customer\Repositories;

use App\Core\Eloquent\Repository;

class CustomerNoteRepository extends Repository
{
    /**
     * Specify Model class name
     */
    public function model(): string
    {
        return 'App\Customer\Contracts\CustomerNote';
    }
}
