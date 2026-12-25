<?php

namespace App\Services;

use App\Exceptions\CipherException;
use App\Services\Concerns\HandlesCipherKeys;
use phpseclib3\Crypt\TripleDES;
use Throwable;

class TripleDesEncryptionService
{
    use HandlesCipherKeys;

    public const BLOCK_SIZE = 8;
    public const IV_SIZE = 8;
    public const ROUNDS = 48; // 16 DES rounds x 3 stages (EDE)
    public const VARIANT_2KEY = '2-key';
    public const VARIANT_3KEY = '3-key';
    private const HMAC_DOMAIN = 'BLOCKCIPHER-LAB-HMAC-3DES-EDE-V1';

    public function keyByteLength(string $variant): int
    {
        return match ($variant) {
            self::VARIANT_2KEY => 16,
            self::VARIANT_3KEY => 24,
            default => throw new CipherException('Varian 3DES tidak valid. Pilih 2-key (16 byte) atau 3-key (24 byte).'),
        };
    }

    /**
     * @return array<string, mixed>
     */
    public function generateKey(string $variant = self::VARIANT_3KEY, string $format = 'text'): array
    {
        $byteLength = $this->keyByteLength($variant);
        $key = $this->generateRandomKey($byteLength, $format);
        $raw = $this->parseKey($key, $format, $byteLength, $this->variantLabel($variant));

        return [
            'key' => $key,
            'variant' => $variant,
            'format' => $format,
            'byte_length' => $byteLength,
            'theoretical_bits' => $variant === self::VARIANT_2KEY ? 112 : 168,
            'effective_bits' => 112,
            'key_hex' => bin2hex($raw),
        ];
    }

    /**
     * Encrypt plaintext using Triple DES EDE (E(K3, D(K2, E(K1, P)))) in CBC mode with random 8-byte IV & PKCS7.
     *
     * @return array<string, mixed>
     */
    public function encrypt(
        string $plaintext,
        string $key,
        string $variant = self::VARIANT_3KEY,
        string $keyFormat = 'text',
        bool $withHmac = true,
        ?string $customIv = null
    ): array {
        $byteLength = $this->keyByteLength($variant);
        $keyBytes = $this->parseKey($key, $keyFormat, $byteLength, $this->variantLabel($variant));
        $effectiveKeyBytes = $this->expandEdeKey($keyBytes, $variant);

        $start = hrtime(true);

        $iv = $customIv !== null ? $this->validateIv($customIv, self::IV_SIZE) : random_bytes(self::IV_SIZE);

        try {
            $tdes = new TripleDES('cbc');
            $tdes->setKey($effectiveKeyBytes);
            $tdes->setIV($iv);
            $tdes->enablePadding();
            $ciphertextRaw = $tdes->encrypt($plaintext);
        } catch (Throwable $e) {
            throw new CipherException('Enkripsi 3DES-EDE-CBC gagal diproses.');
        }

        $payload = $iv . $ciphertextRaw;
        $ciphertextBase64 = base64_encode($payload);
        $hmac = $withHmac ? $this->computeHmac($payload, $effectiveKeyBytes, self::HMAC_DOMAIN) : null;

        $elapsedNs = hrtime(true) - $start;

        $plaintextBytes = strlen($plaintext);
        $paddingBytes = self::BLOCK_SIZE - ($plaintextBytes % self::BLOCK_SIZE);

        $k1 = substr($effectiveKeyBytes, 0, 8);
        $k2 = substr($effectiveKeyBytes, 8, 8);
        $k3 = substr($effectiveKeyBytes, 16, 8);

        return [
            'algorithm' => '3DES (' . ($variant === self::VARIANT_2KEY ? '2-Key' : '3-Key') . ')',
            'variant' => $variant,
            'scheme' => 'EDE: E(K3, D(K2, E(K1, P)))',
            'mode' => 'CBC (Simulasi Aplikasi)',
            'padding' => 'PKCS7',
            'library' => 'phpseclib3 (TripleDES EDE-CBC)',
            'block_size_bits' => self::BLOCK_SIZE * 8,
            'theoretical_key_bits' => $variant === self::VARIANT_2KEY ? 112 : 168,
            'effective_key_bits' => 112,
            'rounds' => self::ROUNDS,
            'k3_equals_k1' => $variant === self::VARIANT_2KEY,
            'subkey_fingerprints' => [
                'k1' => $this->keyFingerprint($k1),
                'k2' => $this->keyFingerprint($k2),
                'k3' => $this->keyFingerprint($k3),
            ],
            'plaintext_bytes' => $plaintextBytes,
            'padding_bytes' => $paddingBytes,
            'padded_bytes' => $plaintextBytes + $paddingBytes,
            'ciphertext_raw_bytes' => strlen($ciphertextRaw),
            'payload_bytes' => strlen($payload),
            'iv_hex' => bin2hex($iv),
            'iv_base64' => base64_encode($iv),
            'ciphertext_only_base64' => base64_encode($ciphertextRaw),
            'ciphertext_base64' => $ciphertextBase64,
            'hmac_sha256' => $hmac,
            'hmac_enabled' => $withHmac,
            'key_fingerprint' => $this->keyFingerprint($effectiveKeyBytes),
            'duration_us' => round($elapsedNs / 1_000, 2),
            'duration_ms' => round($elapsedNs / 1_000_000, 4),
        ];
    }

