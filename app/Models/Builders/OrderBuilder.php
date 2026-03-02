<?php

namespace App\Models\Builders;

use Illuminate\Database\Eloquent\Builder;

class OrderBuilder extends Builder
{
    public function byStatus(int $status): self
    {
        return $this->where('status', $status);
    }

    public function byCustomer(int $customerId): self
    {
        return $this->where('customer_id', $customerId);
    }

    public function inDateRange(?string $from, ?string $to): self
    {
        return $this
            ->when($from, fn($q) => $q->whereDate('created_at', '>=', $from))
            ->when($to, fn($q) => $q->whereDate('created_at', '<=', $to));
    }
}
