<?php

namespace App\Enums;

use App\Traits\HasLabel;
use App\Traits\HasOptions;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;

enum BookingInspeksiStatus: string
{
    use HasLabel, HasOptions;

    case DalamAntrian = 'dalam_antrian';
    case DalamInspeksi = 'dalam_inspeksi';
    case SelesaiInspeksi = 'selesai_inspeksi';
    case Dibatalkan = 'dibatalkan';

    public function color(): array
    {
        return match ($this) {
            self::DalamAntrian => Color::Stone,
            self::DalamInspeksi => Color::Amber,
            self::SelesaiInspeksi => Color::Emerald,
            self::Dibatalkan => Color::Rose,
        };
    }

    public function icon(): Heroicon
    {
        return match ($this) {
            self::DalamAntrian => Heroicon::Clock,
            self::DalamInspeksi => Heroicon::ClipboardDocument,
            self::SelesaiInspeksi => Heroicon::ClipboardDocumentCheck,
            self::Dibatalkan => Heroicon::XCircle,
        };
    }

    public function hasBadge(): bool
    {
        return match ($this) {
            self::DalamAntrian, self::DalamInspeksi => true,
            default => false,
        };
    }
}
