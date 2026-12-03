<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRujukanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isKader() ?? false;
    }

    public function rules(): array
    {
        return [
            'pemeriksaan_id' => [
                'required',
                'integer',
                Rule::exists('pemeriksaan', 'id')
                    ->where('berisiko_stunting', true)
                    ->whereNull('deleted_at'),
            ],
            'alasan' => ['required', 'string', 'max:5000'],
        ];
    }

    public function messages(): array
    {
        return [
            'pemeriksaan_id.required' => 'Pemeriksaan berisiko wajib dipilih.',
            'pemeriksaan_id.exists' => 'Rujukan hanya dapat dibuat dari pemeriksaan yang berisiko.',
            'alasan.required' => 'Alasan rujukan wajib diisi.',
            'alasan.max' => 'Alasan rujukan maksimal 5.000 karakter.',
        ];
    }

    public function attributes(): array
    {
        return [
            'pemeriksaan_id' => 'pemeriksaan',
            'alasan' => 'alasan rujukan',
        ];
    }
}
