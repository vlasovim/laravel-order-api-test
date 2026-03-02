<?php

namespace App\DTO;

use App\Enums\OrderStatus;

readonly class UpdateOrderStatusDTO
{
    public function __construct(
        public OrderStatus $status,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            status: OrderStatus::from($data['status']),
        );
    }
}
