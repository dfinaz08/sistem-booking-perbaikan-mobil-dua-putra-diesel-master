<?php

namespace App\Filament\Resources\Jasas\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class JasasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('kode')
                    ->label('Kode Jasa')
                    ->searchable(),

                TextColumn::make('nama')
                    ->label('Nama Jasa')
                    ->searchable(),

                ImageColumn::make('foto_url')
                    ->label('Foto Jasa')
                    ->placeholder('Tidak ada')
                    ->disk('public'),

                TextColumn::make('durasi_pengerjaan')
                    ->label('Durasi Pengerjaan')
                    ->suffix(' Jam')
                    ->sortable(),

                TextColumn::make('biaya')
                    ->label('Biaya')
                    ->money('idr', decimalPlaces: 0)
                    ->sortable(),

                TextColumn::make('garansi')
                    ->label('Garansi')
                    ->placeholder('Tidak ada'),
            ])
            ->filters([
                //
            ])
            ->recordActions([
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
