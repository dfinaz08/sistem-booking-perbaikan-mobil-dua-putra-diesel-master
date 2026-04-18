<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ChecklistItem extends Model
{
    protected $fillable = [
        'kode',
        'nama',
        'keterangan',
        'metode',
        'alat',
        'urutan',
        'wajib_diisi',
        'ditampilkan',
    ];

    protected $casts = [
        'wajib_diisi' => 'boolean',
        'ditampilkan' => 'boolean',
    ];

    public function jenisInspeksi(): BelongsTo
    {
        return $this->belongsTo(JenisInspeksi::class);
    }

    public function hasilChecklists(): HasMany
    {
        return $this->hasMany(HasilChecklist::class);
    }
}
