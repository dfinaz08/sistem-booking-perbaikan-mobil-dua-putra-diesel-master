<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookingInspeksiResource extends JsonResource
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
            'pelanggan_id' => $this->pelanggan_id,
            'kendaraan_id' => $this->kendaraan_id,
            'keluhan' => $this->keluhan,
            'jadwal_inspeksi' => $this->jadwal_inspeksi,
            'status' => $this->status->value,
            'kendaraan' => new KendaraanResource($this->whenLoaded('kendaraan')),
            'hasil_inspeksi' => new HasilInspeksiResource($this->whenLoaded('hasilInspeksi')),
        ];
    }
}
