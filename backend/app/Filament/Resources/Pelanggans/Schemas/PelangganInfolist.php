<?php

namespace App\Filament\Resources\Pelanggans\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Colors\Color;

class PelangganInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Akun')
                    ->description('Informasi akun dasar yang digunakan pelanggan untuk login ke sistem.')
                    ->schema([
                        TextEntry::make('nama')
                            ->label('Nama Lengkap'),

                        TextEntry::make('email')
                            ->label('Alamat Email'),

                        TextEntry::make('status')
                            ->label('Status')
                            ->badge()
                            ->formatStateUsing(fn (bool $state) => $state ? 'Aktif' : 'Nonaktif')
                            ->color(fn (bool $state) => $state ? Color::Emerald : Color::Rose),
                    ]),

                Section::make('Kontak & Alamat')
                    ->description('Data pribadi pelanggan untuk keperluan layanan dan komunikasi.')
                    ->schema([
                        TextEntry::make('alamat')
                            ->label('Alamat Lengkap'),

                        TextEntry::make('telepon')
                            ->label('Nomor Telepon'),
                    ]),
            ]);
    }
}
