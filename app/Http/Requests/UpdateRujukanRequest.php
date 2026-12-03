<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRujukanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isKader() ?? false;
    }

    public function rules(): array
    {
        return [
            'alasan' => ['required', 'string', 'max:5000'],
        ];
    }

    public function messages(): array
    {
        return [
            'alasan.required' => 'Alasan rujukan wajib diisi.',
            'alasan.max' => 'Alasan rujukan maksimal 5.000 karakter.',
        ];
    }
}
