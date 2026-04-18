<?php

namespace App\Filament\Resources\JadwalPerbaikans\Pages;

use App\Enums\JadwalPerbaikanStatus;
use App\Filament\Resources\JadwalPerbaikans\JadwalPerbaikanResource;
use App\Models\JadwalPerbaikan;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;

class ListJadwalPerbaikans extends ListRecords
{
    protected static string $resource = JadwalPerbaikanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            //
        ];
    }

    public function getTabs(): array
    {
        return [
            'semua' => Tab::make('Semua'),

            'menunggu_konfirmasi_perbaikan' => Tab::make('Menunggu Konfirmasi Perbaikan')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', JadwalPerbaikanStatus::MenungguKonfirmasiPerbaikan)->orderBy('tanggal_mulai'))
                ->icon(fn () => Heroicon::HandRaised)
                ->badge(
                    JadwalPerbaikan::query()
                        ->where('status', JadwalPerbaikanStatus::MenungguKonfirmasiPerbaikan)
                        ->count()
                ),

            'melanjutkan_perbaikan' => Tab::make('Melanjutkan Perbaikan')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', JadwalPerbaikanStatus::MelanjutkanPerbaikan)->orderBy('tanggal_mulai'))
                ->icon(fn () => Heroicon::BarsArrowUp),

            'tidak_melanjutkan_perbaikan' => Tab::make('Tidak Melanjutkan Perbaikan')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', JadwalPerbaikanStatus::TidakMelanjutkanPerbaikan)->latest())
                ->icon(fn () => Heroicon::BarsArrowDown),

            'dalam_perbaikan' => Tab::make('Dalam Perbaikan')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', JadwalPerbaikanStatus::DalamPerbaikan)->orderBy('tanggal_mulai'))
                ->icon(fn () => Heroicon::WrenchScrewdriver)
                ->badge(JadwalPerbaikan::query()->where('status', JadwalPerbaikanStatus::DalamPerbaikan)->count()),

            'selesai' => Tab::make('Selesai')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', JadwalPerbaikanStatus::Selesai)->latest())
                ->icon(fn () => Heroicon::ShieldCheck),
        ];
    }
}
