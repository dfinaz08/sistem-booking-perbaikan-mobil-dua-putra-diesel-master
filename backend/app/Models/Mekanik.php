<?php

namespace App\Models;

use App\Enums\MekanikStatusKerja;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mekanik extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode',
        'nama',
        'telepon',
        'foto_url',
        'spesialisasi',
        'kapasitas_harian',
        'status_kerja',
    ];

    protected $casts = [
        'status_kerja' => MekanikStatusKerja::class,
    ];

    public function jadwalPerbaikan(): HasMany
    {
        return $this->hasMany(JadwalPerbaikan::class);
    }

    public function nama(): Attribute
    {
        return Attribute::make(
            fn ($value) => "$value Test"
        );
    }
}
