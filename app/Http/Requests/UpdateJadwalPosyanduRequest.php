<?php

namespace App\Http\Requests;

use App\Models\JadwalPosyandu;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi form edit / jadwalkan ulang agenda posyandu (PBI-13, PSKC-13).
 */
class UpdateJadwalPosyanduRequest extends FormRequest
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
            'tanggal' => ['required', 'date', 'after_or_equal:today'],
            'jam' => ['required', 'date_format:H:i'],
            'lokasi' => ['required', 'string', 'max:255'],
            'kegiatan' => ['required', 'string', 'max:1000'],
            'status' => ['sometimes', Rule::in([JadwalPosyandu::STATUS_DIJADWALKAN, JadwalPosyandu::STATUS_DIBATALKAN])],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'tanggal.required' => 'Tanggal kegiatan wajib diisi.',
            'tanggal.date' => 'Format tanggal kegiatan tidak valid.',
            'tanggal.after_or_equal' => 'Tanggal kegiatan tidak boleh di masa lampau.',
            'jam.required' => 'Jam kegiatan wajib diisi.',
            'jam.date_format' => 'Format jam kegiatan harus berupa JJ:MM (contoh: 08:30).',
            'lokasi.required' => 'Lokasi kegiatan wajib diisi.',
            'lokasi.max' => 'Lokasi kegiatan maksimal 255 karakter.',
            'kegiatan.required' => 'Deskripsi kegiatan wajib diisi.',
            'kegiatan.max' => 'Deskripsi kegiatan maksimal 1000 karakter.',
            'status.in' => 'Status kegiatan tidak valid.',
        ];
    }
}
