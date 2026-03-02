<?php

namespace App\DTO;

use App\Models\Order;

readonly class ExportOrderDataDTO
{
    public function __construct(
        public int     $orderId,
        public string  $customer,
        public string  $status,
        public float   $totalAmount,
        public ?string $confirmedAt,
    ) {}

    public static function fromOrder(Order $order): self
    {
        return new self(
            orderId:     $order->id,
            customer:    $order->customer?->name,
            status:      $order->status?->value,
            totalAmount: $order->total_amount,
            confirmedAt: $order->confirmed_at,
        );
    }

    public function toArray(): array
    {
        return [
            'order_id'     => $this->orderId,
            'customer'     => $this->customer,
            'status'       => $this->status,
            'total_amount' => $this->totalAmount,
            'confirmed_at' => $this->confirmedAt,
        ];
    }
}
