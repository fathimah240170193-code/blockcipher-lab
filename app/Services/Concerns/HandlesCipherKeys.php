<?php

namespace App\Services\Concerns;

use App\Exceptions\CipherException;

trait HandlesCipherKeys
{
    /**
     * Generate a random key in either printable UTF-8 ASCII text or hex format.
     */
    protected function generateRandomKey(int $byteLength, string $format): string
    {
        if ($format === 'hex') {
            return bin2hex(random_bytes($byteLength));
        }

        // Unambiguous printable ASCII characters so each char is strictly 1 byte in UTF-8
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789!@#$%&*-_';
        $maxIndex = strlen($alphabet) - 1;
        $key = '';

        for ($i = 0; $i < $byteLength; $i++) {
            $key .= $alphabet[random_int(0, $maxIndex)];
        }

        return $key;
    }

    /**
     * Validate and decode a key string into raw bytes.
     */
    protected function parseKey(string $key, string $format, int $expectedBytes, string $algorithmLabel): string
    {
        if ($format === 'hex') {
            $normalized = preg_replace('/\s+/', '', $key) ?? '';
            $expectedHex = $expectedBytes * 2;

            if (! ctype_xdigit($normalized) || strlen($normalized) !== $expectedHex) {
                throw new CipherException(
                    "Kunci hex {$algorithmLabel} harus tepat {$expectedHex} karakter heksadesimal ({$expectedBytes} byte)."
                );
            }

            $bytes = hex2bin($normalized);
            if ($bytes === false || strlen($bytes) !== $expectedBytes) {
                throw new CipherException("Format kunci hex {$algorithmLabel} tidak valid.");
            }

            return $bytes;
        }

        $actualBytes = strlen($key);
        if ($actualBytes !== $expectedBytes) {
            throw new CipherException(
                "Kunci {$algorithmLabel} harus tepat {$expectedBytes} byte (saat ini {$actualBytes} byte). "
                . "Gunakan karakter ASCII standar (1 karakter = 1 byte) atau mode input Hex."
            );
        }

        return $key;
    }

    /**
     * Validate a raw or hex IV value.
     */
    protected function validateIv(string $iv, int $expectedBytes): string
    {
        if (strlen($iv) === $expectedBytes) {
            return $iv;
        }

        $normalized = preg_replace('/\s+/', '', $iv) ?? '';
        if (ctype_xdigit($normalized) && strlen($normalized) === $expectedBytes * 2) {
            $decoded = hex2bin($normalized);
            if ($decoded !== false && strlen($decoded) === $expectedBytes) {
                return $decoded;
            }
        }

        throw new CipherException("Initialization Vector (IV) harus tepat {$expectedBytes} byte.");
    }

    /**
     * Strictly decode a Base64(IV || Ciphertext) payload and verify block alignment.
     */
    protected function decodeCiphertextPayload(
        string $ciphertextBase64,
        int $ivSize,
        int $blockSize,
        string $algorithmLabel
    ): string {
        $compact = preg_replace('/\s+/', '', $ciphertextBase64) ?? '';
        if ($compact === '') {
            throw new CipherException("Ciphertext Base64 {$algorithmLabel} tidak boleh kosong.");
        }

        $payload = base64_decode($compact, true);
        if ($payload === false) {
            throw new CipherException("Format Base64 ciphertext {$algorithmLabel} tidak valid.");
        }

        if (strlen($payload) < $ivSize + $blockSize) {
            throw new CipherException(
                "Ukuran payload {$algorithmLabel} terlalu pendek. Pastikan ciphertext menyertakan IV ({$ivSize} byte) dan minimal 1 blok ciphertext ({$blockSize} byte)."
            );
        }

        $ctLength = strlen($payload) - $ivSize;
        if ($ctLength % $blockSize !== 0) {
            throw new CipherException(
                "Panjang blok ciphertext {$algorithmLabel} ({$ctLength} byte) bukan kelipatan {$blockSize} byte."
            );
        }

        return $payload;
    }

    /**
     * Compute domain-separated HMAC-SHA256 over IV || Ciphertext (Encrypt-then-MAC).
     */
    protected function computeHmac(string $payload, string $keyBytes, string $domain): string
    {
        $macKey = hash_hmac('sha256', $domain, $keyBytes, true);

        return hash_hmac('sha256', $payload, $macKey);
    }

    /**
     * Non-reversible short fingerprint for UI confirmation without exposing key material.
     */
    protected function keyFingerprint(string $keyBytes): string
    {
        return strtoupper(substr(hash('sha256', $keyBytes), 0, 12));
    }
}
