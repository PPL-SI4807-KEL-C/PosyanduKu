<?php

namespace App\Http\Requests;

use App\Models\Artikel;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreArtikelRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * Hak akses admin/kader dibatasi oleh middleware pada route.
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
            'judul' => ['required', 'string', 'max:255'],
            'isi' => ['required', 'string'],
            'kategori' => ['required', Rule::in(Artikel::KATEGORI_LIST)],
            'gambar' => ['prohibited'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'judul.required' => 'Judul artikel wajib diisi.',
            'isi.required' => 'Isi artikel wajib diisi.',
            'kategori.required' => 'Kategori artikel wajib dipilih.',
            'kategori.in' => 'Kategori yang dipilih tidak valid.',
            'gambar.prohibited' => 'Foto tidak tersedia untuk artikel.',
        ];
    }
}
