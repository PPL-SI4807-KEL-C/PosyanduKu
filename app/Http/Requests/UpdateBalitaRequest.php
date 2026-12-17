<?php

namespace App\Http\Requests;

use App\Models\Balita;
use Illuminate\Validation\Rule;

class UpdateBalitaRequest extends BalitaRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            ...$this->baseRules(),
            'status' => ['required', Rule::in([Balita::STATUS_AKTIF, Balita::STATUS_ARSIP])],
            'alasan_arsip' => ['required_if:status,arsip', 'nullable', 'string', 'max:255'],
        ];
    }

    protected function harusCekBatasUmur(): bool
    {
        return $this->input('status') === Balita::STATUS_AKTIF;
    }

    protected function pesanBatasUmur(): string
    {
        return 'Umur balita aktif maksimal 59 bulan. Ubah status menjadi Arsip jika sudah berusia 5 tahun.';
    }
}
