<?php

namespace App\BookingProduct\Repositories;

use App\BookingProduct\Contracts\BookingProductRentalSlot;
use App\Core\Eloquent\Repository;

class BookingProductRentalSlotRepository extends Repository
{
    /**
     * Specify Model class name
     */
    public function model(): string
    {
        return BookingProductRentalSlot::class;
    }
}
