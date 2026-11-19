<?php

namespace App\Http\Requests;

use App\Models\StandarAntropometri;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateStandarAntropometriRequest extends FormRequest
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
        return [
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
