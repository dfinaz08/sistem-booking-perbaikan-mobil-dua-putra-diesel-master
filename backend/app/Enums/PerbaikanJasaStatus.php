<?php

namespace App\Enums;

use App\Traits\HasLabel;
use App\Traits\HasOptions;
use Filament\Support\Colors\Color;

enum PerbaikanJasaStatus: string
{
    use HasLabel, HasOptions;

    case DalamAntrian = 'dalam_antrian';
    case Dikerjakan = 'dikerjakan';
    case Selesai = 'selesai';

    public function color(): array
    {
        return match ($this) {
            self::DalamAntrian => Color::Stone,
            self::Dikerjakan => Color::Sky,
            self::Selesai => Color::Emerald,
        };
    }
}
