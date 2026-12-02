<?php

namespace App\Http\Requests;

use App\Models\DaftarHadir;
use App\Models\Kader;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi pembaruan status daftar hadir balita oleh kader (PBI-15, PSKC-15).
 */
class UpdateDaftarHadirRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        if (! $user || ! $user->isKader()) {
            return false;
        }

        $kader = Kader::where('user_id', $user->id)->first();
        /** @var DaftarHadir|null $daftarHadir */
        $daftarHadir = $this->route('daftar_hadir');

        if (! $kader || ! $daftarHadir) {
            return false;
        }

        $daftarHadir->loadMissing('jadwal');

        return (int) $daftarHadir->jadwal?->posyandu_id === (int) $kader->posyandu_id;
    }

    /**
     * @return array<string, array<int, string>|string>
     */
    public function rules(): array
    {
        return [
            'hadir' => ['required', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'hadir.required' => 'Status kehadiran wajib dipilih.',
            'hadir.boolean' => 'Status kehadiran tidak valid.',
        ];
    }
}
