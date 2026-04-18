<?php

namespace App\Filament\Widgets;

use App\Models\Jasa;
use App\Models\Mekanik;
use App\Models\Pelanggan;
use App\Models\Sparepart;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatistikManajemenBengkel extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Jumlah Jasa', Jasa::count()),
            Stat::make('Jumlah Sparepart', Sparepart::count()),
            Stat::make('Jumlah Mekanik', Mekanik::count()),
            Stat::make('Jumlah Pelanggan', Pelanggan::count()),
        ];
    }
}
