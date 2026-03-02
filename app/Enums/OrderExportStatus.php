<?php

namespace App\Enums;

enum OrderExportStatus: int
{
    case Pending = 1;
    case Success = 2;
    case Failed  = 3;
}
