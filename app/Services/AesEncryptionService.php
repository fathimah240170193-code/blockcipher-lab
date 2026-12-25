<?php

namespace App\Services;

use App\Exceptions\CipherException;
use App\Services\Concerns\HandlesCipherKeys;

class AesEncryptionService
{
    use HandlesCipherKeys;

    public const CIPHER = 'aes-128-cbc';
    public const BLOCK_SIZE = 16;
    public const KEY_SIZE = 16;
    public const IV_SIZE = 16;
    public const ROUNDS = 10;
    private const HMAC_DOMAIN = 'BLOCKCIPHER-LAB-HMAC-AES128-V1';

    /**
     * @return array{key: string, format: string, byte_length: int, bit_length: int, key_hex: string}
     */
    public function generateKey(string $format = 'text'): array
    {
        $key = $this->generateRandomKey(self::KEY_SIZE, $format);

        return [
            'key' => $key,
            'format' => $format,
            'byte_length' => self::KEY_SIZE,
            'bit_length' => self::KEY_SIZE * 8,
            'key_hex' => bin2hex($this->parseKey($key, $format, self::KEY_SIZE, 'AES-128')),
        ];
    }

    /**
     * Encrypt plaintext using AES-128-CBC with random 16-byte IV, PKCS7 padding, and Base64(IV || CT).
     *
     * @return array<string, mixed>
     */
    public function encrypt(
        string $plaintext,
        string $key,
        string $keyFormat = 'text',
        bool $withHmac = true,
        ?string $customIv = null
    ): array {
        $keyBytes = $this->parseKey($key, $keyFormat, self::KEY_SIZE, 'AES-128');

        $start = hrtime(true);

        $iv = $customIv !== null ? $this->validateIv($customIv, self::IV_SIZE) : random_bytes(self::IV_SIZE);
        $ciphertextRaw = openssl_encrypt($plaintext, self::CIPHER, $keyBytes, OPENSSL_RAW_DATA, $iv);

        if ($ciphertextRaw === false) {
            throw new CipherException('Enkripsi AES-128-CBC gagal diproses oleh OpenSSL.');
        }

        $payload = $iv . $ciphertextRaw;
        $ciphertextBase64 = base64_encode($payload);
        $hmac = $withHmac ? $this->computeHmac($payload, $keyBytes, self::HMAC_DOMAIN) : null;

        $elapsedNs = hrtime(true) - $start;

        $plaintextBytes = strlen($plaintext);
        $paddingBytes = self::BLOCK_SIZE - ($plaintextBytes % self::BLOCK_SIZE);

        return [
            'algorithm' => 'AES-128',
            'mode' => 'CBC',
            'padding' => 'PKCS7',
            'library' => 'PHP OpenSSL (' . self::CIPHER . ')',
            'block_size_bits' => self::BLOCK_SIZE * 8,
            'key_size_bits' => self::KEY_SIZE * 8,
            'rounds' => self::ROUNDS,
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
            'key_fingerprint' => $this->keyFingerprint($keyBytes),
            'duration_us' => round($elapsedNs / 1_000, 2),
            'duration_ms' => round($elapsedNs / 1_000_000, 4),
        ];
    }

    /**
     * Decrypt Base64(IV || CT) payload using AES-128-CBC and PKCS7 unpadding.
     *
     * @return array<string, mixed>
     */
    public function decrypt(
        string $ciphertextBase64,
        string $key,
        string $keyFormat = 'text',
        ?string $hmacHex = null
    ): array {
        $keyBytes = $this->parseKey($key, $keyFormat, self::KEY_SIZE, 'AES-128');
        $payload = $this->decodeCiphertextPayload($ciphertextBase64, self::IV_SIZE, self::BLOCK_SIZE, 'AES-128');

        $start = hrtime(true);

        $hmacVerified = null;
        if ($hmacHex !== null && trim($hmacHex) !== '') {
            $expected = $this->computeHmac($payload, $keyBytes, self::HMAC_DOMAIN);
            $provided = strtolower(trim($hmacHex));

            if (! preg_match('/^[0-9a-f]{64}$/', $provided) || ! hash_equals($expected, $provided)) {
                throw new CipherException('Verifikasi integritas HMAC-SHA256 gagal! Ciphertext, IV, atau kunci telah berubah.');
            }

            $hmacVerified = true;
        }

        $iv = substr($payload, 0, self::IV_SIZE);
        $ciphertextRaw = substr($payload, self::IV_SIZE);

        $plaintext = openssl_decrypt($ciphertextRaw, self::CIPHER, $keyBytes, OPENSSL_RAW_DATA, $iv);

        if ($plaintext === false) {
            throw new CipherException('Dekripsi AES-128-CBC gagal. Pastikan kunci, format Base64 ciphertext, dan padding PKCS7 valid.');
        }

        $elapsedNs = hrtime(true) - $start;

        return [
            'algorithm' => 'AES-128',
            'mode' => 'CBC',
            'padding' => 'PKCS7',
            'library' => 'PHP OpenSSL (' . self::CIPHER . ')',
            'plaintext' => $plaintext,
            'plaintext_bytes' => strlen($plaintext),
            'ciphertext_raw_bytes' => strlen($ciphertextRaw),
            'payload_bytes' => strlen($payload),
            'iv_hex' => bin2hex($iv),
            'iv_base64' => base64_encode($iv),
            'hmac_verified' => $hmacVerified,
            'key_fingerprint' => $this->keyFingerprint($keyBytes),
            'duration_us' => round($elapsedNs / 1_000, 2),
            'duration_ms' => round($elapsedNs / 1_000_000, 4),
        ];
    }
}
