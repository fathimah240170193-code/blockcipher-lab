<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CompareRequest extends FormRequest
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
            'plaintext' => ['required', 'string', 'max:20000'],
            'iterations' => ['nullable', 'integer', 'min:1', 'max:100'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'plaintext.required' => 'Masukkan plaintext yang ingin dibandingkan.',
            'plaintext.max' => 'Plaintext perbandingan maksimal 20.000 karakter.',
            'iterations.min' => 'Jumlah iterasi minimal 1.',
            'iterations.max' => 'Jumlah iterasi maksimal 100.',
        ];
    }
}
