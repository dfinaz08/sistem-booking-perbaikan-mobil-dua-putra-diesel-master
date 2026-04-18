<?php

namespace App\Models;

use App\Enums\PembayaranStatus;
use App\Enums\PembayaranTipe;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    protected $fillable = [
        'jadwal_perbaikan_id',
        'order_id',
        'transaction_id',
        'payment_type',
        'va_number',
        'gross_amount',
        'tipe',
        'status',
    ];

    protected $casts = [
        'gross_amount' => 'float',
        'tipe' => PembayaranTipe::class,
        'status' => PembayaranStatus::class,
    ];

    public function jadwalPerbaikan(): BelongsTo
    {
        return $this->belongsTo(JadwalPerbaikan::class);
    }
}
