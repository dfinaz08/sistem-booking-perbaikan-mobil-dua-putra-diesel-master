<?php

namespace App\Filament\Resources\Jasas;

use App\Filament\Resources\Jasas\Pages\CreateJasa;
use App\Filament\Resources\Jasas\Pages\EditJasa;
use App\Filament\Resources\Jasas\Pages\ListJasas;
use App\Filament\Resources\Jasas\Schemas\JasaForm;
use App\Filament\Resources\Jasas\Tables\JasasTable;
use App\Models\Jasa;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class JasaResource extends Resource
{
    protected static ?string $model = Jasa::class;

    protected static ?string $slug = 'jasa';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedWrench;

    protected static string|UnitEnum|null $navigationGroup = 'Manajemen Bengkel';

    protected static ?string $recordTitleAttribute = 'nama';

    public static function form(Schema $schema): Schema
    {
        return JasaForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return JasasTable::configure($table);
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
            'index' => ListJasas::route('/'),
            'create' => CreateJasa::route('/create'),
            'edit' => EditJasa::route('/{record}/edit'),
        ];
    }
}
