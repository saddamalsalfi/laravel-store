<?php

namespace App\Customer\Repositories;

use App\Core\Eloquent\Repository;

class CustomerGroupRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return 'App\Customer\Contracts\CustomerGroup';
    }
}
