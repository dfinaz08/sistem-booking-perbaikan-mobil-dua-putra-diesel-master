<?php

namespace App\Http\Requests\Api\V1;

use App\Models\Kendaraan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreKendaraanRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nomor_plat' => ['required', Rule::unique(Kendaraan::class)],
            'nomor_rangka' => ['required', Rule::unique(Kendaraan::class)],
            'nomor_mesin' => ['required', Rule::unique(Kendaraan::class)],
            'merek' => ['required'],
            'model' => ['nullable'],
            'tahun' => ['nullable', 'numeric'],
            'foto_url' => ['required', 'image'],
        ];
    }
}
