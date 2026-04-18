<?php

namespace App\Filament\Resources\BookingInspeksis\Pages;

use App\Filament\Resources\BookingInspeksis\BookingInspeksiResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditBookingInspeksi extends EditRecord
{
    protected static string $resource = BookingInspeksiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
