<?php

namespace App\Enums;

use App\Traits\HasLabel;
use App\Traits\HasOptions;

enum PelangganStatus: string
{
    use HasLabel, HasOptions;
}
