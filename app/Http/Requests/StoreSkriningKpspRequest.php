<?php

namespace App\Http\Requests;

use App\Models\SkriningKpsp;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSkriningKpspRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * Pembatasan role kader dipasang di route setelah autentikasi (FR-08) tersedia.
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
            // Kader hanya boleh mencatat balita di posyandunya sendiri.
            'balita_id' => ['required', Rule::exists('balita', 'id')->where('posyandu_id', $this->user()?->kader?->posyandu_id)],
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
            'kelompok_usia_bulan' => ['required', Rule::in(SkriningKpsp::KELOMPOK_USIA)],
            'jumlah_ya' => ['required', 'integer', 'min:0', 'max:10'],
            'catatan' => ['nullable', 'string', 'max:255'],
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
            'tanggal.required' => 'Tanggal skrining wajib diisi.',
            'tanggal.before_or_equal' => 'Tanggal skrining tidak boleh di masa depan.',
            'kelompok_usia_bulan.required' => 'Kelompok usia KPSP wajib dipilih.',
            'kelompok_usia_bulan.in' => 'Kelompok usia KPSP yang dipilih tidak valid.',
            'jumlah_ya.required' => 'Jumlah jawaban "ya" wajib diisi.',
            'jumlah_ya.integer' => 'Jumlah jawaban "ya" harus berupa angka.',
            'jumlah_ya.min' => 'Jumlah jawaban "ya" minimal 0.',
            'jumlah_ya.max' => 'Jumlah jawaban "ya" maksimal 10.',
        ];
    }
}
