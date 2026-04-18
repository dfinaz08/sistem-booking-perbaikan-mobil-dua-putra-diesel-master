<?php

namespace App\Filament\Widgets;

use App\Enums\BookingInspeksiStatus;
use App\Filament\Resources\BookingInspeksis\BookingInspeksiResource;
use App\Filament\Resources\JadwalPerbaikans\JadwalPerbaikanResource;
use App\Models\BookingInspeksi;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\ViewAction;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class DaftarBookingInspeksiTerbaru extends TableWidget
{
    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 2;

    public function table(Table $table): Table
    {
        return $table
            ->query(fn(): Builder => BookingInspeksi::query()->latest()->take(5))
            ->columns([
                TextColumn::make('pelanggan.user.name')
                    ->label('Pelanggan'),

                TextColumn::make('kendaraan.nomor_plat')
                    ->label('Nomor Plat Kendaraan'),

                TextColumn::make('jadwal_inspeksi')
                    ->label('Jadwal Inspeksi')
                    ->dateTime('F d, Y H:i:s'),

                BadgeColumn::make('status')
                    ->formatStateUsing(fn(BookingInspeksiStatus $state) => $state->label())
                    ->color(fn(BookingInspeksiStatus $state) => $state->color()),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                //
            ])
            ->recordActions([
                ViewAction::make()
                    ->url(fn($record) => BookingInspeksiResource::getUrl('view', ['record' => $record])),

                Action::make('lanjutkanInspeksi')
                    ->label('Lanjutkan Inspeksi')
                    ->hidden(fn($record) => $record->status != BookingInspeksiStatus::DalamInspeksi)
                    ->icon(fn() => Heroicon::Forward)
                    ->color(Color::Amber)
                    ->url(fn($record) => BookingInspeksiResource::getUrl('create', ['bookingInspeksiId' => $record])),

                Action::make('batalkanInspeksi')
                    ->label('Batalkan Inspeksi')
                    ->hidden(fn($record) => $record->status != BookingInspeksiStatus::DalamInspeksi)
                    ->requiresConfirmation()
                    ->action(fn($record) => $record->update(['status' => BookingInspeksiStatus::DalamAntrian]))
                    ->icon(fn() => Heroicon::XCircle)
                    ->color(Color::Rose),

                Action::make('lakukanInspeksi')
                    ->label('Lakukan Inspeksi')
                    ->hidden(fn($record) => $record->status != BookingInspeksiStatus::DalamAntrian)
                    ->requiresConfirmation()
                    ->action(fn($record) => $record->update(['status' => BookingInspeksiStatus::DalamInspeksi]))
                    ->successRedirectUrl(fn($record) => BookingInspeksiResource::getUrl('create', ['bookingInspeksiId' => $record]))
                    ->icon(fn() => Heroicon::Wrench)
                    ->color(Color::Amber),

                Action::make('hasilInspeksi')
                    ->label('Hasil Inspeksi')
                    ->hidden(fn($record) => $record->status != BookingInspeksiStatus::SelesaiInspeksi)
                    ->icon(fn() => Heroicon::ClipboardDocumentCheck)
                    ->color(Color::Emerald)
                    ->url(fn($record) => BookingInspeksiResource::getUrl('hasil-inspeksi', ['record' => $record])),

                Action::make('jadwalPerbaikan')
                    ->label('Jadwal Perbaikan')
                    ->icon(fn() => Heroicon::Clock)
                    ->color(Color::Sky)
                    ->hidden(fn($record) => $record->status != BookingInspeksiStatus::SelesaiInspeksi)
                    ->url(fn($record) => JadwalPerbaikanResource::getUrl('view', ['record' => $record->hasilInspeksi->jadwalPerbaikan])),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    //
                ]),
            ]);
    }
}
