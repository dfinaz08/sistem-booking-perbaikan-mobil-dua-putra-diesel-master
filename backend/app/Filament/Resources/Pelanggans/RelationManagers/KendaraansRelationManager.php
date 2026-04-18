<?php

namespace App\Filament\Resources\Pelanggans\RelationManagers;

use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\MultiSelectFilter;
use Filament\Tables\Table;

class KendaraansRelationManager extends RelationManager
{
    protected static string $relationship = 'kendaraans';

    protected static ?string $title = 'Kendaraan';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nomor_plat')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('nomor_plat')
            ->columns([
                TextColumn::make('nomor_plat')
                    ->label('Nomor Plat')
                    ->searchable(),

                TextColumn::make('nomor_rangka')
                    ->label('Nomor Rangka')
                    ->searchable(),

                TextColumn::make('nomor_mesin')
                    ->label('Nomor Mesin')
                    ->searchable(),

                TextColumn::make('merek')
                    ->label('Merek')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('model')
                    ->label('Model')
                    ->placeholder('Tidak ada')
                    ->searchable(),

                TextColumn::make('tahun')
                    ->label('Tahun')
                    ->placeholder('Tidak ada')
                    ->sortable(),

                ImageColumn::make('foto_url')
                    ->label('Foto')
                    ->placeholder('Tidak ada')
                    ->disk('public'),
            ])
            ->filters([
                MultiSelectFilter::make('merek')
                    ->options(
                        fn (RelationManager $livewire) => $livewire->getOwnerRecord()
                            ->kendaraans()
                            ->select('merek')
                            ->distinct()
                            ->pluck('merek', 'merek')
                    )
                    ->searchable(),
            ])
            ->headerActions([
                //
            ])
            ->recordActions([
                //
            ])
            ->toolbarActions([
                //
            ]);
    }
}
