<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ChecklistItemResource extends JsonResource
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
            'jenis_inspeksi_id' => $this->jenis_inspeksi_id,
            'kode' => $this->kode,
            'nama' => $this->nama,
            'keterangan' => $this->keterangan,
            'metode' => $this->metode,
            'alat' => $this->alat,
            'urutan' => $this->urutan,
            'wajib_diisi' => $this->wajib_diisi,
            'ditampilkan' => $this->ditampilkan,
            'jenis_inspeksi' => new JenisInspeksiResource($this->whenLoaded('jenisInspeksi')),
        ];
    }
}
