<?php

namespace App\Http\Requests\Api\V1;

use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

class StoreBookingInspeksiRequest extends FormRequest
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
            'kendaraan_id' => ['required', 'numeric'],
            'keluhan' => ['required'],
            'jadwal_inspeksi' => [
                'required',
                'date_format:Y-m-d H:i:s',
                function ($attribute, $value, $fail) {
                    $valueCarbon = Carbon::parse($value);

                    $jam = $valueCarbon->hour;
                    $menit = $valueCarbon->minute;

                    if ($jam < 8 || $jam > 16 || $menit !== 0) {
                        $fail('Jadwal inspeksi tidak valid');
                    }
                },
            ],
        ];
    }
}
