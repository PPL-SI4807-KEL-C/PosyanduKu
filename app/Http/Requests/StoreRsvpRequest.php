<?php

namespace App\Http\Requests;

use App\Models\Balita;
use App\Models\JadwalPosyandu;
use App\Models\OrangTua;
use App\Models\Rsvp;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * Validasi form pengisian RSVP kehadiran oleh orang tua (PBI-14, PSKC-14).
 */
class StoreRsvpRequest extends FormRequest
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
            'jadwal_id' => [
                'required',
                'integer',
                'exists:jadwal_posyandu,id',
            ],
            'balita_id' => [
                'required',
                'integer',
                'exists:balita,id',
                Rule::unique('rsvp')->where(fn ($query) => $query->where('jadwal_id', $this->jadwal_id)
                    ->where('balita_id', $this->balita_id)),
            ],
            'status' => [
                'required',
                Rule::in([Rsvp::STATUS_HADIR, Rsvp::STATUS_TIDAK_HADIR]),
            ],
            'catatan' => [
                'nullable',
                'string',
                'max:255',
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'jadwal_id.required' => 'Pilihan jadwal kegiatan wajib dipilih.',
            'jadwal_id.exists' => 'Jadwal kegiatan tidak valid atau tidak ditemukan.',
            'balita_id.required' => 'Data balita wajib dipilih.',
            'balita_id.exists' => 'Data balita tidak ditemukan.',
            'balita_id.unique' => 'RSVP kehadiran untuk anak ini pada jadwal tersebut sudah pernah dibuat.',
            'status.required' => 'Status kehadiran (hadir / tidak hadir) wajib dipilih.',
            'status.in' => 'Status kehadiran tidak valid.',
            'catatan.max' => 'Catatan maksimal 255 karakter.',
        ];
    }

    /**
     * Validasi bisnis lanjutan: kepemilikan balita & batas waktu H-1.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v) {
            if ($this->filled('jadwal_id')) {
                $jadwal = JadwalPosyandu::find($this->jadwal_id);

                if ($jadwal) {
                    if (! $jadwal->isDijadwalkan()) {
                        $v->errors()->add('jadwal_id', 'Jadwal posyandu ini telah dibatalkan atau selesai.');
                    } elseif (! today()->lt($jadwal->tanggal)) {
                        $v->errors()->add('jadwal_id', 'Konfirmasi kehadiran (RSVP) hanya dapat dilakukan maksimal H-1 sebelum hari kegiatan posyandu.');
                    }
                }
            }

            if ($this->filled('balita_id') && auth()->check()) {
                $user = auth()->user();
                $orangTua = OrangTua::where('user_id', $user->id)->first();

                if ($orangTua) {
                    $balita = Balita::where('id', $this->balita_id)
                        ->where('orang_tua_id', $orangTua->id)
                        ->first();

                    if (! $balita) {
                        $v->errors()->add('balita_id', 'Balita yang dipilih bukan merupakan anak Anda.');
                    }
                }
            }
        });
    }
}
