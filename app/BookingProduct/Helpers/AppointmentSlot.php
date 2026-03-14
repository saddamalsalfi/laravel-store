<?php

namespace App\BookingProduct\Helpers;

class AppointmentSlot extends Booking
{
    /**
     * @param  \App\BookingProduct\Contracts\BookingProduct  $bookingProduct
     */
    public function haveSufficientQuantity(int $qty, $bookingProduct): bool
    {
        return true;
    }
}
