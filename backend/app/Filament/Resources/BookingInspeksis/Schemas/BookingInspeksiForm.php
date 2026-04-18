<?php

namespace App\Filament\Resources\BookingInspeksis\Schemas;

use App\Enums\HasilChecklistStatus;
use App\Models\Jasa;
use App\Models\JenisInspeksi;
use App\Models\Mekanik;
use App\Models\Sparepart;
use Closure;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Collection;

class BookingInspeksiForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                self::dapatkanGrupChecklist(),

                Section::make('Detail Perbaikan')
                    ->description('Lengkapi informasi mengenai jasa dan sparepart yang dibutuhkan untuk perbaikan ini.')
                    ->schema([self::dapatkanRepeaterJasa()]),

                Section::make('Catatan & Penanggung Jawab Inspeksi')
                    ->description('Lorem ipsum dolor sit amet consectetur adipisicing elit. Cumque, in.')
                    ->schema([
                        Select::make('mekanik_id')
                            ->label('Mekanik yang Menangani')
                            ->options(Mekanik::pluck('nama', 'id')->toArray())
                            ->required()
                            ->searchable(),

                        Textarea::make('catatan')
                            ->nullable()
                            ->rows(3),
                    ]),
            ]);
    }

    protected static function dapatkanGrupChecklist(): Group
    {
        $jenisInspeksi = JenisInspeksi::with('checklistItems')
            ->orderBy('urutan')
            ->where('ditampilkan', true)
            ->get();

        return Group::make([
            Section::make('Detail Hasil Inspeksi')
                ->description('Isi status pemeriksaan dan berikan catatan jika diperlukan.')
                ->schema(
                    $jenisInspeksi->map(function (JenisInspeksi $jenis, int $index): ?Section {
                        $checklistItems = $jenis->checklistItems->where('ditampilkan', true);

                        if ($checklistItems->isEmpty()) {
                            return null;
                        }

                        return Section::make($jenis->nama)
                            ->description($jenis->deskripsi)
                            ->schema([
                                Repeater::make($index)
                                    ->hiddenLabel()
                                    ->defaultItems(0)
                                    ->disableItemCreation()
                                    ->disableItemDeletion()
                                    ->disableItemMovement()
                                    ->schema(self::dapatkanSkemaRepeaterChecklistInspeksi())
                                    ->afterStateHydrated(self::dapatkanLogikaInisialisasiChecklistInspeksi($checklistItems)),
                            ])->collapsible();
                    })->filter()->all()
                )->columnSpanFull(),
        ])
            ->key('hasil_checklist')
            ->statePath('hasil_checklist')
            ->columnSpanFull();
    }

    protected static function dapatkanSkemaRepeaterChecklistInspeksi(): array
    {
        return [
            Grid::make(12)
                ->schema([
                    Hidden::make('id'),
                    Hidden::make('wajib_diisi'),

                    Placeholder::make('nama')
                        ->label('Nama Bagian Inspeksi')
                        ->columnSpan(4),

                    Radio::make('status')
                        ->label('Hasil')
                        ->options(HasilChecklistStatus::options())
                        ->inline()
                        ->required(fn (Get $get): bool => $get('wajib_diisi'))
                        ->columnSpan(5),

                    Textarea::make('catatan')
                        ->label('Catatan Tambahan')
                        ->placeholder('Masukkan detail perbaikan')
                        ->rows(1)
                        ->columnSpan(3),
                ]),
        ];
    }

    protected static function dapatkanLogikaInisialisasiChecklistInspeksi(Collection $checklistItems): Closure
    {
        return function (Repeater $component, array $state) use ($checklistItems) {
            $idItemYangAda = collect($state)->pluck('id')->toArray();
            $stateBaru = [];

            foreach ($checklistItems as $item) {
                if (! in_array($item->id, $idItemYangAda)) {
                    $stateBaru[] = [
                        'id' => $item->id,
                        'nama' => $item->nama,
                        'wajib_diisi' => $item->wajib_diisi,
                        'status' => HasilChecklistStatus::TidakDiperiksa,
                    ];
                }
            }
            $component->state($stateBaru);
        };
    }

    protected static function dapatkanRepeaterJasa(): Repeater
    {
        $opsiJasa = Jasa::pluck('nama', 'id')->toArray();

        return Repeater::make('perbaikan_jasa')
            ->hiddenLabel()
            ->disableItemMovement()
            ->collapsible()
            ->schema([
                Select::make('id')
                    ->label('Jasa yang Digunakan')
                    ->options($opsiJasa)
                    ->required(),

                self::dapatkanRepeaterSparepart(),
            ]);
    }

    protected static function dapatkanRepeaterSparepart(): Repeater
    {
        $opsiSparepart = Sparepart::pluck('nama', 'id')->toArray();

        return Repeater::make('perbaikan_jasa_sparepart')
            ->hiddenLabel()
            ->disableItemMovement()
            ->collapsible()
            ->schema([
                Select::make('id')
                    ->label('Sparepart yang Digunakan')
                    ->options($opsiSparepart)
                    ->reactive(),

                TextInput::make('jumlah')
                    ->placeholder('Masukkan jumlah sparepart yang digunakan')
                    ->required(fn (Get $get) => ! empty($get('id')))
                    ->numeric()
                    ->minValue(0)
                    ->suffix(fn (Get $get) => ! empty($get('id')) ? 'Maks '.Sparepart::find($get('id'))?->stok : null),
            ]);
    }
}