    /**
     * Decrypt Base64(IV || CT) payload using reverse Triple DES EDE (D(K1, E(K2, D(K3, C)))) in CBC mode.
     *
     * @return array<string, mixed>
     */
    public function decrypt(
        string $ciphertextBase64,
        string $key,
        string $variant = self::VARIANT_3KEY,
        string $keyFormat = 'text',
        ?string $hmacHex = null
    ): array {
        $byteLength = $this->keyByteLength($variant);
        $keyBytes = $this->parseKey($key, $keyFormat, $byteLength, $this->variantLabel($variant));
        $effectiveKeyBytes = $this->expandEdeKey($keyBytes, $variant);
        $payload = $this->decodeCiphertextPayload($ciphertextBase64, self::IV_SIZE, self::BLOCK_SIZE, '3DES');

        $start = hrtime(true);

        $hmacVerified = null;
        if ($hmacHex !== null && trim($hmacHex) !== '') {
            $expected = $this->computeHmac($payload, $effectiveKeyBytes, self::HMAC_DOMAIN);
            $provided = strtolower(trim($hmacHex));

            if (! preg_match('/^[0-9a-f]{64}$/', $provided) || ! hash_equals($expected, $provided)) {
                throw new CipherException('Verifikasi integritas HMAC-SHA256 gagal! Ciphertext, IV, varian, atau kunci 3DES telah berubah.');
            }

            $hmacVerified = true;
        }

        $iv = substr($payload, 0, self::IV_SIZE);
        $ciphertextRaw = substr($payload, self::IV_SIZE);

        try {
            $tdes = new TripleDES('cbc');
            $tdes->setKey($effectiveKeyBytes);
            $tdes->setIV($iv);
            $tdes->enablePadding();
            $plaintext = $tdes->decrypt($ciphertextRaw);
        } catch (Throwable $e) {
            throw new CipherException('Dekripsi 3DES-EDE-CBC gagal. Pastikan varian kunci, kunci, ciphertext Base64, dan padding PKCS7 valid.');
        }

        $elapsedNs = hrtime(true) - $start;

        return [
            'algorithm' => '3DES (' . ($variant === self::VARIANT_2KEY ? '2-Key' : '3-Key') . ')',
            'variant' => $variant,
            'scheme' => 'Reverse EDE: D(K1, E(K2, D(K3, C)))',
            'mode' => 'CBC (Simulasi Aplikasi)',
            'padding' => 'PKCS7',
            'library' => 'phpseclib3 (TripleDES EDE-CBC)',
            'plaintext' => $plaintext,
            'plaintext_bytes' => strlen($plaintext),
            'ciphertext_raw_bytes' => strlen($ciphertextRaw),
            'payload_bytes' => strlen($payload),
            'iv_hex' => bin2hex($iv),
            'iv_base64' => base64_encode($iv),
            'hmac_verified' => $hmacVerified,
            'key_fingerprint' => $this->keyFingerprint($effectiveKeyBytes),
            'duration_us' => round($elapsedNs / 1_000, 2),
            'duration_ms' => round($elapsedNs / 1_000_000, 4),
        ];
    }

    /**
     * Expand 2-Key (K1 || K2) to full 24-byte EDE key (K1 || K2 || K1).
     */
    private function expandEdeKey(string $keyBytes, string $variant): string
    {
        if ($variant === self::VARIANT_2KEY) {
            $k1 = substr($keyBytes, 0, 8);
            $k2 = substr($keyBytes, 8, 8);

            return $k1 . $k2 . $k1;
        }

        return $keyBytes;
    }

    private function variantLabel(string $variant): string
    {
        return $variant === self::VARIANT_2KEY ? '3DES 2-Key' : '3DES 3-Key';
    }
}
