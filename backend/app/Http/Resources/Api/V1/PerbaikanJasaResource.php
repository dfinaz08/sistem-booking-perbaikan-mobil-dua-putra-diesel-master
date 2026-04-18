<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PerbaikanJasaResource extends JsonResource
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
            'jadwal_perbaikan_id' => $this->jadwal_perbaikan_id,
            'jasa_id' => $this->jasa_id,
            'biaya' => $this->biaya,
            'status' => $this->status->value,
            'jasa' => new JasaResource($this->whenLoaded('jasa')),
            'perbaikan_jasa_spareparts' => PerbaikanJasaSparepartResource::collection($this->whenLoaded('perbaikanJasaSpareparts')),
        ];
    }
}
