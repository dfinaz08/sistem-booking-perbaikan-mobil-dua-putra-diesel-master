<?php

namespace App\Filament\Resources\JadwalPerbaikans\Pages;

use App\Filament\Resources\BookingInspeksis\BookingInspeksiResource;
use App\Filament\Resources\JadwalPerbaikans\JadwalPerbaikanResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Colors\Color;
use Filament\Support\Facades\FilamentView;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Js;

class ViewJadwalPerbaikan extends ViewRecord
{
    protected static string $resource = JadwalPerbaikanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('HasilInspeksi')
                ->label('Hasil Inspeksi')
                ->icon(fn() => Heroicon::ClipboardDocumentCheck)
                ->color(Color::Emerald)
                ->url(fn($record) => BookingInspeksiResource::getUrl('hasil-inspeksi', ['record' => $record->hasilInspeksi->bookingInspeksi])),

            Action::make('Kembali')
                ->label(__('filament-panels::resources/pages/create-record.form.actions.cancel.label'))
                ->alpineClickHandler(
                    function () {
                        $url = $this->previousUrl ?? $this->getResourceUrl();

                        return FilamentView::hasSpaMode($url)
                            ? 'document.referrer ? window.history.back() : Livewire.navigate(' . Js::from($url) . ')'
                            : 'document.referrer ? window.history.back() : (window.location.href = ' . Js::from($url) . ')';
                    }
                )
                ->color('gray'),
        ];
    }
}
