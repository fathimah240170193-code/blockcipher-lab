<?php

namespace App\Services;

use App\Exceptions\CipherException;
use App\Services\Concerns\HandlesCipherKeys;
use phpseclib3\Crypt\DES;
use Throwable;

class DesEncryptionService
{
    use HandlesCipherKeys;

    public const BLOCK_SIZE = 8;
    public const KEY_SIZE = 8;
    public const EFFECTIVE_KEY_BITS = 56;
    public const IV_SIZE = 8;
    public const ROUNDS = 16;
    private const HMAC_DOMAIN = 'BLOCKCIPHER-LAB-HMAC-DES-V1';

    /**
     * @return array{key: string, format: string, byte_length: int, bit_length: int, effective_bit_length: int, key_hex: string}
     */
    public function generateKey(string $format = 'text'): array
    {
        $key = $this->generateRandomKey(self::KEY_SIZE, $format);

        return [
            'key' => $key,
            'format' => $format,
            'byte_length' => self::KEY_SIZE,
            'bit_length' => self::KEY_SIZE * 8,
            'effective_bit_length' => self::EFFECTIVE_KEY_BITS,
            'key_hex' => bin2hex($this->parseKey($key, $format, self::KEY_SIZE, 'DES')),
        ];
    }

    /**
     * Encrypt plaintext using DES-CBC (via phpseclib3 for OpenSSL 3 portability), random 8-byte IV, PKCS7 padding.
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
        $keyBytes = $this->parseKey($key, $keyFormat, self::KEY_SIZE, 'DES');

        $start = hrtime(true);

        $iv = $customIv !== null ? $this->validateIv($customIv, self::IV_SIZE) : random_bytes(self::IV_SIZE);

        try {
            $des = new DES('cbc');
            $des->setKey($keyBytes);
            $des->setIV($iv);
            $des->enablePadding();
            $ciphertextRaw = $des->encrypt($plaintext);
        } catch (Throwable $e) {
            throw new CipherException('Enkripsi DES-CBC gagal diproses.');
        }

        $payload = $iv . $ciphertextRaw;
        $ciphertextBase64 = base64_encode($payload);
        $hmac = $withHmac ? $this->computeHmac($payload, $keyBytes, self::HMAC_DOMAIN) : null;

        $elapsedNs = hrtime(true) - $start;

        $plaintextBytes = strlen($plaintext);
        $paddingBytes = self::BLOCK_SIZE - ($plaintextBytes % self::BLOCK_SIZE);

        return [
            'algorithm' => 'DES',
            'mode' => 'CBC (Simulasi Aplikasi)',
            'padding' => 'PKCS7',
            'library' => 'phpseclib3 (DES-CBC)',
            'block_size_bits' => self::BLOCK_SIZE * 8,
            'external_key_bits' => self::KEY_SIZE * 8,
            'effective_key_bits' => self::EFFECTIVE_KEY_BITS,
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
     * Decrypt Base64(IV || CT) payload using DES-CBC and PKCS7 unpadding.
     *
     * @return array<string, mixed>
     */
    public function decrypt(
        string $ciphertextBase64,
        string $key,
        string $keyFormat = 'text',
        ?string $hmacHex = null
    ): array {
        $keyBytes = $this->parseKey($key, $keyFormat, self::KEY_SIZE, 'DES');
        $payload = $this->decodeCiphertextPayload($ciphertextBase64, self::IV_SIZE, self::BLOCK_SIZE, 'DES');

        $start = hrtime(true);

        $hmacVerified = null;
        if ($hmacHex !== null && trim($hmacHex) !== '') {
            $expected = $this->computeHmac($payload, $keyBytes, self::HMAC_DOMAIN);
            $provided = strtolower(trim($hmacHex));

            if (! preg_match('/^[0-9a-f]{64}$/', $provided) || ! hash_equals($expected, $provided)) {
                throw new CipherException('Verifikasi integritas HMAC-SHA256 gagal! Ciphertext, IV, atau kunci DES telah berubah.');
            }

            $hmacVerified = true;
        }

        $iv = substr($payload, 0, self::IV_SIZE);
        $ciphertextRaw = substr($payload, self::IV_SIZE);

        try {
            $des = new DES('cbc');
            $des->setKey($keyBytes);
            $des->setIV($iv);
            $des->enablePadding();
            $plaintext = $des->decrypt($ciphertextRaw);
        } catch (Throwable $e) {
            throw new CipherException('Dekripsi DES-CBC gagal. Pastikan kunci, format Base64 ciphertext, dan padding PKCS7 valid.');
        }

        $elapsedNs = hrtime(true) - $start;

        return [
            'algorithm' => 'DES',
            'mode' => 'CBC (Simulasi Aplikasi)',
            'padding' => 'PKCS7',
            'library' => 'phpseclib3 (DES-CBC)',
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

    /**
     * Live-verify the exact standard DES worked example from Journal 1 (single 64-bit block ECB, no padding).
     *
     * @return array<string, string|bool>
     */
    public function verifyWorkedExample(): array
    {
        $plaintextHex = '0123456789ABCDEF';
        $keyHex = '133457799BBCDFF1';
        $expectedCipherHex = '85E813540F0AB405';

        $des = new DES('ecb');
        $des->setKey((string) hex2bin($keyHex));
        $des->disablePadding();

        $cipherRaw = $des->encrypt((string) hex2bin($plaintextHex));
        $actualCipherHex = strtoupper(bin2hex($cipherRaw));
        $decryptedHex = strtoupper(bin2hex($des->decrypt($cipherRaw)));

        return [
            'plaintext_hex' => $plaintextHex,
            'key_hex' => $keyHex,
            'expected_ciphertext_hex' => $expectedCipherHex,
            'actual_ciphertext_hex' => $actualCipherHex,
            'decrypted_hex' => $decryptedHex,
            'matches_journal' => $actualCipherHex === $expectedCipherHex && $decryptedHex === $plaintextHex,
        ];
    }
}
