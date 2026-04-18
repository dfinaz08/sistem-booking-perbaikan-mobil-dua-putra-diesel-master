<?php

namespace App\Filament\Resources\Mekaniks\Schemas;

use App\Enums\MekanikStatusKerja;
use App\Models\Jasa;
use App\Models\Mekanik;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class MekanikForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Dasar')
                    ->description('Detail identitas dan kontak pribadi mekanik.')
                    ->schema([
                        TextInput::make('kode')
                            ->label('Kode Mekanik')
                            ->placeholder('Contoh: MEK-001')
                            ->helperText('Kode unik identifikasi mekanik di bengkel.')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->minLength(3)
                            ->maxLength(255)
                            ->autofocus(fn (?Mekanik $record) => empty($record)),

                        TextInput::make('nama')
                            ->label('Nama Lengkap')
                            ->required()
                            ->minLength(3)
                            ->maxLength(255),

                        TextInput::make('telepon')
                            ->label('Nomor Telepon')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->tel(),

                        FileUpload::make('foto_url')
                            ->label('Foto Profil')
                            ->helperText('Foto wajah/identitas untuk arsip dan tampilan.')
                            ->nullable()
                            ->image()
                            ->imageEditor()
                            ->directory('foto-mekanik')
                            ->disk('public')
                            ->visibility('public'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('Keahlian & Penugasan')
                    ->description('Pengaturan spesialisasi dan batas kapasitas kerja harian.')
                    ->schema([
                        TextInput::make('spesialisasi')
                            ->label('Spesialisasi')
                            ->helperText('Bidang keahlian utama mekanik')
                            ->nullable()
                            ->maxLength(255)
                            ->datalist(Jasa::select('nama')->distinct()->take(10)->pluck('nama')),

                        TextInput::make('kapasitas_harian')
                            ->label('Kapasitas Harian')
                            ->helperText('Maksimal jumlah pekerjaan (job) yang bisa ditangani per hari.')
                            ->required()
                            ->numeric()
                            ->minValue(0),

                        Select::make('status_kerja')
                            ->label('Status Kerja')
                            ->options(MekanikStatusKerja::options())
                            ->required()
                            ->default(MekanikStatusKerja::Aktif),
                    ])
                    ->columnSpanFull()
                    ->columns(3),
            ]);
    }
}
