<?php

namespace App\Filament\Resources\JadwalPerbaikans\Schemas;

use App\Enums\JadwalPerbaikanStatus;
use App\Enums\PerbaikanJasaStatus;
use App\Filament\Resources\JadwalPerbaikans\JadwalPerbaikanResource;
use App\Models\PerbaikanJasa;
use Filament\Actions\Action;
use Filament\Forms\Components\Placeholder;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Model;

class JadwalPerbaikanInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(12)
                    ->relationship('hasilInspeksi')
                    ->schema([
                        Section::make('Kendaraan')
                            ->relationship('bookingInspeksi')
                            ->schema([
                                TextEntry::make('kendaraan.nomor_plat')
                                    ->label('Nomor Plat'),

                                TextEntry::make('kendaraan.nomor_rangka')
                                    ->label('Nomor Rangka'),

                                TextEntry::make('kendaraan.nomor_mesin')
                                    ->label('Nomor Mesin'),

                                TextEntry::make('kendaraan.merek'),

                                TextEntry::make('kendaraan.model'),

                                TextEntry::make('kendaraan.tahun')
                                    ->label('Tahun Kendaraan'),
                            ])->columnSpan(8)->columns(3)->collapsible(),

                        Section::make('Foto Kendaraan')
                            ->schema([
                                ImageEntry::make('bookingInspeksi.kendaraan.foto_url')
                                    ->hiddenLabel()
                                    ->disk('public')
                                    ->alignCenter(),
                            ])->columnSpan(4)->collapsible(),
                    ])->columnSpanFull(),

                Section::make('Jadwal Perbaikan')
                    ->schema([
                        TextEntry::make('mekanik.nama')
                            ->label('Mekanik yang Menangani'),

                        TextEntry::make('hasilInspeksi.estimasi_biaya')
                            ->label('Estimasi Biaya')
                            ->money('idr', decimalPlaces: 0),

                        TextEntry::make('hasilInspeksi.estimasi_durasi')
                            ->label('Estimasi Durasi Pengerjaan')
                            ->suffix(' Jam'),

                        TextEntry::make('tanggal_mulai')
                            ->label('Tanggal Mulai Perbaikan')
                            ->dateTime('F d, Y H:i:s')
                            ->placeholder('-'),

                        TextEntry::make('tanggal_selesai')
                            ->label('Tanggal Selesai Perbaikan')
                            ->dateTime('F d, Y H:i:s')
                            ->placeholder('-'),

                        TextEntry::make('status')
                            ->label('Status Perbaikan')
                            ->badge()
                            ->formatStateUsing(fn(JadwalPerbaikanStatus $state) => $state->label())
                            ->color(fn(JadwalPerbaikanStatus $state) => $state->color()),
                    ])->columnSpanFull()->columns(3)->collapsible(),

                Section::make('Jasa & Sparepart')
                    ->description('Jasa dan sparepart yang Digunakan dalam Perbaikan ini')
                    ->schema([
                        TextEntry::make('placeholder_jasa_kosong')
                            ->hiddenLabel()
                            ->alignCenter()
                            ->getStateUsing(fn() => 'Tidak ada Jasa atau Sparepart yang dicatat untuk perbaikan ini.')
                            ->icon(fn() => Heroicon::InformationCircle)
                            ->iconColor(Color::Amber)
                            ->color(Color::Amber)
                            ->visible(fn($record) => $record->perbaikanJasa->isEmpty()),

                        RepeatableEntry::make('perbaikanJasa')
                            ->hiddenLabel()
                            ->hidden(fn($record) => $record->perbaikanJasa->isEmpty())
                            ->schema([
                                TextEntry::make('id')
                                    ->hidden(),

                                TextEntry::make('jasa.nama')
                                    ->label('Nama Jasa'),

                                TextEntry::make('status')
                                    ->label('Status Pengerjaan Jasa')
                                    ->badge()
                                    ->formatStateUsing(fn(PerbaikanJasaStatus $state) => $state->label())
                                    ->color(fn(PerbaikanJasaStatus $state) => $state->color())
                                    ->hidden(fn($record) => $record->jadwalPerbaikan->status == JadwalPerbaikanStatus::TidakMelanjutkanPerbaikan),

                                Actions::make([
                                    Action::make('ubahStatus')
                                        ->label(fn(Get $get) => match ($get('status')) {
                                            PerbaikanJasaStatus::DalamAntrian => 'Tandai Dikerjakan',
                                            PerbaikanJasaStatus::Dikerjakan => 'Tandai Selesai',
                                            default => null,
                                        })
                                        ->requiresConfirmation()
                                        ->action(function (Get $get, Model $record) {
                                            $perbaikanJasa = PerbaikanJasa::find($get('id'));

                                            $statusBaru = match ($get('status')) {
                                                PerbaikanJasaStatus::DalamAntrian => PerbaikanJasaStatus::Dikerjakan,
                                                PerbaikanJasaStatus::Dikerjakan => PerbaikanJasaStatus::Selesai,
                                                default => null,
                                            };

                                            if ($record->status == JadwalPerbaikanStatus::MelanjutkanPerbaikan) {
                                                $record->update(['status' => JadwalPerbaikanStatus::DalamPerbaikan]);
                                            }

                                            $perbaikanJasa->update(['status' => $statusBaru]);

                                            $record->load('perbaikanJasa');

                                            if ($record->perbaikanJasa->every(fn($jasa) => $jasa->status == PerbaikanJasaStatus::Selesai)) {
                                                $record->update(['status' => JadwalPerbaikanStatus::MenungguPembayaran]);
                                            }
                                        })
                                        ->color(fn(Get $get) => match ($get('status')) {
                                            PerbaikanJasaStatus::DalamAntrian => Color::Amber,
                                            PerbaikanJasaStatus::Dikerjakan => Color::Emerald,
                                            default => Color::Stone,
                                        })
                                        ->successRedirectUrl(function ($record) {
                                            return JadwalPerbaikanResource::getUrl('view', ['record' => $record]);
                                        })
                                        ->disabled(fn(Get $get) => $get('status') == PerbaikanJasaStatus::Selesai)
                                        ->hidden(fn($record, Get $get) => $get('status') == PerbaikanJasaStatus::Selesai || $record->status == JadwalPerbaikanStatus::MenungguKonfirmasiPerbaikan || $record->status == JadwalPerbaikanStatus::TidakMelanjutkanPerbaikan),
                                ]),

                                Section::make('Sparepart yang Digunakan dalam Jasa Ini')
                                    ->schema([
                                        RepeatableEntry::make('perbaikanJasaSpareparts')
                                            ->hiddenLabel()
                                            ->schema([
                                                TextEntry::make('sparepart.nama')
                                                    ->hiddenLabel()
                                                    ->helperText(fn($record) => $record->sparepart->kode),
                                            ])->hidden(fn(Model $record) => $record->perbaikanJasaSpareparts->isEmpty()),

                                        Placeholder::make('sparepart_kosong')
                                            ->hiddenLabel()
                                            ->content('Tidak ada sparepart yang digunakan untuk jasa ini')
                                            ->hidden(fn(Model $record) => !$record->perbaikanJasaSpareparts->isEmpty())
                                            ->alignCenter()
                                            ->color(Color::Amber),
                                    ])->collapsible(),
                            ])
                            ->grid(2),
                    ])->columnSpanFull(),
            ]);
    }
}
