<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class JawabKonsultasiRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'jawaban' => ['required', 'string', 'max:5000'],
        ];
    }

    public function messages(): array
    {
        return [
            'jawaban.required' => 'Jawaban bidan wajib diisi.',
            'jawaban.max' => 'Jawaban maksimal 5.000 karakter.',
        ];
    }
}
