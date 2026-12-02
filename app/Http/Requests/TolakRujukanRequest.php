<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TolakRujukanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'catatan_bidan' => ['required', 'string', 'max:5000'],
        ];
    }

    public function messages(): array
    {
        return [
            'catatan_bidan.required' => 'Catatan wajib diisi saat menolak rujukan.',
            'catatan_bidan.max' => 'Catatan bidan maksimal 5.000 karakter.',
        ];
    }
}
