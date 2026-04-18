<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jasa extends Model
{
    protected $fillable = [
        'kode',
        'nama',
        'foto_url',
        'deskripsi',
        'durasi_pengerjaan',
        'biaya',
        'garansi',
    ];

    protected $casts = [
        'biaya' => 'float',
    ];

    public function perbaikanJasas(): HasMany
    {
        return $this->hasMany(PerbaikanJasa::class);
    }
}
