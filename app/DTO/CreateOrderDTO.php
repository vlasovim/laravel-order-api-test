<?php

namespace App\DTO;

readonly class CreateOrderDTO
{
    /**
     * @param OrderItemDTO[] $items
     */
    public function __construct(
        public int   $customerId,
        public array $items,
    )
    {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            customerId: $data['customer_id'],
            items: array_map(
                fn(array $item) => OrderItemDTO::fromArray($item),
                $data['items']
            ),
        );
    }
}
