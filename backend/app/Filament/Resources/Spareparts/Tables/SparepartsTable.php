<?php

namespace App\Filament\Resources\Spareparts\Tables;

use App\Models\Sparepart;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\MultiSelectFilter;
use Filament\Tables\Table;

class SparepartsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('kode')
                    ->label('Kode Sparepart')
                    ->searchable(),

                TextColumn::make('nama')
                    ->label('Nama Sparepart')
                    ->searchable(),

                TextColumn::make('merek')
                    ->label('Merek')
                    ->searchable(),

                ImageColumn::make('foto_url')
                    ->label('Foto')
                    ->placeholder('Tidak ada')
                    ->disk('public'),

                TextColumn::make('model_kendaraan')
                    ->label('Model Kendaraan')
                    ->searchable(),

                TextColumn::make('tahun_kendaraan')
                    ->label('Tahun Kendaraan')
                    ->sortable(),

                TextColumn::make('material')
                    ->label('Material'),

                TextColumn::make('ukuran')
                    ->label('Ukuran'),

                TextColumn::make('nomor_part_oe')
                    ->label('Nomor Part OE')
                    ->searchable(),

                TextColumn::make('nomor_part_alternatif')
                    ->label('Nomor Part Alternatif')
                    ->searchable(),

                TextColumn::make('harga_beli')
                    ->label('Harga Beli')
                    ->money('idr', decimalPlaces: 0)
                    ->sortable(),

                TextColumn::make('harga_jual')
                    ->label('Harga Jual')
                    ->money('idr', decimalPlaces: 0)
                    ->sortable(),

                TextColumn::make('stok')
                    ->label('Stok')
                    ->sortable(),
            ])
            ->filters([
                MultiSelectFilter::make('merek')
                    ->label('Merek')
                    ->options(Sparepart::select('merek')->distinct()->pluck('merek', 'merek'))
                    ->searchable(),

                MultiSelectFilter::make('model_kendaraan')
                    ->label('Model Kendaraan')
                    ->options(Sparepart::select('model_kendaraan')->distinct()->pluck('model_kendaraan', 'model_kendaraan'))
                    ->searchable(),
            ])
            ->recordActions([
                Action::make('tambahStok')
                    ->label('Tambah Stok')
                    ->color(Color::Sky)
                    ->icon(fn () => Heroicon::OutlinedPlusCircle)
                    ->modalButton('Tambah')
                    ->successNotificationTitle('Stok berhasil ditambahkan')
                    ->schema([
                        TextInput::make('stok')
                            ->label('Stok Tersedia')
                            ->required()
                            ->numeric()
                            ->minValue(0),
                    ])
                    ->action(function (array $data, Sparepart $record) {
                        $record->increment('stok', $data['stok']);
                    }),

                EditAction::make(),
                DeleteAction::make(),

            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('id', 'desc');
    }
}
