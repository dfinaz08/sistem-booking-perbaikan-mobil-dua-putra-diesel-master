<?php

namespace App\Filament\Resources\JadwalPerbaikans\Pages;

use App\Filament\Resources\JadwalPerbaikans\JadwalPerbaikanResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditJadwalPerbaikan extends EditRecord
{
    protected static string $resource = JadwalPerbaikanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
