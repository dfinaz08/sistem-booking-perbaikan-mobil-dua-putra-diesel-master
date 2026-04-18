<?php

namespace App\Filament\Resources\Mekaniks\Pages;

use App\Filament\Resources\Mekaniks\MekanikResource;
use App\Filament\Resources\Mekaniks\Widgets\RingkasanMekanik;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMekaniks extends ListRecords
{
    protected static string $resource = MekanikResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            RingkasanMekanik::class,
        ];
    }
}
