<?php

namespace App\Http\Requests;

use App\Models\Balita;
use App\Models\DaftarHadir;
use App\Models\JadwalPosyandu;
use App\Models\Kader;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * Validasi pencatatan daftar hadir balita oleh kader (PBI-15, PSKC-15).
 * Mendukung pencatatan satuan maupun batch presensi per jadwal kegiatan.
 */
class StoreDaftarHadirRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->isKader();
    }

    /**
     * @return array<string, array<int, mixed>|string>
     */
    public function rules(): array
    {
        $jadwalId = $this->integer('jadwal_id');

        if ($this->has('presensi')) {
            return [
                'jadwal_id' => ['required', 'integer', 'exists:jadwal_posyandu,id'],
                'presensi' => ['required', 'array', 'min:1'],
                'presensi.*' => ['nullable', 'in:0,1'],
            ];
        }

        return [
            'jadwal_id' => ['required', 'integer', 'exists:jadwal_posyandu,id'],
            'balita_id' => [
                'required',
                'integer',
                'exists:balita,id',
                Rule::unique('daftar_hadir', 'balita_id')
                    ->where(fn ($query) => $query->where('jadwal_id', $jadwalId)),
            ],
            'hadir' => ['required', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'jadwal_id.required' => 'Jadwal kegiatan wajib dipilih.',
            'jadwal_id.exists' => 'Jadwal kegiatan tidak ditemukan.',
            'balita_id.required' => 'Balita wajib dipilih.',
            'balita_id.exists' => 'Data balita tidak ditemukan.',
            'balita_id.unique' => 'Kehadiran balita ini pada jadwal tersebut sudah tercatat.',
            'hadir.required' => 'Status kehadiran wajib dipilih.',
            'hadir.boolean' => 'Status kehadiran tidak valid.',
            'presensi.required' => 'Pilih minimal satu balita untuk dicatat kehadirannya.',
            'presensi.array' => 'Format daftar presensi tidak valid.',
            'presensi.*.in' => 'Status kehadiran hanya boleh Hadir atau Tidak Hadir.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $kader = Kader::where('user_id', $this->user()?->id)->first();

            if (! $kader) {
                $validator->errors()->add('jadwal_id', 'Data profil kader tidak ditemukan.');

                return;
            }

            $jadwal = JadwalPosyandu::find($this->integer('jadwal_id'));

            if (! $jadwal || (int) $jadwal->posyandu_id !== (int) $kader->posyandu_id) {
                $validator->errors()->add('jadwal_id', 'Jadwal kegiatan bukan milik posyandu Anda.');

                return;
            }

            if ($jadwal->isDibatalkan()) {
                $validator->errors()->add('jadwal_id', 'Tidak dapat mencatat daftar hadir pada jadwal yang dibatalkan.');

                return;
            }

            if ($this->has('presensi')) {
                $this->validasiBatchPresensi($validator, $jadwal->id, (int) $kader->posyandu_id);

                return;
            }

            $balita = Balita::where('id', $this->integer('balita_id'))
                ->where('posyandu_id', $kader->posyandu_id)
                ->where('status', Balita::STATUS_AKTIF)
                ->first();

            if (! $balita) {
                $validator->errors()->add('balita_id', 'Balita tidak terdaftar aktif di posyandu Anda.');
            }
        });
    }

    private function validasiBatchPresensi(Validator $validator, int $jadwalId, int $posyanduId): void
    {
        $presensi = collect($this->input('presensi', []))
            ->filter(fn ($status) => $status !== null && $status !== '');

        if ($presensi->isEmpty()) {
            $validator->errors()->add('presensi', 'Pilih status kehadiran minimal untuk satu balita.');

            return;
        }

        $balitaIds = $presensi->keys()->map(fn ($id) => (int) $id)->values();

        $jumlahValid = Balita::whereIn('id', $balitaIds)
            ->where('posyandu_id', $posyanduId)
            ->where('status', Balita::STATUS_AKTIF)
            ->count();

        if ($jumlahValid !== $balitaIds->count()) {
            $validator->errors()->add('presensi', 'Terdapat balita yang tidak terdaftar aktif di posyandu Anda.');

            return;
        }

        $sudahTercatat = DaftarHadir::where('jadwal_id', $jadwalId)
            ->whereIn('balita_id', $balitaIds)
            ->exists();

        if ($sudahTercatat) {
            $validator->errors()->add('presensi', 'Sebagian balita sudah tercatat kehadirannya pada jadwal ini.');
        }
    }
}
