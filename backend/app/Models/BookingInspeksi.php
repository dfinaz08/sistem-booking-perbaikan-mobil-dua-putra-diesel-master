<?php

namespace App\Models;

use App\Enums\BookingInspeksiStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class BookingInspeksi extends Model
{
    protected $fillable = [
        'pelanggan_id',
        'kendaraan_id',
        'keluhan',
        'jadwal_inspeksi',
        'status',
    ];

    protected $casts = [
        'jadwal_inspeksi' => 'datetime',
        'status' => BookingInspeksiStatus::class,
    ];

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class);
    }

    public function kendaraan(): BelongsTo
    {
        return $this->belongsTo(Kendaraan::class);
    }

    public function hasilInspeksi(): HasOne
    {
        return $this->hasOne(HasilInspeksi::class);
    }
}
