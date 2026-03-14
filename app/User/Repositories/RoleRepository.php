<?php

namespace App\User\Repositories;

use App\Core\Eloquent\Repository;

class RoleRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return 'App\User\Contracts\Role';
    }
}
