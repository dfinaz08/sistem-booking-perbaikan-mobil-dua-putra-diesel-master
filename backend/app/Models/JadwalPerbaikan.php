<?php

namespace App\Models;

use App\Enums\JadwalPerbaikanStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JadwalPerbaikan extends Model
{
    protected $fillable = [
        'hasil_inspeksi_id',
        'mekanik_id',
        'tanggal_mulai',
        'tanggal_selesai',
        'status',
    ];

    protected $casts = [
        'tanggal_mulai' => 'datetime',
        'tanggal_selesai' => 'datetime',
        'status' => JadwalPerbaikanStatus::class,
    ];

    public function hasilInspeksi(): BelongsTo
    {
        return $this->belongsTo(HasilInspeksi::class);
    }

    public function mekanik(): BelongsTo
    {
        return $this->belongsTo(Mekanik::class);
    }

    public function perbaikanJasa(): HasMany
    {
        return $this->hasMany(PerbaikanJasa::class);
    }

    public function pembayarans(): HasMany
    {
        return $this->hasMany(Pembayaran::class);
    }
}
