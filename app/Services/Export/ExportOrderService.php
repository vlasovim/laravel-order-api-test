<?php

namespace App\Services\Export;

use App\DTO\ExportOrderDataDTO;
use App\Enums\OrderExportStatus;
use App\Exceptions\ExportFailedException;
use App\Models\Order;
use App\Models\OrderExport;

readonly class ExportOrderService
{
    public function __construct(
        private ExportOrderApiClient $client,
    )
    {
    }

    public function export(Order $order): void
    {
        $export = $this->resolveExport($order);
        $export->increment('attempts');

        $payload = ExportOrderDataDTO::fromOrder($order)->toArray();
        $success = $this->client->send($payload);

        if (!$success) {
            $export->update(['status' => OrderExportStatus::Failed]);

            throw new ExportFailedException(
                "Export failed for order #{$export->order_id}."
            );
        }

        $export->update([
            'status'      => OrderExportStatus::Success,
            'exported_at' => now()
        ]);
    }

    private function resolveExport(Order $order): OrderExport
    {
        return OrderExport::firstOrCreate(
            ['order_id' => $order->id],
            [
                'status'       => OrderExportStatus::Pending,
                'external_url' => $this->client->url,
            ]
        );
    }
}
