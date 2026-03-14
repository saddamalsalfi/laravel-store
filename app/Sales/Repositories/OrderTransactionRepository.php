<?php

namespace App\Sales\Repositories;

use App\Core\Eloquent\Repository;
use App\Sales\Contracts\OrderTransaction;

class OrderTransactionRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return OrderTransaction::class;
    }
}
