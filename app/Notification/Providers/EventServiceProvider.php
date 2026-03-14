<?php

namespace App\Notification\Providers;

use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        Event::listen('checkout.order.save.after', 'App\Notification\Listeners\Order@createOrder');

        Event::listen('sales.order.update-status.after', 'App\Notification\Listeners\Order@updateOrder');
    }
}
