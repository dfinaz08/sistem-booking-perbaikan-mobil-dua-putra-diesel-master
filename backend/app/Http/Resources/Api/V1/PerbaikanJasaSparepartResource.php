<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PerbaikanJasaSparepartResource extends JsonResource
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
            'perbaikan_jasa_id' => $this->perbaikan_jasa_id,
            'sparepart_id' => $this->sparepart_id,
            'jumlah' => $this->jumlah,
            'harga_satuan' => $this->harga_satuan,
            'total_harga' => $this->total_harga,
            'sparepart' => new SparepartResource($this->whenLoaded('sparepart')),
        ];
    }
}
