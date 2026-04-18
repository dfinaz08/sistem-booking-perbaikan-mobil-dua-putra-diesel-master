<?php

namespace App\Filament\Resources\JenisInspeksis;

use App\Filament\Resources\JenisInspeksis\Pages\CreateJenisInspeksi;
use App\Filament\Resources\JenisInspeksis\Pages\EditJenisInspeksi;
use App\Filament\Resources\JenisInspeksis\Pages\ListJenisInspeksis;
use App\Filament\Resources\JenisInspeksis\RelationManagers\ChecklistItemsRelationManager;
use App\Filament\Resources\JenisInspeksis\Schemas\JenisInspeksiForm;
use App\Filament\Resources\JenisInspeksis\Tables\JenisInspeksisTable;
use App\Filament\Resources\JenisInspeksis\Widgets\RingkasanJenisInspeksi;
use App\Models\JenisInspeksi;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class JenisInspeksiResource extends Resource
{
    protected static ?string $model = JenisInspeksi::class;

    protected static ?string $slug = 'jenis-inspeksi';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentCheck;

    protected static string|UnitEnum|null $navigationGroup = 'Manajemen Bengkel';

    protected static ?string $recordTitleAttribute = 'nama';

    public static function form(Schema $schema): Schema
    {
        return JenisInspeksiForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return JenisInspeksisTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            ChecklistItemsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListJenisInspeksis::route('/'),
            'create' => CreateJenisInspeksi::route('/create'),
            'edit' => EditJenisInspeksi::route('/{record}/edit'),
        ];
    }

    public static function getWidgets(): array
    {
        return [
            RingkasanJenisInspeksi::class,
        ];
    }
}
