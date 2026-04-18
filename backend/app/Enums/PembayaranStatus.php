<?php

namespace App\Enums;

use App\Traits\HasLabel;
use App\Traits\HasOptions;

enum PembayaranStatus: string
{
    use HasLabel, HasOptions;

    case Pending = 'pending';
    case Success = 'success';
    case Failed = 'failed';
    case Expired = 'expired';
    case Cancelled = 'cancelled';
}
