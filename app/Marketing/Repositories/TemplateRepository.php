<?php

namespace App\Marketing\Repositories;

use App\Core\Eloquent\Repository;

class TemplateRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return 'App\Marketing\Contracts\Template';
    }
}
