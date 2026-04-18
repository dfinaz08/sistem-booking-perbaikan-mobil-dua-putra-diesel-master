<?php

namespace App\Filament\Resources\Pelanggans\Pages;

use App\Filament\Resources\Pelanggans\PelangganResource;
use App\Models\Pelanggan;
use Filament\Actions\Action;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;

class ViewPelanggan extends ViewRecord
{
    protected static string $resource = PelangganResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('aktif')
                ->label(fn (Pelanggan $record) => $this->getStatusLabel($record))
                ->color(fn (Pelanggan $record) => $this->getStatusColor($record))
                ->icon(fn (Pelanggan $record) => $this->getStatusIcon($record))
                ->requiresConfirmation()
                ->modalHeading(fn (Pelanggan $record) => $this->getStatusHeading($record))
                ->action(fn (Pelanggan $record) => $record->update(['status' => ! $record->status]))
                ->successNotificationTitle(fn (Pelanggan $record) => $this->getStatusSuccessNotificationTitle($record)),
        ];
    }

    protected function getStatusLabel(Pelanggan $record): string
    {
        return $record->status ? 'Nonaktifkan' : 'Aktifkan';
    }

    protected function getStatusColor(Pelanggan $record): array
    {
        return $record->status ? Color::Rose : Color::Emerald;
    }

    protected function getStatusHeading(Pelanggan $record): string
    {
        return $record->status ? "Nonaktifkan {$this->record->nama}" : "Aktifkan {$this->record->nama}";
    }

    protected function getStatusSuccessNotificationTitle(Pelanggan $record): string
    {
        return $record->status ? 'Pelanggan berhasil diaktifkan' : 'Pelanggan berhasil dinonaktifkan';
    }

    protected function getStatusIcon(Pelanggan $record): Heroicon
    {
        return $record->status ? Heroicon::UserMinus : Heroicon::UserPlus;
    }
}
