<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EncryptRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'plaintext' => ['required', 'string', 'max:50000'],
            'key' => ['required', 'string', 'max:128'],
            'key_format' => ['nullable', Rule::in(['text', 'hex'])],
            'variant' => ['nullable', Rule::in(['2-key', '3-key'])],
            'with_hmac' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'plaintext.required' => 'Plaintext wajib diisi sebelum proses enkripsi.',
            'plaintext.max' => 'Plaintext maksimal 50.000 karakter untuk simulasi web.',
            'key.required' => 'Secret key wajib diisi.',
            'key_format.in' => 'Format kunci harus berupa text atau hex.',
            'variant.in' => 'Varian 3DES harus berupa 2-key atau 3-key.',
        ];
    }
}
