<?php

namespace App\Marketing\Repositories;

use App\Core\Eloquent\Repository;

class EventRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return 'App\Marketing\Contracts\Event';
    }
}
