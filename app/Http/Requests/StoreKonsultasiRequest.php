<?php

namespace App\Http\Requests;

use App\Models\Balita;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreKonsultasiRequest extends FormRequest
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
            'balita_id' => ['required', 'integer', 'exists:balita,id'],
            'judul' => ['required', 'string', 'max:150'],
            'pertanyaan' => ['required', 'string', 'max:5000'],
        ];
    }

    public function messages(): array
    {
        return [
            'balita_id.required' => 'Anak yang berkaitan wajib dipilih.',
            'balita_id.exists' => 'Data anak tidak ditemukan.',
            'judul.required' => 'Judul pertanyaan wajib diisi.',
            'judul.max' => 'Judul pertanyaan maksimal 150 karakter.',
            'pertanyaan.required' => 'Isi pertanyaan wajib diisi.',
            'pertanyaan.max' => 'Isi pertanyaan maksimal 5.000 karakter.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $orangTua = $this->user()?->orangTua;
            if (! $orangTua || ! $this->filled('balita_id')) {
                return;
            }

            $milikSendiri = Balita::whereKey($this->integer('balita_id'))
                ->where('orang_tua_id', $orangTua->id)
                ->where('status', Balita::STATUS_AKTIF)
                ->exists();

            if (! $milikSendiri) {
                $validator->errors()->add('balita_id', 'Balita yang dipilih bukan anak Anda atau tidak aktif.');
            }
        });
    }
}
