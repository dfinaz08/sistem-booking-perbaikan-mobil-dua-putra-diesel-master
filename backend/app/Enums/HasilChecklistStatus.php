<?php

namespace App\Enums;

use App\Traits\HasLabel;
use App\Traits\HasOptions;
use Filament\Support\Colors\Color;

enum HasilChecklistStatus: string
{
    use HasLabel, HasOptions;

    case Baik = 'baik';
    case PerluPerbaikan = 'perlu_perbaikan';
    case TidakDiperiksa = 'tidak_diperiksa';

    public function color(): array
    {
        return match ($this) {
            self::Baik => Color::Emerald,
            self::PerluPerbaikan => Color::Amber,
            self::TidakDiperiksa => Color::Stone,
        };
    }
}
