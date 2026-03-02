<?php

namespace App\Exceptions;

use DomainException;
use Throwable;

class BaseDomainException extends DomainException
{
    public function __construct(
        string              $message,
        public readonly int $statusCode = 422,
        ?Throwable          $previous = null,
    )
    {
        parent::__construct($message, $statusCode, $previous);
    }
}
