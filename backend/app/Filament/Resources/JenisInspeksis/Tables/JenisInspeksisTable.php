<?php

namespace App\Filament\Resources\JenisInspeksis\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class JenisInspeksisTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('kode')
                    ->label('Kode Inspeksi')
                    ->searchable(),

                TextColumn::make('nama')
                    ->label('Nama Inspeksi')
                    ->searchable(),

                TextColumn::make('urutan')
                    ->label('Urutan')
                    ->sortable(),

                IconColumn::make('ditampilkan')
                    ->label('Ditampilkan'),

                TextColumn::make('checklist_items_count')
                    ->label('Jumlah Bagian Diperiksa')
                    ->counts('checklistItems')
                    ->sortable(),
            ])
            ->filters([
                TernaryFilter::make('ditampilkan')
                    ->label('Ditampilkan'),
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
