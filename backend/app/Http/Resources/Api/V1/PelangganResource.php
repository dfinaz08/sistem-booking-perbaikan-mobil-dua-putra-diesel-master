<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class PelangganResource extends JsonResource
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
            'nama' => $this->name,
            'email' => $this->email,
            'foto_url' => $this->pelanggan->foto_url ? Storage::url($this->pelanggan->foto_url) : null,
            'alamat' => $this->pelanggan->alamat,
            'telepon' => $this->pelanggan->telepon,
            'status' => $this->pelanggan->status,
        ];
    }
}
