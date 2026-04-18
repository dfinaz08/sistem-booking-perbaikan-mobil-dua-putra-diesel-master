<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisInspeksi extends Model
{
    protected $fillable = [
        'kode',
        'nama',
        'deskripsi',
        'urutan',
        'ditampilkan',
    ];

    protected $casts = [
        'ditampilkan' => 'boolean',
    ];

    public function checklistItems(): HasMany
    {
        return $this->hasMany(ChecklistItem::class);
    }
}
