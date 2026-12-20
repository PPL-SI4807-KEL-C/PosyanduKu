<?php

namespace App\Http\Requests;

use App\Models\Kader;
use App\Models\OrangTua;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

abstract class BalitaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'kader';
    }

    /**
     * @return array<string, mixed>
     */
    protected function baseRules(): array
    {
        $posyanduId = Kader::query()->where('user_id', $this->user()?->id)->value('posyandu_id');

        return [
            'orang_tua_id' => [
                'required',
                'integer',
                Rule::exists('orang_tua', 'id')->where(function ($query) use ($posyanduId) {
                    $query->where('posyandu_id', $posyanduId)
                        ->where('status_verifikasi', OrangTua::STATUS_TERVERIFIKASI);
                }),
            ],
            'nama' => ['required', 'string', 'max:100'],
            'tgl_lahir' => ['required', 'date', 'before_or_equal:today'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
        ];
    }

    protected function harusCekBatasUmur(): bool
    {
        return true;
    }

    protected function pesanBatasUmur(): string
    {
        return 'Umur balita maksimal 59 bulan (di bawah 5 tahun).';
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $tglLahir = $this->input('tgl_lahir');

            if ($tglLahir && ! $validator->errors()->has('tgl_lahir') && $this->harusCekBatasUmur()) {
                $umurBulan = (int) Carbon::parse($tglLahir)->diffInMonths(now());

                if ($umurBulan > 59) {
                    $validator->errors()->add('tgl_lahir', $this->pesanBatasUmur());
                }
            }
        });
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'orang_tua_id.required' => 'Orang tua / wali wajib dipilih.',
            'orang_tua_id.exists' => 'Orang tua harus terdaftar di posyandu ini dan berstatus terverifikasi.',
            'nama.required' => 'Nama lengkap balita wajib diisi.',
            'tgl_lahir.required' => 'Tanggal lahir wajib diisi.',
            'tgl_lahir.before_or_equal' => 'Tanggal lahir tidak boleh di masa depan.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'jenis_kelamin.in' => 'Jenis kelamin harus Laki-laki atau Perempuan.',
            'status.required' => 'Status balita wajib dipilih.',
            'alasan_arsip.required_if' => 'Alasan pengarsipan wajib diisi (misalnya pindah domisili atau usia sudah 5 tahun).',
        ];
    }
}
