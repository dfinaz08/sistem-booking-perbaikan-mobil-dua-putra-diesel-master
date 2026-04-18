<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class SparepartResource extends JsonResource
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
            'merek' => $this->merek,
            'foto_url' => Storage::url($this?->foto_url),
            'model_kendaraan' => $this->model_kendaraan,
            'tahun_kendaraan' => $this->tahun_kendaraan,
            'material' => $this->material,
            'ukuran' => $this->ukuran,
            'nomor_part_oe' => $this->nomor_part_oe,
            'nomor_part_alternatif' => $this->nomor_part_alternatif,
            'deskripsi' => $this?->deskripsi,
            'harga_beli' => $this->harga_beli,
            'harga_jual' => $this->harga_jual,
            'stok' => $this->stok,
        ];
    }
}
