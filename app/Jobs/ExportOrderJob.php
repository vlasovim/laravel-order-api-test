<?php

namespace App\Jobs;

use Throwable;
use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use App\Services\Export\ExportOrderService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class ExportOrderJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public function __construct(
        private readonly Order $order,
    ) {}

    public function handle(ExportOrderService $service): void
    {
        $service->export($this->order);
    }

    public function failed(?Throwable $e): void
    {
        Log::error("ExportOrderJob #{$this->order->id}: {$e->getMessage()}");
    }
}
