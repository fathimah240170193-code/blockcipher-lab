<?php

namespace App\Services;

class AlgorithmComparisonService
{
    public function __construct(
        private readonly AesEncryptionService $aesService,
        private readonly DesEncryptionService $desService,
        private readonly TripleDesEncryptionService $tripleDesService,
    ) {
    }

    /**
     * Run live, identical-environment comparison across AES-128, DES, 3DES (2-Key), and 3DES (3-Key).
     * Never stores or logs plaintext or generated secret keys.
     *
     * @return array<string, mixed>
     */
    public function compare(string $plaintext, int $iterations = 10): array
    {
        $iterations = max(1, min(100, $iterations));
        $plaintextBytes = strlen($plaintext);

        // Fresh ephemeral CSPRNG keys per run (discarded immediately after request)
        $aesKey = $this->aesService->generateKey('text')['key'];
        $desKey = $this->desService->generateKey('text')['key'];
        $tdes2Key = $this->tripleDesService->generateKey(TripleDesEncryptionService::VARIANT_2KEY, 'text')['key'];
        $tdes3Key = $this->tripleDesService->generateKey(TripleDesEncryptionService::VARIANT_3KEY, 'text')['key'];

        $runners = [
            [
                'id' => 'aes-128',
                'name' => 'AES-128',
                'variant_label' => 'CBC + PKCS7',
                'engine' => 'PHP OpenSSL',
                'block_size_bits' => 128,
                'key_size_label' => '128-bit',
                'rounds' => 10,
                'security_status' => 'Modern',
                'security_level' => 'high',
                'encrypt' => fn () => $this->aesService->encrypt($plaintext, $aesKey, 'text', false),
                'decrypt' => fn (string $ct) => $this->aesService->decrypt($ct, $aesKey, 'text', null),
            ],
            [
                'id' => 'des',
                'name' => 'DES',
                'variant_label' => 'CBC + PKCS7',
                'engine' => 'phpseclib3',
                'block_size_bits' => 64,
                'key_size_label' => '56-bit efektif',
                'rounds' => 16,
                'security_status' => 'Lemah',
                'security_level' => 'low',
                'encrypt' => fn () => $this->desService->encrypt($plaintext, $desKey, 'text', false),
                'decrypt' => fn (string $ct) => $this->desService->decrypt($ct, $desKey, 'text', null),
            ],
            [
                'id' => '3des-2key',
                'name' => '3DES (2-Key)',
                'variant_label' => 'EDE-CBC + PKCS7',
                'engine' => 'phpseclib3',
                'block_size_bits' => 64,
                'key_size_label' => '112-bit teoritis / 112-bit efektif',
                'rounds' => 48,
                'security_status' => 'Tidak Direkomendasikan',
                'security_level' => 'medium',
                'encrypt' => fn () => $this->tripleDesService->encrypt($plaintext, $tdes2Key, TripleDesEncryptionService::VARIANT_2KEY, 'text', false),
                'decrypt' => fn (string $ct) => $this->tripleDesService->decrypt($ct, $tdes2Key, TripleDesEncryptionService::VARIANT_2KEY, 'text', null),
            ],
            [
                'id' => '3des-3key',
                'name' => '3DES (3-Key)',
                'variant_label' => 'EDE-CBC + PKCS7',
                'engine' => 'phpseclib3',
                'block_size_bits' => 64,
                'key_size_label' => '168-bit teoritis / 112-bit efektif',
                'rounds' => 48,
                'security_status' => 'Tidak Direkomendasikan',
                'security_level' => 'medium',
                'encrypt' => fn () => $this->tripleDesService->encrypt($plaintext, $tdes3Key, TripleDesEncryptionService::VARIANT_3KEY, 'text', false),
                'decrypt' => fn (string $ct) => $this->tripleDesService->decrypt($ct, $tdes3Key, TripleDesEncryptionService::VARIANT_3KEY, 'text', null),
            ],
        ];

        $results = [];

        foreach ($runners as $runner) {
            $totalEncryptNs = 0;
            $totalDecryptNs = 0;
            $sampleEncrypted = null;
            $allMatched = true;

            for ($i = 0; $i < $iterations; $i++) {
                $t0 = hrtime(true);
                $encrypted = ($runner['encrypt'])();
                $t1 = hrtime(true);

                $decrypted = ($runner['decrypt'])($encrypted['ciphertext_base64']);
                $t2 = hrtime(true);

                $totalEncryptNs += ($t1 - $t0);
                $totalDecryptNs += ($t2 - $t1);

                if ($i === 0) {
                    $sampleEncrypted = $encrypted;
                }

                if ($decrypted['plaintext'] !== $plaintext) {
                    $allMatched = false;
                }
            }

            $avgEncryptUs = ($totalEncryptNs / $iterations) / 1_000;
            $avgDecryptUs = ($totalDecryptNs / $iterations) / 1_000;
            $avgTotalUs = $avgEncryptUs + $avgDecryptUs;

            $results[] = [
                'id' => $runner['id'],
                'name' => $runner['name'],
                'variant_label' => $runner['variant_label'],
                'engine' => $runner['engine'],
                'block_size_bits' => $runner['block_size_bits'],
                'key_size_label' => $runner['key_size_label'],
                'rounds' => $runner['rounds'],
                'security_status' => $runner['security_status'],
                'security_level' => $runner['security_level'],
                'ciphertext_base64' => $sampleEncrypted['ciphertext_base64'],
                'iv_hex' => $sampleEncrypted['iv_hex'],
                'ciphertext_raw_bytes' => $sampleEncrypted['ciphertext_raw_bytes'],
                'payload_bytes' => $sampleEncrypted['payload_bytes'],
                'base64_chars' => strlen($sampleEncrypted['ciphertext_base64']),
                'overhead_bytes' => $sampleEncrypted['payload_bytes'] - $plaintextBytes,
                'avg_encrypt_us' => round($avgEncryptUs, 2),
                'avg_decrypt_us' => round($avgDecryptUs, 2),
                'avg_total_us' => round($avgTotalUs, 2),
                'avg_encrypt_ms' => round($avgEncryptUs / 1_000, 4),
                'avg_decrypt_ms' => round($avgDecryptUs / 1_000, 4),
                'avg_total_ms' => round($avgTotalUs / 1_000, 4),
                'decrypted_match' => $allMatched,
            ];
        }

        // Identify fastest measured algorithm in this live run
        $sorted = $results;
        usort($sorted, fn (array $a, array $b) => $a['avg_total_us'] <=> $b['avg_total_us']);
        $fastest = $sorted[0];

        return [
            'plaintext_bytes' => $plaintextBytes,
            'plaintext_chars' => mb_strlen($plaintext),
            'iterations' => $iterations,
            'fastest_algorithm' => $fastest['name'],
            'results' => $results,
            'environment' => [
                'php_version' => PHP_VERSION,
                'openssl_version' => OPENSSL_VERSION_TEXT,
                'os' => PHP_OS_FAMILY,
                'measured_at' => now()->toIso8601String(),
                'timer' => 'PHP hrtime(true) monotonic clock',
                'note' => 'AES-128 dijalankan dengan OpenSSL (C/ASM native), sedangkan DES & 3DES dijalankan dengan phpseclib3 (PHP murni) untuk kompatibilitas OpenSSL 3. Perbedaan backend memengaruhi waktu absolut.',
            ],
        ];
    }

