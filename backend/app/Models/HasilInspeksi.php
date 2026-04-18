<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class HasilInspeksi extends Model
{
    protected $fillable = [
        'booking_inspeksi_id',
        'catatan',
        'estimasi_biaya',
        'estimasi_durasi',
    ];

    protected $casts = [
        'estimasi_biaya' => 'float',
    ];

    public function bookingInspeksi(): BelongsTo
    {
        return $this->belongsTo(BookingInspeksi::class);
    }

    public function hasilChecklists(): HasMany
    {
        return $this->hasMany(HasilChecklist::class);
    }

    public function jadwalPerbaikan(): HasOne
    {
        return $this->hasOne(JadwalPerbaikan::class);
    }
}
