<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DecryptRequest extends FormRequest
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
            'ciphertext' => ['required', 'string', 'max:120000'],
            'key' => ['required', 'string', 'max:128'],
            'key_format' => ['nullable', Rule::in(['text', 'hex'])],
            'variant' => ['nullable', Rule::in(['2-key', '3-key'])],
            'hmac' => ['nullable', 'string', 'max:128'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'ciphertext.required' => 'Ciphertext (Base64) wajib diisi sebelum proses dekripsi.',
            'key.required' => 'Secret key wajib diisi.',
            'key_format.in' => 'Format kunci harus berupa text atau hex.',
            'variant.in' => 'Varian 3DES harus berupa 2-key atau 3-key.',
        ];
    }
}
