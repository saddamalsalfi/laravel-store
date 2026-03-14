<?php

namespace App\BookingProduct\Providers;

use App\Core\Providers\CoreModuleServiceProvider;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Models.
     *
     * @var array
     */
    protected $models = [
        \App\BookingProduct\Models\BookingProduct::class,
        \App\BookingProduct\Models\BookingProductDefaultSlot::class,
        \App\BookingProduct\Models\BookingProductAppointmentSlot::class,
        \App\BookingProduct\Models\BookingProductEventTicket::class,
        \App\BookingProduct\Models\BookingProductEventTicketTranslation::class,
        \App\BookingProduct\Models\BookingProductRentalSlot::class,
        \App\BookingProduct\Models\BookingProductTableSlot::class,
        \App\BookingProduct\Models\Booking::class,
    ];
}
