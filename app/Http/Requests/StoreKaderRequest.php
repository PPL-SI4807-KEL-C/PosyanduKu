<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class StoreKaderRequest extends FormRequest
{
    /**
     * Pembatasan role admin dipasang lewat middleware di route.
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
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'posyandu_id' => ['required', 'integer', 'exists:posyandu,id'],
            'telepon' => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s]{8,20}$/'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'nama',
            'password' => 'kata sandi',
            'posyandu_id' => 'posyandu',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'email.unique' => 'Email sudah dipakai akun lain.',
            'telepon.regex' => 'Nomor telepon hanya boleh berisi angka, spasi, +, atau - (8–20 karakter).',
        ];
    }
}
