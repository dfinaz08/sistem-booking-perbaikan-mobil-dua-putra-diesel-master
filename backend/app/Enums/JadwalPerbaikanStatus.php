<?php

namespace App\Enums;

use App\Traits\HasLabel;
use App\Traits\HasOptions;
use Filament\Support\Colors\Color;

enum JadwalPerbaikanStatus: string
{
    use HasLabel, HasOptions;

    case MenungguKonfirmasiPerbaikan = 'menunggu_konfirmasi_perbaikan';
    case MelanjutkanPerbaikan = 'melanjutkan_perbaikan';
    case TidakMelanjutkanPerbaikan = 'tidak_melanjutkan_perbaikan';
    case DalamPerbaikan = 'dalam_perbaikan';
    case MenungguPembayaran = 'menunggu_pembayaran';
    case Selesai = 'selesai';

    public function color(): array
    {
        return match ($this) {
            self::MenungguKonfirmasiPerbaikan => Color::Stone,
            self::MelanjutkanPerbaikan => Color::Amber,
            self::TidakMelanjutkanPerbaikan => Color::Rose,
            self::DalamPerbaikan => Color::Sky,
            self::MenungguPembayaran => Color::Yellow,
            self::Selesai => Color::Emerald,
        };
    }
}
