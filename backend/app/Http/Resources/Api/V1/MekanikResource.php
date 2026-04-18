<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class MekanikResource extends JsonResource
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
            'kode' => $this->kode,
            'nama' => $this->nama,
            'telepon' => $this->telepon,
            'foto_url' => $this->foto_url ? Storage::url($this->foto_url) : null,
            'spesialisasi' => $this->spesialisasi,
            'kapasitas_harian' => $this->kapasitas_harian,
            'status_kerja' => $this->status_kerja,
        ];
    }
}
