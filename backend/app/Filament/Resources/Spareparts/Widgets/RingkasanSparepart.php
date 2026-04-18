<?php

namespace App\Filament\Resources\Spareparts\Widgets;

use App\Models\Sparepart;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class RingkasanSparepart extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Sparepart', Sparepart::count()),
            Stat::make('Stok Sedikit', Sparepart::whereBetween('stok', [1, 10])->count()),
            Stat::make('Stok Habis', Sparepart::where('stok', 0)->count()),
        ];
    }
}
