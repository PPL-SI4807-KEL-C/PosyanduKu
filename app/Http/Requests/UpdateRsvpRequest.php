<?php

namespace App\Http\Requests;

use App\Models\Rsvp;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * Validasi form ubah RSVP kehadiran oleh orang tua (PBI-14, PSKC-14).
 */
class UpdateRsvpRequest extends FormRequest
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
            'status.required' => 'Status kehadiran (hadir / tidak hadir) wajib dipilih.',
            'status.in' => 'Status kehadiran tidak valid.',
            'catatan.max' => 'Catatan maksimal 255 karakter.',
        ];
    }

    /**
     * Pastikan RSVP masih berada pada rentang waktu yang diizinkan (maksimal H-1).
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v) {
            /** @var Rsvp|null $rsvp */
            $rsvp = $this->route('rsvp');

            if ($rsvp && ! $rsvp->isBisaDiubahAtauDibatalkan()) {
                $v->errors()->add('status', 'RSVP hanya dapat diubah maksimal H-1 sebelum kegiatan posyandu.');
            }
        });
    }
}
