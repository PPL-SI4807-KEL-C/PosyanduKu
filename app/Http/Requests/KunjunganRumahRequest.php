<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KunjunganRumahRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'balita_id' => ['required', 'exists:balita,id'],
            'tanggal'   => ['required', 'date', 'before_or_equal:today'],
            'tujuan'    => ['required', Rule::in(['tidak_hadir', 'edukasi'])],
            'hasil'     => ['required', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'balita_id.required' => 'Balita wajib dipilih.',
            'balita_id.exists'   => 'Data balita tidak ditemukan.',
            'tanggal.before_or_equal' => 'Tanggal kunjungan tidak boleh di masa depan.',
            'hasil.required'     => 'Hasil kunjungan wajib diisi.',
        ];
    }

    public function attributes(): array
    {
        return [
            'balita_id' => 'balita',
            'tanggal'   => 'tanggal kunjungan',
            'tujuan'    => 'tujuan kunjungan',
            'hasil'     => 'hasil kunjungan',
        ];
    }
}

