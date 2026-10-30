<?php

namespace App\Http\Requests;

use App\Models\Posyandu;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePosyanduRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * Pembatasan role admin dipasang di route setelah fitur autentikasi (FR-08) tersedia.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nama' => [
                'required',
                'string',
                'max:100',
                Rule::unique('posyandu', 'nama')
                    ->where('wilayah', $this->input('wilayah'))
                    ->ignore($this->route('posyandu')),
            ],
            'alamat' => ['required', 'string'],
            'wilayah' => ['required', 'string', 'max:100'],
            'status' => ['required', Rule::in([Posyandu::STATUS_AKTIF, Posyandu::STATUS_NONAKTIF])],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama.unique' => 'Nama posyandu sudah dipakai di wilayah ini.',
        ];
    }
}
