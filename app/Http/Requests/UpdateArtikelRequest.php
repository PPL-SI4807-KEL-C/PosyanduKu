<?php

namespace App\Http\Requests;

use App\Models\Artikel;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateArtikelRequest extends FormRequest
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
            'status' => ['required', Rule::in($this->statusYangBoleh())],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    /**
     * Admin boleh mempublikasikan atau mengarsipkan; kader hanya mempertahankan status saat ini.
     *
     * @return list<string>
     */
    private function statusYangBoleh(): array
    {
        if ($this->user()?->isAdmin()) {
            return [Artikel::STATUS_DRAFT, Artikel::STATUS_TERBIT, Artikel::STATUS_ARSIP];
        }

        return [$this->route('artikel')->status];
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
            'status.required' => 'Status artikel wajib dipilih.',
            'status.in' => $this->user()?->isAdmin()
                ? 'Status yang dipilih tidak valid.'
                : 'Hanya admin yang dapat mempublikasikan atau mengarsipkan artikel.',
            'gambar.image' => 'File gambar tidak valid.',
            'gambar.mimes' => 'Gambar harus berformat JPG, JPEG, PNG, atau WebP.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ];
    }
}
