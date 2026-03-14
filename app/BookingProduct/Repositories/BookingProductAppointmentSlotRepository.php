<?php

namespace App\BookingProduct\Repositories;

use App\BookingProduct\Contracts\BookingProductAppointmentSlot;
use App\Core\Eloquent\Repository;

class BookingProductAppointmentSlotRepository extends Repository
{
    /**
     * Specify Model class name
     */
    public function model(): string
    {
        return BookingProductAppointmentSlot::class;
    }
}
