<?php

namespace App\Http\Requests;

use App\Models\OrangTua;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateOrangTuaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'kader';
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var OrangTua $orangTua */
        $orangTua = $this->route('orang_tua');

        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => [
                'required',
                'email',
                'max:100',
                Rule::unique('users', 'email')->ignore($orangTua->user_id),
            ],
            'telepon' => ['required', 'string', 'max:20'],
            'alamat' => ['required', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap orang tua/wali wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah digunakan akun lain.',
            'telepon.required' => 'Nomor telepon wajib diisi.',
            'alamat.required' => 'Alamat lengkap wajib diisi.',
        ];
    }
}
