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
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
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
            'gambar.image' => 'File gambar tidak valid.',
            'gambar.mimes' => 'Gambar harus berformat JPG, JPEG, PNG, atau WebP.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ];
    }
}
