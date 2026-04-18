<?php

namespace App\Filament\Resources\Mekaniks\Tables;

use App\Enums\MekanikStatusKerja;
use App\Models\Mekanik;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\MultiSelectFilter;
use Filament\Tables\Table;

class MekaniksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('kode')
                    ->label('Kode Mekanik')
                    ->searchable(),

                TextColumn::make('nama')
                    ->label('Nama Lengkap')
                    ->searchable(),

                TextColumn::make('telepon')
                    ->label('Nomor Telepon')
                    ->searchable(),

                ImageColumn::make('foto_url')
                    ->label('Foto')
                    ->placeholder('Tidak ada')
                    ->disk('public'),

                TextColumn::make('spesialisasi')
                    ->label('Spesialisasi')
                    ->searchable(),

                TextColumn::make('kapasitas_harian')
                    ->label('Kapasitas Harian')
                    ->sortable(),

                BadgeColumn::make('status_kerja')
                    ->label('Status Kerja')
                    ->formatStateUsing(fn (MekanikStatusKerja $state) => $state->label())
                    ->color(fn (MekanikStatusKerja $state) => $state->color()),
            ])
            ->filters([
                MultiSelectFilter::make('spesialisasi')
                    ->label('Spesialisasi')
                    ->options(Mekanik::select('spesialisasi')->distinct()->pluck('spesialisasi', 'spesialisasi'))
                    ->searchable(),

                MultiSelectFilter::make('status_kerja')
                    ->label('Status Kerja')
                    ->options(MekanikStatusKerja::options()),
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
