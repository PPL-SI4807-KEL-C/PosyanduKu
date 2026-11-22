<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDataKelahiranRequest extends FormRequest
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
        return [
            'berat_lahir_gram' => ['required', 'integer', 'min:500', 'max:7000'],
            'panjang_lahir_cm' => ['required', 'numeric', 'min:20', 'max:70'],
            'usia_kehamilan_minggu' => ['required', 'integer', 'min:20', 'max:45'],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'berat_lahir_gram.required' => 'Berat lahir wajib diisi.',
            'berat_lahir_gram.integer' => 'Berat lahir harus berupa angka bulat dalam gram.',
            'berat_lahir_gram.min' => 'Berat lahir minimal 500 gram.',
            'berat_lahir_gram.max' => 'Berat lahir maksimal 7.000 gram.',
            'panjang_lahir_cm.required' => 'Panjang lahir wajib diisi.',
            'panjang_lahir_cm.numeric' => 'Panjang lahir harus berupa angka dalam cm.',
            'panjang_lahir_cm.min' => 'Panjang lahir minimal 20 cm.',
            'panjang_lahir_cm.max' => 'Panjang lahir maksimal 70 cm.',
            'usia_kehamilan_minggu.required' => 'Usia kehamilan wajib diisi.',
            'usia_kehamilan_minggu.integer' => 'Usia kehamilan harus berupa angka bulat dalam minggu.',
            'usia_kehamilan_minggu.min' => 'Usia kehamilan minimal 20 minggu.',
            'usia_kehamilan_minggu.max' => 'Usia kehamilan maksimal 45 minggu.',
            'tempat_lahir.max' => 'Tempat lahir maksimal 100 karakter.',
        ];
    }
}
