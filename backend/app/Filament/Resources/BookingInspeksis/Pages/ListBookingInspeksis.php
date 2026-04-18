<?php

namespace App\Filament\Resources\BookingInspeksis\Pages;

use App\Enums\BookingInspeksiStatus;
use App\Filament\Resources\BookingInspeksis\BookingInspeksiResource;
use App\Models\BookingInspeksi;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;

class ListBookingInspeksis extends ListRecords
{
    protected static string $resource = BookingInspeksiResource::class;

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

            'dalam_antrian' => Tab::make('Dalam Antrian')
                ->modifyQueryUsing(function (Builder $query) {
                    return $query->where('status', BookingInspeksiStatus::DalamAntrian);
                })
                ->icon(fn () => Heroicon::Clock)
                ->badge(
                    BookingInspeksi::query()
                        ->where('status', BookingInspeksiStatus::DalamAntrian)
                        ->count()
                ),

            'selesai_inspeksi' => Tab::make('Selesai Inspeksi')
                ->modifyQueryUsing(function (Builder $query) {
                    return $query
                        ->where('status', BookingInspeksiStatus::SelesaiInspeksi)
                        ->orderByDesc('jadwal_inspeksi');
                })
                ->icon(fn () => Heroicon::ClipboardDocumentCheck),

            'dibatalkan' => Tab::make('Dibatalkan')
                ->modifyQueryUsing(function (Builder $query) {
                    return $query->where('status', BookingInspeksiStatus::Dibatalkan);
                })
                ->icon(fn () => Heroicon::XCircle),
        ];
    }
}
