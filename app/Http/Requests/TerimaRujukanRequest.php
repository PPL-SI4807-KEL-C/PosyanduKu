<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TerimaRujukanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'tanggal_penanganan' => ['required', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'tanggal_penanganan.required' => 'Tanggal penanganan wajib diisi saat menerima rujukan.',
            'tanggal_penanganan.date' => 'Tanggal penanganan harus berupa tanggal yang valid.',
        ];
    }
}
