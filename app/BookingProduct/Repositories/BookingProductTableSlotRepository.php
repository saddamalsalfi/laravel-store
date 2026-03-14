<?php

namespace App\BookingProduct\Repositories;

use App\BookingProduct\Contracts\BookingProductTableSlot;
use App\Core\Eloquent\Repository;

class BookingProductTableSlotRepository extends Repository
{
    /**
     * Specify Model class name
     */
    public function model(): string
    {
        return BookingProductTableSlot::class;
    }
}
