<?php

namespace App\Http\Requests;

use App\Models\PendataanPhbs;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePendataanPhbsRequest extends FormRequest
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
        $indikator = [];
        foreach (array_keys(PendataanPhbs::INDIKATOR) as $nama) {
            $indikator[$nama] = ['sometimes', 'boolean'];
        }

        $pendataan = $this->route('pendataanPhbs');

        return [
            'orang_tua_id' => [
                'required',
                Rule::exists('orang_tua', 'id')->where(
                    fn ($query) => $query->where('posyandu_id', $this->user()?->kader?->posyandu_id)
                ),
                Rule::unique('pendataan_phbs', 'orang_tua_id')
                    ->ignore($pendataan?->id)
                    ->where(fn ($query) => $query
                        ->where('bulan', $this->integer('bulan'))
                        ->where('tahun', $this->integer('tahun'))),
            ],
            'bulan' => ['required', 'integer', 'between:1,12'],
            'tahun' => ['required', 'integer', 'between:2020,'.((int) date('Y'))],
            ...$indikator,
        ];
    }
}
