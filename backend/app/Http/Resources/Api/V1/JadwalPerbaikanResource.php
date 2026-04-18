<?php

namespace App\Http\Resources\Api\V1;

use App\Models\PerbaikanJasa;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class JadwalPerbaikanResource extends JsonResource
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
            'mekanik_id' => $this->mekanik_id,
            'tanggal_mulai' => $this->tanggal_mulai,
            'tanggal_selesai' => $this->tanggal_selesai,
            'status' => $this->status,
            'mekanik' => new MekanikResource($this->whenLoaded('mekanik')),
            'perbaikan_jasa' => PerbaikanJasaResource::collection($this->whenLoaded('perbaikanJasa')),
        ];
    }
}
