<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sparepart extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode',
        'nama',
        'merek',
        'foto_url',
        'model_kendaraan',
        'tahun_kendaraan',
        'material',
        'ukuran',
        'nomor_part_oe',
        'nomor_part_alternatif',
        'deskripsi',
        'harga_beli',
        'harga_jual',
        'stok',
    ];

    protected $casts = [
        'harga_beli' => 'float',
        'harga_jual' => 'float',
    ];

    public function perbaikanJasaSpareparts(): HasMany
    {
        return $this->hasMany(PerbaikanJasaSparepart::class);
    }
}
