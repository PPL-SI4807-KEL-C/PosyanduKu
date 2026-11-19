<?php

namespace App\Http\Requests;

use App\Models\StandarAntropometri;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStandarAntropometriRequest extends FormRequest
{
    /**
     * Pembatasan role admin dipasang di route setelah autentikasi (FR-08) tersedia.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $indeks = $this->input('indeks');

        return [
            'indeks' => ['required', Rule::in(StandarAntropometri::INDEKS)],
            'jenis_kelamin' => ['required', Rule::in(StandarAntropometri::JENIS_KELAMIN)],
            'umur_bulan' => [$indeks === 'BB/TB' ? 'nullable' : 'required', 'integer', 'min:0', 'max:60'],
            'tinggi_cm' => [$indeks === 'BB/TB' ? 'required' : 'nullable', 'numeric', 'min:0', 'max:200'],
            'sd_min3' => ['required', 'numeric'],
            'sd_min2' => ['required', 'numeric'],
            'sd_min1' => ['required', 'numeric'],
            'median' => ['required', 'numeric'],
            'sd_plus1' => ['required', 'numeric'],
            'sd_plus2' => ['required', 'numeric'],
            'sd_plus3' => ['required', 'numeric'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'indeks.required' => 'Indeks wajib dipilih.',
            'indeks.in' => 'Indeks yang dipilih tidak valid.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'jenis_kelamin.in' => 'Jenis kelamin yang dipilih tidak valid.',
            'umur_bulan.required' => 'Umur (bulan) wajib diisi untuk indeks ini.',
            'tinggi_cm.required' => 'Tinggi (cm) wajib diisi untuk indeks BB/TB.',
            'sd_min3.required' => 'Nilai −3 SD wajib diisi.',
            'sd_min2.required' => 'Nilai −2 SD wajib diisi.',
            'sd_min1.required' => 'Nilai −1 SD wajib diisi.',
            'median.required' => 'Nilai Median wajib diisi.',
            'sd_plus1.required' => 'Nilai +1 SD wajib diisi.',
            'sd_plus2.required' => 'Nilai +2 SD wajib diisi.',
            'sd_plus3.required' => 'Nilai +3 SD wajib diisi.',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $data = $this->only(StandarAntropometri::KOLOM_SD);

            if (count(array_filter($data, fn ($v) => $v !== null)) === 7 && ! StandarAntropometri::sdBerurutan($data)) {
                $validator->errors()->add('sd_min3', 'Nilai SD harus berurutan naik (−3 SD < −2 SD < … < +3 SD).');
            }
        });
    }
}
