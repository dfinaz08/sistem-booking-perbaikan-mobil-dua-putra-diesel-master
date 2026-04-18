<?php

namespace App\Enums;

use App\Traits\HasLabel;
use App\Traits\HasOptions;

enum PembayaranTipe: string
{
    use HasLabel, HasOptions;

    case Inspeksi = 'inspeksi';
    case InspeksiDanPerbaikan = 'inspeksi_dan_perbaikan';
}
