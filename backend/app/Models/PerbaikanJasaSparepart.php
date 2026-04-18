<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PerbaikanJasaSparepart extends Model
{
    protected $fillable = [
        'perbaikan_jasa_id',
        'sparepart_id',
        'jumlah',
        'harga_satuan',
        'total_harga',
    ];

    protected $casts = [
        'harga_satuan' => 'float',
        'total_harga' => 'float',
    ];

    public function perbaikanJasa(): BelongsTo
    {
        return $this->belongsTo(PerbaikanJasa::class);
    }

    public function sparepart(): BelongsTo
    {
        return $this->belongsTo(Sparepart::class);
    }
}
