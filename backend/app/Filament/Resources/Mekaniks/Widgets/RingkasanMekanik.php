<?php

namespace App\Filament\Resources\Mekaniks\Widgets;

use App\Enums\MekanikStatusKerja;
use App\Models\Mekanik;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class RingkasanMekanik extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Mekanik', Mekanik::count()),
            Stat::make('Status Kerja Aktif', Mekanik::where('status_kerja', MekanikStatusKerja::Aktif)->count()),
            Stat::make('Status Kerja Cuti', Mekanik::where('status_kerja', MekanikStatusKerja::Cuti)->count()),
            Stat::make('Status Kerja Nonaktif', Mekanik::where('status_kerja', MekanikStatusKerja::Nonaktif)->count()),
        ];
    }
}
