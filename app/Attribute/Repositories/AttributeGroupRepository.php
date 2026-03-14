<?php

namespace App\Attribute\Repositories;

use App\Core\Eloquent\Repository;

class AttributeGroupRepository extends Repository
{
    /**
     * Specify Model class name
     */
    public function model(): string
    {
        return 'App\Attribute\Contracts\AttributeGroup';
    }
}
