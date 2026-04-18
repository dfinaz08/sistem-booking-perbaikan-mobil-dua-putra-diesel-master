<?php

namespace App\Filament\Resources\BookingInspeksis;

use App\Enums\BookingInspeksiStatus;
use App\Filament\Resources\BookingInspeksis\Pages\CreateBookingInspeksi;
use App\Filament\Resources\BookingInspeksis\Pages\EditBookingInspeksi;
use App\Filament\Resources\BookingInspeksis\Pages\HasilInspeksi;
use App\Filament\Resources\BookingInspeksis\Pages\ListBookingInspeksis;
use App\Filament\Resources\BookingInspeksis\Pages\ViewBookingInspeksi;
use App\Filament\Resources\BookingInspeksis\Schemas\BookingInspeksiForm;
use App\Filament\Resources\BookingInspeksis\Schemas\BookingInspeksiInfolist;
use App\Filament\Resources\BookingInspeksis\Tables\BookingInspeksisTable;
use App\Models\BookingInspeksi;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class BookingInspeksiResource extends Resource
{
    protected static ?string $model = BookingInspeksi::class;

    protected static ?string $slug = 'booking-inspeksi';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClock;

    protected static string|UnitEnum|null $navigationGroup = 'Operasional';

    public static function getNavigationBadge(): ?string
    {
        $count = static::getModel()::query()
            ->where('status', BookingInspeksiStatus::DalamAntrian)
            ->count();

        return $count > 0 ? $count : null;
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Jumlah booking inspeksi dalam antrian';
    }

    public static function form(Schema $schema): Schema
    {
        return BookingInspeksiForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return BookingInspeksiInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BookingInspeksisTable::configure($table);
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
            'index' => ListBookingInspeksis::route('/'),
            'view' => ViewBookingInspeksi::route('/{record}'),
            'create' => CreateBookingInspeksi::route('/{bookingInspeksiId}/create'),
            'edit' => EditBookingInspeksi::route('/{record}/edit'),
            'hasil-inspeksi' => HasilInspeksi::route('/{record}/hasil-inspeksi'),
        ];
    }
}
