<?php

namespace App\Enums;

use App\Traits\HasLabel;
use App\Traits\HasOptions;

enum UserPeran: string
{
    use HasLabel;
    use HasLabel, HasOptions;

    case Admin = 'admin';
    case Pelanggan = 'pelanggan';
}
