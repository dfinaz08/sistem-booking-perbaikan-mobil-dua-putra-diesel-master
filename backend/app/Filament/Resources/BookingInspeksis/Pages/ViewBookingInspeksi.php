<?php

namespace App\Filament\Resources\BookingInspeksis\Pages;

use App\Enums\BookingInspeksiStatus;
use App\Filament\Resources\BookingInspeksis\BookingInspeksiResource;
use App\Filament\Resources\JadwalPerbaikans\JadwalPerbaikanResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Colors\Color;
use Filament\Support\Facades\FilamentView;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Js;

class ViewBookingInspeksi extends ViewRecord
{
    protected static string $resource = BookingInspeksiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('lanjutkanInspeksi')
                ->label('Lanjutkan Inspeksi')
                ->hidden(fn ($record) => $record->status != BookingInspeksiStatus::DalamInspeksi)
                ->icon(fn () => Heroicon::Forward)
                ->color(Color::Amber)
                ->url(fn ($record) => BookingInspeksiResource::getUrl('create', ['bookingInspeksiId' => $record])),

            Action::make('batalkanInspeksi')
                ->label('Batalkan Inspeksi')
                ->hidden(fn ($record) => $record->status != BookingInspeksiStatus::DalamInspeksi)
                ->requiresConfirmation()
                ->action(fn ($record) => $record->update(['status' => BookingInspeksiStatus::DalamAntrian]))
                ->successRedirectUrl(fn () => $this->previousUrl ?? BookingInspeksiResource::getUrl('index'))
                ->icon(fn () => Heroicon::XCircle)
                ->color(Color::Rose),

            Action::make('lakukanInspeksi')
                ->label('Lakukan Inspeksi')
                ->hidden(fn ($record) => $record->status != BookingInspeksiStatus::DalamAntrian)
                ->requiresConfirmation()
                ->action(fn ($record) => $record->update(['status' => BookingInspeksiStatus::DalamInspeksi]))
                ->successRedirectUrl(fn ($record) => BookingInspeksiResource::getUrl('create', ['bookingInspeksiId' => $record]))
                ->icon(fn () => Heroicon::Wrench)
                ->color(Color::Amber),

            Action::make('HasilInspeksi')
                ->label('Hasil Inspeksi')
                ->icon(fn () => Heroicon::ClipboardDocumentCheck)
                ->color(Color::Emerald)
                ->hidden(fn ($record) => $record->status != BookingInspeksiStatus::SelesaiInspeksi)
                ->url(fn ($record) => BookingInspeksiResource::getUrl('hasil-inspeksi', ['record' => $record])),

            Action::make('JadwalPerbaikan')
                ->label('Jadwal Perbaikan')
                ->icon(fn () => Heroicon::Clock)
                ->color(Color::Sky)
                ->hidden(fn ($record) => $record->status != BookingInspeksiStatus::SelesaiInspeksi)
                ->url(fn ($record) => JadwalPerbaikanResource::getUrl('view', ['record' => $record->hasilInspeksi->jadwalPerbaikan])),

            Action::make('Kembali')
                ->label(__('filament-panels::resources/pages/create-record.form.actions.cancel.label'))
                ->alpineClickHandler(
                    function () {
                        $url = $this->previousUrl ?? $this->getResourceUrl();

                        return FilamentView::hasSpaMode($url)
                            ? 'document.referrer ? window.history.back() : Livewire.navigate('.Js::from($url).')'
                            : 'document.referrer ? window.history.back() : (window.location.href = '.Js::from($url).')';
                    }
                )
                ->color('gray'),
        ];
    }
}
