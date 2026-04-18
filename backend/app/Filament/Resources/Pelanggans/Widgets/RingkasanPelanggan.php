<?php

namespace App\Filament\Resources\Pelanggans\Widgets;

use App\Models\Pelanggan;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class RingkasanPelanggan extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Pelanggan', Pelanggan::count()),
            Stat::make('Jumlah Pelanggan Aktif', Pelanggan::where('status', true)->count()),
            Stat::make('Jumlah Pelanggan Nonaktif', Pelanggan::where('status', false)->count()),
        ];
    }
}
