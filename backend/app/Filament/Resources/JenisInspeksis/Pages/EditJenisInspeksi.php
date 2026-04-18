<?php

namespace App\Filament\Resources\JenisInspeksis\Pages;

use App\Filament\Resources\JenisInspeksis\JenisInspeksiResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditJenisInspeksi extends EditRecord
{
    protected static string $resource = JenisInspeksiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
