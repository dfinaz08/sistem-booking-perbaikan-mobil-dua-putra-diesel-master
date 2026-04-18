<?php

namespace App\Filament\Resources\Spareparts\Schemas;

use App\Models\Sparepart;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SparepartForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Dasar')
                    ->description('Detail umum, identifikasi, dan deskripsi produk.')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('kode')
                                    ->label('kode Sparepart')
                                    ->placeholder('Contoh: SPT-OL-001')
                                    ->helperText('Kode unik internal untuk manajemen inventaris.')
                                    ->required()
                                    ->unique(ignoreRecord: true)
                                    ->minLength(3)
                                    ->maxLength(255)
                                    ->autofocus(fn (?Sparepart $record) => empty($record)),

                                TextInput::make('nama')
                                    ->label('Nama Sparepart')
                                    ->required()
                                    ->minLength(3)
                                    ->maxLength(255),

                                TextInput::make('merek')
                                    ->label('Merek')
                                    ->required()
                                    ->minLength(3)
                                    ->maxLength(255)
                                    ->datalist(Sparepart::select('merek')->distinct()->take(10)->pluck('merek')),

                                FileUpload::make('foto_url')
                                    ->label('Foto Sparepart')
                                    ->nullable()
                                    ->image()
                                    ->imageEditor()
                                    ->directory('foto-sparepart')
                                    ->disk('public')
                                    ->visibility('public'),
                            ]),

                        Textarea::make('deskripsi')
                            ->label('Deskripsi Detail')
                            ->placeholder('Jelaskan fungsi, manfaat, dan petunjuk pemakaian/pemasangan.')
                            ->nullable()
                            ->rows(4),
                    ])
                    ->columnSpanFull(),

                Section::make('Spesifikasi Teknis & Kompatibilitas')
                    ->description('Nomor part dan kecocokan model kendaraan.')
                    ->schema([
                        TextInput::make('nomor_part_oe')
                            ->label('Nomor Part OE')
                            ->helperText('Nomor Part Original Equipment (OE) atau standar pabrikan.')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->minLength(3)
                            ->maxLength(255),

                        TextInput::make('nomor_part_alternatif')
                            ->label('Nomor Part Alternatif')
                            ->helperText('Nomor Part dari merek alternatif yang kompatibel.')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->minLength(3)
                            ->maxLength(255),

                        TextInput::make('model_kendaraan')
                            ->label('Model Kendaraan')
                            ->helperText('Model mobil yang kompatibel dengan sparepart ini.')
                            ->required()
                            ->minLength(3)
                            ->maxLength(255)
                            ->datalist(Sparepart::select('model_kendaraan')->distinct()->take(10)->pluck('model_kendaraan')),

                        TextInput::make('tahun_kendaraan')
                            ->label('Tahun Kendaraan')
                            ->helperText('Rentang tahun kendaraan yang menggunakan sparepart ini.')
                            ->mask('9999 - 9999')
                            ->placeholder('YYYY - YYYY')
                            ->required(),

                        TextInput::make('material')
                            ->label('Material')
                            ->required()
                            ->minLength(3)
                            ->maxLength(255)
                            ->datalist(Sparepart::select('material')->distinct()->take(10)->pluck('material')),

                        TextInput::make('ukuran')
                            ->label('Ukuran')
                            ->required()
                            ->minLength(3)
                            ->maxLength(255),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('Manajemen Stok & Harga')
                    ->description('Data inventaris dan biaya beli & jual.')
                    ->schema([
                        TextInput::make('harga_beli')
                            ->label('Harga Beli')
                            ->prefix('Rp')
                            ->required()
                            ->numeric()
                            ->minValue(0),

                        TextInput::make('harga_jual')
                            ->label('Harga Jual')
                            ->prefix('Rp')
                            ->required()
                            ->numeric()
                            ->minValue(0),

                        TextInput::make('stok')
                            ->label('Stok Tersedia')
                            ->required()
                            ->numeric()
                            ->minValue(0),
                    ])
                    ->columns(3)
                    ->columnSpanFull(),
            ]);
    }
}
