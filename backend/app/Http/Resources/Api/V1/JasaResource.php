<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class JasaResource extends JsonResource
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
            'foto_url' => Storage::url($this?->foto_url),
            'deskripsi' => $this?->deskripsi,
            'durasi_pengerjaan' => $this->durasi_pengerjaan,
            'biaya' => $this->biaya,
            'garansi' => $this?->garansi,
        ];
    }
}
