<?php

namespace App\Enums;

enum OrderStatus: int
{
    case New        = 1;
    case Confirmed  = 2;
    case Processing = 3;
    case Shipped    = 4;
    case Completed  = 5;
    case Cancelled  = 6;

    public function allowedTransitions(): array
    {
        return match ($this) {
            self::New        => [self::Confirmed, self::Cancelled],
            self::Confirmed  => [self::Processing, self::Cancelled],
            self::Processing => [self::Shipped],
            self::Shipped    => [self::Completed],
            self::Completed,
            self::Cancelled  => [],
        };
    }

    public function canTransitionTo(self $next): bool
    {
        return in_array($next, $this->allowedTransitions(), strict: true);
    }

    public function timestampField(): ?string
    {
        return match ($this) {
            self::Confirmed => 'confirmed_at',
            self::Shipped   => 'shipped_at',
            default         => null,
        };
    }
}
