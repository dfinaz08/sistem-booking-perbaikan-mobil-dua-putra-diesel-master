<?php

namespace App\Enums;

use App\Traits\HasLabel;
use App\Traits\HasOptions;
use Filament\Support\Colors\Color;

enum MekanikStatusKerja: string
{
    use HasLabel, HasOptions;

    case Aktif = 'aktif';
    case Cuti = 'cuti';
    case Nonaktif = 'nonaktif';

    public function color(): array
    {
        return match ($this) {
            self::Aktif => Color::Emerald,
            self::Cuti => Color::Amber,
            self::Nonaktif => Color::Rose,
        };
    }
}
