<?php

namespace App\Filament\Resources\JadwalPerbaikans\Tables;

use App\Enums\JadwalPerbaikanStatus;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\MultiSelectFilter;
use Filament\Tables\Table;

class JadwalPerbaikansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('hasilInspeksi.bookingInspeksi.kendaraan.nomor_plat')
                    ->label('Nomor Plat Kendaraan')
                    ->searchable(),

                TextColumn::make('mekanik.nama')
                    ->label('Mekanik')
                    ->searchable(),

                TextColumn::make('tanggal_mulai')
                    ->label('Tanggal Mulai')
                    ->dateTime('F d, Y H:i:s')
                    ->placeholder('-')
                    ->sortable(),

                TextColumn::make('tanggal_selesai')
                    ->label('Tanggal Selesai')
                    ->dateTime('F d, Y H:i:s')
                    ->placeholder('-')
                    ->sortable(),

                BadgeColumn::make('status')
                    ->label('Status')
                    ->formatStateUsing(fn ($record) => $record->status->label())
                    ->color(fn ($record) => $record->status->color()),
            ])
            ->filters([
                MultiSelectFilter::make('status')
                    ->label('Status Perbaikan')
                    ->options(JadwalPerbaikanStatus::options()),
            ])
            ->recordActions([
                ViewAction::make(),
            ])
            ->toolbarActions([
                //
            ]);
    }
}
