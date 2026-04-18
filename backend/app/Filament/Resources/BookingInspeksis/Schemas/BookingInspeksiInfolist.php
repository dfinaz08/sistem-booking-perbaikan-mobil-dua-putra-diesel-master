<?php

namespace App\Filament\Resources\BookingInspeksis\Schemas;

use App\Enums\BookingInspeksiStatus;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BookingInspeksiInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Pelanggan')
                    ->relationship('pelanggan')
                    ->schema([
                        TextEntry::make('user.name')
                            ->label('Nama Lengkap'),

                        TextEntry::make('user.email'),

                        TextEntry::make('telepon')
                            ->label('Nomor Telepon'),

                        TextEntry::make('alamat')
                            ->columnSpanFull(),
                    ])->columnSpanFull()->columns(3)->collapsible(),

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

                Section::make('Data Booking Inspeksi')
                    ->schema([
                        TextEntry::make('jadwal_inspeksi')
                            ->label('Jadwal Inspeksi')
                            ->dateTime('F d, Y H:i:s'),

                        TextEntry::make('status')
                            ->label('Status Booking')
                            ->badge()
                            ->formatStateUsing(fn (BookingInspeksiStatus $state) => $state->label())
                            ->color(fn (BookingInspeksiStatus $state) => $state->color()),

                        TextEntry::make('keluhan')
                            ->label('Keluhan')
                            ->columnSpanFull(),
                    ])->columnSpanFull()->columns(2),
            ]);
    }
}
