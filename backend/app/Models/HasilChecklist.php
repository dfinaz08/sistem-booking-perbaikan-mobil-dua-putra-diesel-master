<?php

namespace App\Models;

use App\Enums\HasilChecklistStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HasilChecklist extends Model
{
    protected $fillable = [
        'hasil_inspeksi_id',
        'checklist_item_id',
        'status',
        'catatan',
    ];

    protected $casts = [
        'status' => HasilChecklistStatus::class,
    ];

    public function hasilInspeksi(): BelongsTo
    {
        return $this->belongsTo(HasilInspeksi::class);
    }

    public function checklistItem(): BelongsTo
    {
        return $this->belongsTo(ChecklistItem::class);
    }
}
