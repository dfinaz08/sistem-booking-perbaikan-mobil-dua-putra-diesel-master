<?php

namespace App\Filament\Resources\JadwalPerbaikans;

use App\Enums\JadwalPerbaikanStatus;
use App\Filament\Resources\JadwalPerbaikans\Pages\CreateJadwalPerbaikan;
use App\Filament\Resources\JadwalPerbaikans\Pages\EditJadwalPerbaikan;
use App\Filament\Resources\JadwalPerbaikans\Pages\ListJadwalPerbaikans;
use App\Filament\Resources\JadwalPerbaikans\Pages\ViewJadwalPerbaikan;
use App\Filament\Resources\JadwalPerbaikans\Schemas\JadwalPerbaikanForm;
use App\Filament\Resources\JadwalPerbaikans\Schemas\JadwalPerbaikanInfolist;
use App\Filament\Resources\JadwalPerbaikans\Tables\JadwalPerbaikansTable;
use App\Models\JadwalPerbaikan;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class JadwalPerbaikanResource extends Resource
{
    protected static ?string $model = JadwalPerbaikan::class;

    protected static ?string $slug = 'jadwal-perbaikan';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static string|UnitEnum|null $navigationGroup = 'Operasional';

    public static function getNavigationBadge(): ?string
    {
        $count = static::getModel()::query()
            ->where('status', JadwalPerbaikanStatus::MenungguKonfirmasiPerbaikan)
            ->count();

        return $count > 0 ? $count : null;
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Jumlah jadwal perbaikan belum diproses';
    }

    public static function form(Schema $schema): Schema
    {
        return JadwalPerbaikanForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return JadwalPerbaikanInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return JadwalPerbaikansTable::configure($table);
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
            'index' => ListJadwalPerbaikans::route('/'),
            'create' => CreateJadwalPerbaikan::route('/create'),
            'view' => ViewJadwalPerbaikan::route('/{record}'),
            'edit' => EditJadwalPerbaikan::route('/{record}/edit'),
        ];
    }
}
