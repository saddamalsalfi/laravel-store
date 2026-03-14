<?php

namespace App\Sales\Providers;

use App\Core\Providers\CoreModuleServiceProvider;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Models.
     *
     * @var array
     */
    protected $models = [
        \App\Sales\Models\DownloadableLinkPurchased::class,
        \App\Sales\Models\Invoice::class,
        \App\Sales\Models\InvoiceItem::class,
        \App\Sales\Models\Order::class,
        \App\Sales\Models\OrderAddress::class,
        \App\Sales\Models\OrderComment::class,
        \App\Sales\Models\OrderItem::class,
        \App\Sales\Models\OrderPayment::class,
        \App\Sales\Models\OrderTransaction::class,
        \App\Sales\Models\Refund::class,
        \App\Sales\Models\RefundItem::class,
        \App\Sales\Models\Shipment::class,
        \App\Sales\Models\ShipmentItem::class,
    ];
}
