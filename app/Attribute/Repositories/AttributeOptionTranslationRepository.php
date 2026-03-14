<?php

namespace App\Attribute\Repositories;

use App\Core\Eloquent\Repository;

class AttributeOptionTranslationRepository extends Repository
{
    /**
     * Specify Model class name
     */
    public function model(): string
    {
        return 'App\Attribute\Contracts\AttributeOptionTranslation';
    }
}
