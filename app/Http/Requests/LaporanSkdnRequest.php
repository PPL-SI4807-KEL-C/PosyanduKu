<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LaporanSkdnRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $laporanId = $this->route('laporan_skdn')?->id;

        return [
            'bulan' => ['required', 'integer', 'between:1,12'],
            'tahun' => ['required', 'integer', 'min:2020', 'max:' . (date('Y') + 1)],
            's'     => ['required', 'integer', 'min:0'],
            'k'     => ['required', 'integer', 'min:0', 'lte:s'],
            'd'     => ['required', 'integer', 'min:0', 'lte:s'],
            'n'     => ['required', 'integer', 'min:0', 'lte:d'],
        ];
    }

    public function messages(): array
    {
        return [
            'k.lte' => 'Nilai K (punya KMS) tidak boleh melebihi S (sasaran).',
            'd.lte' => 'Nilai D (datang ditimbang) tidak boleh melebihi S (sasaran).',
            'n.lte' => 'Nilai N (berat naik) tidak boleh melebihi D (datang ditimbang).',
            'bulan.between' => 'Bulan harus antara 1 sampai 12.',
        ];
    }

    public function attributes(): array
    {
        return [
            's' => 'S (sasaran)',
            'k' => 'K (punya KMS)',
            'd' => 'D (datang ditimbang)',
            'n' => 'N (berat naik)',
        ];
    }
}