    /**
     * Static architectural comparison matrix aligned strictly with the three journals.
     *
     * @return list<array<string, string>>
     */
    public function specificationMatrix(): array
    {
        return [
            ['parameter' => 'Ukuran Blok', 'aes' => '128-bit (16 byte)', 'des' => '64-bit (8 byte)', 'tdes' => '64-bit (8 byte)'],
            ['parameter' => 'Panjang Kunci', 'aes' => '128-bit (16 byte)', 'des' => '56-bit efektif (64-bit eksternal)', 'tdes' => '112-bit (2-Key) / 168-bit (3-Key)'],
            ['parameter' => 'Keamanan Efektif', 'aes' => '128-bit (ruang kunci 2¹²⁸)', 'des' => '56-bit (ruang kunci 2⁵⁶)', 'tdes' => '112-bit (akibat Meet-in-the-Middle)'],
            ['parameter' => 'Struktur', 'aes' => 'Substitution-Permutation Network', 'des' => 'Feistel Network', 'tdes' => 'Feistel Berulang (EDE)'],
            ['parameter' => 'Jumlah Putaran', 'aes' => '10 putaran', 'des' => '16 putaran', 'tdes' => '48 putaran (16 × 3 tahap)'],
            ['parameter' => 'Mode Simulasi Aplikasi', 'aes' => 'CBC + IV 16 byte + PKCS7', 'des' => 'CBC + IV 8 byte + PKCS7', 'tdes' => 'EDE-CBC + IV 8 byte + PKCS7'],
            ['parameter' => 'Kerentanan Utama', 'aes' => 'CBC tanpa MAC tidak memberi integritas', 'des' => 'Brute-force (2⁵⁶), diferensial & linear', 'tdes' => 'Meet-in-the-Middle, Sweet32 (blok 64-bit)'],
            ['parameter' => 'Status Keamanan', 'aes' => 'Modern (FIPS PUB 197)', 'des' => 'Lemah / Usang', 'tdes' => 'Tidak direkomendasikan (NIST deprecated 2023)'],
            ['parameter' => 'Kecepatan Komputasi', 'aes' => 'Relatif cepat', 'des' => 'Algoritma lama', 'tdes' => 'Relatif lambat (3× overhead DES)'],
        ];
    }
}
