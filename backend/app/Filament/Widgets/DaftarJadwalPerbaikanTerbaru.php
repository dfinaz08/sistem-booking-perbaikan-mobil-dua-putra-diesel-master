<?php

namespace App\Filament\Widgets;

use App\Enums\JadwalPerbaikanStatus;
use App\Filament\Resources\JadwalPerbaikans\JadwalPerbaikanResource;
use App\Models\JadwalPerbaikan;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class DaftarJadwalPerbaikanTerbaru extends TableWidget
{
    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = 2;

    public function table(Table $table): Table
    {
        return $table
            ->query(fn(): Builder => JadwalPerbaikan::query()->latest()->take(5))
            ->columns([
                TextColumn::make('hasilInspeksi.bookingInspeksi.kendaraan.nomor_plat')
                    ->label('Nomor Plat Kendaraan'),

                TextColumn::make('tanggal_mulai')
                    ->label('Tanggal Mulai')
                    ->dateTime('F d, Y H:i:s'),

                TextColumn::make('tanggal_selesai')
                    ->label('Tanggal Selesai')
                    ->dateTime('F d, Y H:i:s'),

                TextColumn::make('mekanik.nama'),

                BadgeColumn::make('status')
                    ->formatStateUsing(fn(JadwalPerbaikanStatus $state) => $state->label())
                    ->color(fn(JadwalPerbaikanStatus $state) => $state->color()),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                //
            ])
            ->recordActions([
                ViewAction::make()
                    ->url(fn($record) => JadwalPerbaikanResource::getUrl('view', ['record' => $record])),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    //
                ]),
            ]);
    }
}
