<?php

namespace App\Http\Requests\Api\V1;

use App\Models\Pelanggan;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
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
            'name' => ['required'],
            'email' => ['required', 'email', Rule::unique(User::class)],
            'password' => ['required', Password::default()],
            'foto_url' => ['nullable', 'image'],
            'alamat' => ['required'],
            'telepon' => ['required', 'numeric', Rule::unique(Pelanggan::class)],
        ];
    }
}
