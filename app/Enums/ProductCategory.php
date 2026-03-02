<?php

namespace App\Enums;

enum ProductCategory: int
{
    case Engine       = 1;
    case Brakes       = 2;
    case Suspension   = 3;
    case Electrical   = 4;
    case Body         = 5;
    case Interior     = 6;
    case Transmission = 7;
    case Exhaust      = 8;
}
