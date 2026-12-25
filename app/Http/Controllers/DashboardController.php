<?php

namespace App\Http\Controllers;

use App\Services\AlgorithmComparisonService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(AlgorithmComparisonService $comparisonService): View
    {
        return view('pages.dashboard', [
            'matrix' => $comparisonService->specificationMatrix(),
            'algorithms' => [
                [
                    'id' => 'aes-128',
                    'name' => 'AES-128',
                    'full_name' => 'Advanced Encryption Standard',
                    'badge' => 'Modern / Direkomendasikan',
                    'badge_type' => 'emerald',
                    'block_size' => '128-bit',
                    'key_size' => '128-bit',
                    'rounds' => '10 putaran',
                    'mode' => 'CBC + IV 16B + PKCS7',
                    'structure' => 'Substitution-Permutation Network',
                    'summary' => 'Standar FIPS PUB 197 (2001) pengganti DES berbasis Rijndael. Menggunakan SubBytes, ShiftRows, MixColumns, dan AddRoundKey.',
                    'route' => route('aes'),
                ],
                [
                    'id' => 'des',
                    'name' => 'DES',
                    'full_name' => 'Data Encryption Standard',
                    'badge' => 'Lemah / Edukasi Historis',
                    'badge_type' => 'rose',
                    'block_size' => '64-bit',
                    'key_size' => '56-bit efektif',
                    'rounds' => '16 putaran',
                    'mode' => 'CBC (Simulasi) + IV 8B + PKCS7',
                    'structure' => 'Feistel Network',
                    'summary' => 'Cipher blok historis dengan ruang kunci 2⁵⁶ (~72 kuadriliun) sehingga rentan brute-force pada komputasi modern.',
                    'route' => route('des'),
                ],
                [
                    'id' => '3des',
                    'name' => 'Triple DES (3DES)',
                    'full_name' => 'Triple Data Encryption Standard',
                    'badge' => 'Deprecated / NIST 2023',
                    'badge_type' => 'amber',
                    'block_size' => '64-bit',
                    'key_size' => '112-bit (2-Key) / 168-bit (3-Key)',
                    'rounds' => '48 putaran (3 × 16)',
                    'mode' => 'EDE-CBC (Simulasi) + IV 8B',
                    'structure' => 'Encrypt-Decrypt-Encrypt (EDE)',
                    'summary' => 'Penerus transisi DES dengan tiga tahap operasi. Keamanan efektif turun ke 112-bit (Meet-in-the-Middle) dan rentan Sweet32.',
                    'route' => route('triple-des'),
                ],
            ],
        ]);
    }
}
