<?php

namespace App\Filament\Resources\JenisInspeksis\Pages;

use App\Filament\Resources\JenisInspeksis\JenisInspeksiResource;
use App\Filament\Resources\JenisInspeksis\Widgets\RingkasanJenisInspeksi;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListJenisInspeksis extends ListRecords
{
    protected static string $resource = JenisInspeksiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            RingkasanJenisInspeksi::class,
        ];
    }
}
