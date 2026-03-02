<?php

namespace App\Exceptions;

use App\Models\Product;
use Illuminate\Validation\ValidationException;

class InsufficientStockException extends BaseDomainException
{
    public function __construct(
        public readonly Product $product,
        public readonly int     $requested,
    )
    {
        parent::__construct(
            "Insufficient stock for product {$product->name}. "
            . "Available: {$product->stock_quantity}, requested: {$requested}."
        );
    }
}
