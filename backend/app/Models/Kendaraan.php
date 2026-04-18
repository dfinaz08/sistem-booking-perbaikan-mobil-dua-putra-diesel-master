<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kendaraan extends Model
{
    use HasFactory;

    protected $fillable = [
        'pelanggan_id',
        'nomor_plat',
        'nomor_rangka',
        'nomor_mesin',
        'merek',
        'model',
        'tahun',
        'foto_url',
    ];

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class);
    }

    public function bookingInspeksis(): HasMany
    {
        return $this->hasMany(BookingInspeksi::class);
    }
}
