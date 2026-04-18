<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HasilChecklistResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'hasil_inspeksi_id' => $this->hasil_inspeksi_id,
            'checklist_item_id' => $this->checklist_item_id,
            'status' => $this->status,
            'catatan' => $this->catatan,
            'checklist_item' => new ChecklistItemResource($this->whenLoaded('checklistItem')),
        ];
    }
}
