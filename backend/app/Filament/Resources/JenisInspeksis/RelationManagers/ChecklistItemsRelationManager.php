<?php

namespace App\Filament\Resources\JenisInspeksis\RelationManagers;

use App\Models\ChecklistItem;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Validation\Rules\Unique;

class ChecklistItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'checklistItems';

    protected static ?string $title = 'Checklist Item';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail Item Pengecekan')
                    ->description('Definisikan bagian spesifik yang akan diperiksa.')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('kode')
                                    ->label('Kode Item Pengecekan')
                                    ->placeholder('Contoh: REM-001-KMP')
                                    ->helperText('Kode unik untuk identifikasi item pengecekan spesifik.')
                                    ->required()
                                    ->unique(ignoreRecord: true)
                                    ->minLength(3)
                                    ->maxLength(255)
                                    ->autofocus(fn (?ChecklistItem $record) => empty($record)),

                                TextInput::make('nama')
                                    ->label('Nama Item Pengecekan')
                                    ->required()
                                    ->minLength(3)
                                    ->maxLength(255),
                            ]),

                        Textarea::make('keterangan')
                            ->label('Catatan & Nilai Ideal')
                            ->placeholder('Catatan tambahan, nilai standar, atau ambang batas ideal yang harus dicapai.')
                            ->nullable()
                            ->rows(4),
                    ])
                    ->columnSpanFull(),

                Section::make('Prosedur & Metodologi Teknis')
                    ->description('Panduan yang memberikan instruksi tentang cara melakukan pemeriksaan item ini.')
                    ->schema([
                        Textarea::make('metode')
                            ->label('Metode Pengecekan (SOP)')
                            ->placeholder('Langkah-langkah yang harus dilakukan saat melakukan pemeriksaan.')
                            ->required()
                            ->minLength(3)
                            ->rows(4)
                            ->columnSpanFull(),

                        TextInput::make('alat')
                            ->label('Alat yang Dibutuhkan')
                            ->placeholder('Contoh: Jangka Sorong, Multimeter')
                            ->nullable()
                            ->maxLength(255)
                            ->datalist(
                                ChecklistItem::select('alat')
                                    ->distinct()
                                    ->take(10)
                                    ->pluck('alat')
                            ),
                    ])
                    ->columnSpanFull()
                    ->columns(2),

                Section::make('Pengaturan Alur Kerja')
                    ->description('Kontrol tampilan dan kewajiban pengisian bagian pengecekan ini.')
                    ->schema([
                        TextInput::make('urutan')
                            ->label('Nomor Urut')
                            ->helperText('Posisi item pengecekan dalam daftar checklist.')
                            ->required()
                            ->numeric()
                            ->rules(
                                fn (RelationManager $livewire, ?ChecklistItem $record) => (new Unique(ChecklistItem::class, 'urutan'))
                                    ->where('jenis_inspeksi_id', $livewire->getOwnerRecord()->id)
                                    ->ignore($record?->id)
                            )
                            ->default(
                                fn (RelationManager $livewire) => $livewire->getOwnerRecord()
                                    ->checklistItems()
                                    ->max('urutan') + 1
                            ),

                        Toggle::make('wajib_diisi')
                            ->label('Wajib Diisi')
                            ->helperText('Atur jika mekanik wajib memberikan nilai atau hasil untuk item pengecekan ini.')
                            ->required()
                            ->default(true),

                        Toggle::make('ditampilkan')
                            ->label('Status Tampil')
                            ->helperText('Kontrol apakah item pengecekan ini aktif dan terlihat di form inspeksi.')
                            ->required()
                            ->default(true),
                    ])
                    ->columnSpanFull()
                    ->columns(3),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('nama')
            ->columns([
                TextColumn::make('kode')
                    ->label('Kode Checklist')
                    ->searchable(),

                TextColumn::make('nama')
                    ->label('Nama Bagian')
                    ->searchable(),

                TextColumn::make('alat')
                    ->label('Alat')
                    ->placeholder('Tidak ada'),

                TextColumn::make('urutan')
                    ->label('Urutan')
                    ->sortable(),

                IconColumn::make('wajib_diisi')
                    ->label('Wajib Diisi'),

                IconColumn::make('ditampilkan')
                    ->label('Ditampilkan'),
            ])
            ->filters([
                TernaryFilter::make('wajib_diisi')
                    ->label('Wajib Diisi'),

                TernaryFilter::make('ditampilkan')
                    ->label('Ditampilkan'),
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('id', 'desc');
    }
}
