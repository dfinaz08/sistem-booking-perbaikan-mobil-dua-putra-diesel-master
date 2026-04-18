<?php

namespace App\Models;

use App\Enums\PerbaikanJasaStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PerbaikanJasa extends Model
{
    protected $fillable = [
        'jadwal_perbaikan_id',
        'jasa_id',
        'biaya',
        'status',
    ];

    protected $casts = [
        'biaya' => 'float',
        'status' => PerbaikanJasaStatus::class,
    ];

    public function jadwalPerbaikan(): BelongsTo
    {
        return $this->belongsTo(JadwalPerbaikan::class);
    }

    public function jasa(): BelongsTo
    {
        return $this->belongsTo(Jasa::class);
    }

    public function perbaikanJasaSpareparts(): HasMany
    {
        return $this->hasMany(PerbaikanJasaSparepart::class);
    }
}
