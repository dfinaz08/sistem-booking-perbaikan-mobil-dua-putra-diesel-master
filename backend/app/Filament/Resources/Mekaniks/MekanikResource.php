<?php

namespace App\Filament\Resources\Mekaniks;

use App\Filament\Resources\Mekaniks\Pages\CreateMekanik;
use App\Filament\Resources\Mekaniks\Pages\EditMekanik;
use App\Filament\Resources\Mekaniks\Pages\ListMekaniks;
use App\Filament\Resources\Mekaniks\Schemas\MekanikForm;
use App\Filament\Resources\Mekaniks\Tables\MekaniksTable;
use App\Filament\Resources\Mekaniks\Widgets\RingkasanMekanik;
use App\Models\Mekanik;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class MekanikResource extends Resource
{
    protected static ?string $model = Mekanik::class;

    protected static ?string $slug = 'mekanik';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedWrenchScrewdriver;

    protected static string|UnitEnum|null $navigationGroup = 'Data Master';

    protected static ?string $recordTitleAttribute = 'nama';

    public static function form(Schema $schema): Schema
    {
        return MekanikForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MekaniksTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMekaniks::route('/'),
            'create' => CreateMekanik::route('/create'),
            'edit' => EditMekanik::route('/{record}/edit'),
        ];
    }

    public static function getWidgets(): array
    {
        return [
            RingkasanMekanik::class,
        ];
    }
}
