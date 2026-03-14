<?php

namespace App\BookingProduct\Repositories;

use App\BookingProduct\Contracts\BookingProductDefaultSlot;
use App\Core\Eloquent\Repository;

class BookingProductDefaultSlotRepository extends Repository
{
    /**
     * Specify Model class name
     */
    public function model(): string
    {
        return BookingProductDefaultSlot::class;
    }
}
