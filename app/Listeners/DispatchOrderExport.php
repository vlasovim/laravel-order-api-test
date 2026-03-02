<?php

namespace App\Listeners;

use App\Enums\OrderStatus;
use App\Events\OrderChanged;
use App\Jobs\ExportOrderJob;

class DispatchOrderExport
{
    public function handle(OrderChanged $event): void
    {
        if ($event->order->status === OrderStatus::Confirmed) {
            ExportOrderJob::dispatch($event->order);
        }
    }
}
