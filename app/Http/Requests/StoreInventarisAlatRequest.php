<?php

namespace App\Http\Requests;

use App\Models\InventarisAlat;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi tambah alat inventaris (PBI-03, PSKC-3). Hak akses kader dipasang di route.
 */
class StoreInventarisAlatRequest extends FormRequest
{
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
            'nama' => ['required', 'string', 'max:100'],
            'jenis' => ['required', 'string', 'max:50'],
            'jumlah' => ['required', 'integer', 'min:1', 'max:999'],
            'kondisi' => ['required', Rule::in(InventarisAlat::KONDISI)],
            'tanggal_kalibrasi' => ['nullable', 'date', 'before_or_equal:today'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama.required' => 'Nama alat wajib diisi.',
            'nama.max' => 'Nama alat maksimal 100 karakter.',
            'jenis.required' => 'Jenis alat wajib diisi.',
            'jenis.max' => 'Jenis alat maksimal 50 karakter.',
            'jumlah.required' => 'Jumlah alat wajib diisi.',
            'jumlah.integer' => 'Jumlah alat harus berupa bilangan bulat.',
            'jumlah.min' => 'Jumlah alat minimal 1.',
            'jumlah.max' => 'Jumlah alat maksimal 999.',
            'kondisi.required' => 'Kondisi alat wajib dipilih.',
            'kondisi.in' => 'Kondisi alat harus baik atau rusak.',
            'tanggal_kalibrasi.date' => 'Tanggal kalibrasi tidak valid.',
            'tanggal_kalibrasi.before_or_equal' => 'Tanggal kalibrasi tidak boleh di masa depan.',
        ];
    }
}
