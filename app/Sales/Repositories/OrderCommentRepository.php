<?php

namespace App\Sales\Repositories;

use App\Core\Eloquent\Repository;

class OrderCommentRepository extends Repository
{
    /**
     * Specify Model class name
     */
    public function model(): string
    {
        return 'App\Sales\Contracts\OrderComment';
    }
}
