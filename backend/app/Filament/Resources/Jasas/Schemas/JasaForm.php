<?php

namespace App\Filament\Resources\Jasas\Schemas;

use App\Models\Jasa;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class JasaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Dasar')
                    ->description('Detail identitas dan cakupan pekerjaan dari jasa perbaikan ini.')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('kode')
                                    ->label('Kode Jasa')
                                    ->placeholder('Contoh: TUNEUP-DS')
                                    ->helperText('Kode unik untuk identifikasi cepat jasa ini.')
                                    ->required()
                                    ->unique(ignoreRecord: true)
                                    ->minLength(3)
                                    ->maxLength(255)
                                    ->autofocus(fn (?Jasa $record) => empty($record)),

                                TextInput::make('nama')
                                    ->label('Nama Jasa')
                                    ->required()
                                    ->minLength(3)
                                    ->maxLength(255),

                                FileUpload::make('foto_url')
                                    ->label('Foto Jasa')
                                    ->nullable()
                                    ->image()
                                    ->imageEditor()
                                    ->directory('foto-jasa')
                                    ->disk('public')
                                    ->visibility('public'),
                            ]),

                        Textarea::make('deskripsi')
                            ->label('Deskripsi Pekerjaan')
                            ->placeholder('Jelaskan detail pekerjaan yang dilakukan, misalnya: Pengecekan injector, ganti filter solar, dan kuras tangki.')
                            ->nullable()
                            ->rows(4),
                    ])
                    ->columnSpanFull(),

                Section::make('Harga, Durasi & Garansi')
                    ->description('Tetapkan standar biaya, waktu pengerjaan, dan jaminan kualitas.')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextInput::make('durasi_pengerjaan')
                                    ->label('Durasi Pengerjaan')
                                    ->helperText('Perkiraan waktu pengerjaan (dalam satuan jam).')
                                    ->suffix('Jam')
                                    ->required()
                                    ->numeric()
                                    ->minValue(0),

                                TextInput::make('biaya')
                                    ->label('Biaya Jasa')
                                    ->helperText('Biaya standar jasa ini, di luar harga sparepart.')
                                    ->prefix('Rp')
                                    ->required()
                                    ->numeric()
                                    ->minValue(0),

                                TextInput::make('garansi')
                                    ->label('Garansi')
                                    ->placeholder('Contoh: 14 Hari Jasa')
                                    ->nullable()
                                    ->maxLength(255)
                                    ->datalist([
                                        '7 Hari Jasa',
                                        '14 Hari Jasa',
                                        '30 Hari Jasa',
                                    ]),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
