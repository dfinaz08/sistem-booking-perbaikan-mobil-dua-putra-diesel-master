<?php

namespace App\Filament\Resources\BookingInspeksis\Pages;

use App\Enums\HasilChecklistStatus;
use App\Filament\Resources\BookingInspeksis\BookingInspeksiResource;
use App\Filament\Resources\JadwalPerbaikans\JadwalPerbaikanResource;
use Filament\Actions\Action;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Colors\Color;
use Filament\Support\Facades\FilamentView;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Js;

class HasilInspeksi extends ViewRecord
{
    protected static string $resource = BookingInspeksiResource::class;

    protected static ?string $title = 'Lihat Hasil Inspeksi';

    protected function getHeaderActions(): array
    {
        return [
            Action::make('JadwalPerbaikan')
                ->label('Jadwal Perbaikan')
                ->icon(fn() => Heroicon::Clock)
                ->color(Color::Sky)
                ->url(fn($record) => JadwalPerbaikanResource::getUrl('view', ['record' => $record->hasilInspeksi->jadwalPerbaikan])),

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

    public function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(12)
                    ->relationship('kendaraan')
                    ->schema([
                        Section::make('Kendaraan')
                            ->schema([
                                TextEntry::make('nomor_plat')
                                    ->label('Nomor Plat'),

                                TextEntry::make('nomor_rangka')
                                    ->label('Nomor Rangka'),

                                TextEntry::make('nomor_mesin')
                                    ->label('Nomor Mesin'),

                                TextEntry::make('merek'),

                                TextEntry::make('model'),

                                TextEntry::make('tahun')
                                    ->label('Tahun Kendaraan'),
                            ])->columnSpan(8)->columns(3)->collapsible(),

                        Section::make('Foto Kendaraan')
                            ->schema([
                                ImageEntry::make('foto_url')
                                    ->hiddenLabel()
                                    ->disk('public')
                                    ->alignCenter(),
                            ])->columnSpan(4)->collapsible(),
                    ])->columnSpanFull(),

                Grid::make(12)
                    ->schema([
                        Section::make('Hasil Checklist')
                            ->schema([
                                RepeatableEntry::make('hasilInspeksi.hasilChecklists')
                                    ->hiddenLabel()
                                    ->schema([
                                        TextEntry::make('checklistItem.nama')
                                            ->label('Nama Bagian'),

                                        TextEntry::make('status')
                                            ->label('Status Inspeksi')
                                            ->badge()
                                            ->formatStateUsing(fn(HasilChecklistStatus $state) => $state->label())
                                            ->color(fn(HasilChecklistStatus $state) => $state->color()),

                                        TextEntry::make('catatan')
                                            ->placeholder('Tidak ada'),
                                    ])->columns(3),
                            ])->columnSpan(8)->collapsible(),

                        Section::make('Ringkasan Inspeksi')
                            ->schema([
                                TextEntry::make('hasilInspeksi.catatan')
                                    ->label('Catatan Inspeksi')
                                    ->placeholder('Tidak ada'),

                                Grid::make(2)
                                    ->schema([
                                        TextEntry::make('hasilInspeksi.estimasi_biaya')
                                            ->money('idr', decimalPlaces: 0),

                                        TextEntry::make('hasilInspeksi.estimasi_durasi')
                                            ->suffix(' Jam'),

                                        TextEntry::make('statusBaik')
                                            ->label('Baik')
                                            ->getStateUsing(fn($record) => $record->hasilInspeksi
                                                ->hasilChecklists->where('status', HasilChecklistStatus::Baik)->count())
                                            ->badge()
                                            ->color(Color::Emerald),

                                        TextEntry::make('statusPerluPerbaikan')
                                            ->label('Perlu Perbaikan')
                                            ->getStateUsing(fn($record) => $record->hasilInspeksi
                                                ->hasilChecklists->where('status', HasilChecklistStatus::PerluPerbaikan)->count())
                                            ->badge()
                                            ->color(Color::Amber),

                                        TextEntry::make('statusTidakDiperiksa')
                                            ->label('Tidak Diperiksa')
                                            ->getStateUsing(fn($record) => $record->hasilInspeksi
                                                ->hasilChecklists->where('status', HasilChecklistStatus::TidakDiperiksa)->count())
                                            ->badge()
                                            ->color(Color::Stone),
                                    ]),
                            ])->columnSpan(4),
                    ])->columnSpanFull(),
            ]);
    }
}
