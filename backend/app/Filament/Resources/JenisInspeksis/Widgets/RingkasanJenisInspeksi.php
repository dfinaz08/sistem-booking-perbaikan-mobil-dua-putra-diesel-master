<?php

namespace App\Filament\Resources\JenisInspeksis\Widgets;

use App\Models\JenisInspeksi;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class RingkasanJenisInspeksi extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Jenis Inspeksi', JenisInspeksi::count()),
            Stat::make('Jenis Inspeksi Ditampilkan', JenisInspeksi::where('ditampilkan', true)->count()),
            Stat::make('Jenis Inspeksi Tidak Ditampilkan', JenisInspeksi::where('ditampilkan', false)->count()),
        ];
    }
}
