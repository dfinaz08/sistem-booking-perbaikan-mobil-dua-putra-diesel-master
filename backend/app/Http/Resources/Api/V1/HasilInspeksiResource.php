<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HasilInspeksiResource extends JsonResource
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
            'booking_inspeksi_id' => $this->booking_inspeksi_id,
            'catatan' => $this->catatan ?? 'Tidak ada catatan',
            'estimasi_biaya' => $this->estimasi_biaya,
            'estimasi_durasi' => $this->estimasi_durasi,
            'daftar_hasil_checklist' => HasilChecklistResource::collection($this->whenLoaded('hasilChecklists')),
            'jadwal_perbaikan' => new JadwalPerbaikanResource($this->whenLoaded('jadwalPerbaikan')),
        ];
    }
}
