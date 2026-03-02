<?php

namespace App\Exceptions;

use App\Enums\OrderStatus;

class InvalidTransitionException extends BaseDomainException
{
    public function __construct(
        public readonly OrderStatus $from,
        public readonly OrderStatus $to,
    )
    {
        parent::__construct(
            "Cannot transition order status from '{$from->value}' to '{$to->value}'."
        );
    }
}
