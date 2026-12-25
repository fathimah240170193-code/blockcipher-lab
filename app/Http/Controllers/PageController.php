<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PageController extends Controller
{
    public function learn(): View
    {
        return view('pages.learn');
    }

    public function research(): View
    {
        return view('pages.research', [
            'journals' => [
                [
                    'number' => '01',
                    'algorithm' => 'DES',
                    'badge_type' => 'rose',
                    'title' => 'Eksplorasi Algoritma Data Encryption Standard (DES): Analisis Mekanisme Enkripsi dan Keterbatasan Keamanannya pada Pengamanan Dokumen Digital',
                    'authors' => 'Nahwah Azimah, Fathimah Az Zuhra, Nadiyah Haaniyah Hasibuan, Ramza Nadra Syaf, Nafisa Azahra Salsabila, Neza Akila',
                    'institution' => 'Universitas Malikussaleh, Indonesia',
                    'venue' => 'JIKUM (Jurnal Ilmu Komputer), November 2026',
                    'method' => 'Studi literatur (literature review) dengan pendekatan deskriptif kualitatif dari sepuluh jurnal ilmiah (terbitan 2022–2025).',
                    'contributions' => [
                        'Menguraikan mekanisme lengkap DES: Initial Permutation (IP), pembangkitan subkunci (PC-1 & PC-2), 16 putaran Feistel, dan Final Permutation (IP⁻¹).',
                        'Menampilkan contoh perhitungan baku (M = 0123456789ABCDEF, K = 133457799BBCDFF1 → C = 85E813540F0AB405).',
                        'Menganalisis ruang kunci 2⁵⁶ = 72.057.594.037.927.936 dan kerentanannya terhadap brute-force dibanding AES-128 (2¹²⁸).',
                        'Mencatat referensi literatur perbandingan waktu enkripsi berkas dokumen (Nabil & Soetanto, 2025) di mana AES-128 lebih cepat ~3× dibanding DES pada konfigurasi uji terkait.',
                        'Menyimpulkan DES lebih sesuai sebagai bahan pembelajaran dan pembanding historis.',
                    ],
                ],
                [
                    'number' => '02',
                    'algorithm' => 'AES-128',
                    'badge_type' => 'emerald',
                    'title' => 'Implementasi Algoritma Block Cipher AES-128 untuk Enkripsi dan Dekripsi Pesan Teks',
                    'authors' => 'Nafisa Azahra Salsabila, Nadiyah Haaniyah Hasibuan, Neza Akila, Fathimah Az Zuhra, Nahwah Azimah, Ramza Nadra Syaf',
                    'institution' => 'Universitas Malikussaleh, Indonesia',
                    'venue' => 'JIKUM (Jurnal Ilmu Komputer)',
                    'method' => 'Implementasi dan pengujian AES-128 mode CBC dengan IV acak 16 byte dan padding PKCS7 pada Python 3 (PyCryptodome 4.2.0) di Google Colab.',
                    'contributions' => [
                        'Menjelaskan AES (Rijndael, FIPS PUB 197) blok 128-bit dengan 10 putaran (SubBytes, ShiftRows, MixColumns, AddRoundKey).',
                        'Merancang alur enkripsi: kunci 16 byte → IV acak 16 byte → padding PKCS7 → AES-128-CBC → gabung IV + ciphertext dalam Base64.',
                        'Menguji empat jenis input teks ("Halo dunia", "Kriptografi AES", "1234567890", "Test@#2026!") dengan hasil dekripsi 100% identik.',
                        'Membuktikan keacakan IV: enkripsi teks yang sama dua kali menghasilkan ciphertext Base64 yang berbeda.',
                        'Menegaskan bahwa AES-CBC hanya menjamin kerahasiaan (confidentiality), sehingga disarankan menambahkan HMAC atau memakai mode GCM untuk integritas data.',
                    ],
                ],
                [
                    'number' => '03',
                    'algorithm' => '3DES',
                    'badge_type' => 'amber',
                    'title' => 'Tinjauan Keamanan dan Efisiensi Algoritma Triple Data Encryption Standard (3DES) sebagai Penerus DES',
                    'authors' => 'Ramza Nadra Syaf, Neza Akila, Nafisa Azahra Salsabila, Nadiyah Haaniyah Hasibuan, Fathimah Az Zuhra, Nahwah Azimah',
                    'institution' => 'Universitas Malikussaleh, Indonesia',
                    'venue' => 'JIKUM (Jurnal Ilmu Komputer), 2026',
                    'method' => 'Studi pustaka (literature review) dan analisis deskriptif-kualitatif terhadap arsitektur EDE, keamanan, dan efisiensi komputasi 3DES.',
                    'contributions' => [
                        'Mengkaji mekanisme Encrypt-Decrypt-Encrypt (EDE): Ciphertext = E(K3, D(K2, E(K1, Plaintext))) beserta kompatibilitas mundur dengan DES.',
                        'Membedakan varian 2-Key (Option 2, K3 = K1, teoritis 112-bit) dan 3-Key (Option 1, teoritis 168-bit).',
                        'Menjelaskan penurunan keamanan efektif 3-Key ke 112-bit akibat serangan Meet-in-the-Middle.',
                        'Menyoroti kerentanan Sweet32 akibat ukuran blok 64-bit dan overhead komputasi 3× DES (48 putaran total).',
                        'Mencatat status resmi 3DES yang telah dipensiunkan (deprecated) oleh NIST pada tahun 2023 dan digantikan sepenuhnya oleh AES.',
                    ],
                ],
            ],
            'literatureBenchmark' => [
                ['type' => 'PDF (3.338,00 KB)', 'aes' => '21,29 detik', 'des' => '66,56 detik', 'ratio' => '~3,1×'],
                ['type' => 'PPTX (673,12 KB)', 'aes' => '4,30 detik', 'des' => '13,00 detik', 'ratio' => '~3,0×'],
                ['type' => 'PNG (180,31 KB)', 'aes' => '1,12 detik', 'des' => '3,65 detik', 'ratio' => '~3,3×'],
            ],
        ]);
    }
}
