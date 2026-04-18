<?php

namespace App\Filament\Resources\JenisInspeksis\Schemas;

use App\Models\JenisInspeksi;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class JenisInspeksiForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail Umum')
                    ->description('Berisi informasi dasar yang mengidentifikasi jenis inspeksi.')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('kode')
                                    ->label('Kode Jenis Inspeksi')
                                    ->placeholder('Contoh: INS-MESIN')
                                    ->helperText('Kode unik singkat untuk identifikasi kategori inspeksi.')
                                    ->required()
                                    ->unique(ignoreRecord: true)
                                    ->minLength(3)
                                    ->maxLength(255)
                                    ->autofocus(fn (?JenisInspeksi $record) => empty($record)),

                                TextInput::make('nama')
                                    ->label('Nama Jenis Inspeksi')
                                    ->required()
                                    ->minLength(3)
                                    ->maxLength(255),
                            ]),

                        Textarea::make('deskripsi')
                            ->label('Deskripsi')
                            ->placeholder('Jelaskan cakupan pengecekan utama dari kategori ini.')
                            ->nullable()
                            ->rows(4),
                    ])
                    ->columnSpanFull(),

                Section::make('Pengaturan Tampilan & Urutan')
                    ->description('Atur bagaimana dan di mana kategori ini muncul dalam sistem.')
                    ->schema([
                        TextInput::make('urutan')
                            ->label('Urutan Pemeriksaan')
                            ->helperText('Angka untuk menentukan urutan tampil kategori ini dalam form inspeksi.')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->numeric()
                            ->minValue(1)
                            ->default(JenisInspeksi::max('urutan') + 1),

                        Toggle::make('ditampilkan')
                            ->label('Status Tampil')
                            ->helperText('Atur apakah kategori ini aktif dan harus ditampilkan dalam checklist inspeksi.')
                            ->required()
                            ->default(true),
                    ])
                    ->columnSpanFull()
                    ->columns(2),
            ]);
    }
}
