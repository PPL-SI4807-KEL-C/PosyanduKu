<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePemeriksaanRequest extends FormRequest
{
    /**
     * Pembatasan role kader dipasang di route (middleware role:kader).
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // Kader hanya boleh mencatat balita di posyandunya sendiri.
            'balita_id' => ['required', Rule::exists('balita', 'id')->where('posyandu_id', $this->user()?->kader?->posyandu_id)],
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
            'berat' => ['required', 'numeric', 'min:0.1', 'max:50'],
            'tinggi' => ['required', 'numeric', 'min:1', 'max:200'],
            'lingkar_kepala' => ['nullable', 'numeric', 'min:1', 'max:60'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'balita_id.required' => 'Balita wajib dipilih.',
            'balita_id.exists' => 'Balita yang dipilih tidak ditemukan di posyandu Anda.',
            'tanggal.required' => 'Tanggal pemeriksaan wajib diisi.',
            'tanggal.before_or_equal' => 'Tanggal pemeriksaan tidak boleh di masa depan.',
            'berat.required' => 'Berat badan wajib diisi.',
            'berat.numeric' => 'Berat badan harus berupa angka.',
            'berat.min' => 'Berat badan minimal 0,1 kg.',
            'berat.max' => 'Berat badan maksimal 50 kg.',
            'tinggi.required' => 'Tinggi badan wajib diisi.',
            'tinggi.numeric' => 'Tinggi badan harus berupa angka.',
            'tinggi.min' => 'Tinggi badan minimal 1 cm.',
            'tinggi.max' => 'Tinggi badan maksimal 200 cm.',
            'lingkar_kepala.numeric' => 'Lingkar kepala harus berupa angka.',
        ];
    }
}
