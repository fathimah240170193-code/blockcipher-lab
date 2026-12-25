<?php

namespace Tests\Unit;

use App\Exceptions\CipherException;
use App\Services\AesEncryptionService;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class AesEncryptionServiceTest extends TestCase
{
    private AesEncryptionService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new AesEncryptionService();
    }

    /**
     * @return array<string, array{0: string}>
     */
    public static function plaintextProvider(): array
    {
        return [
            'teks pendek (jurnal)' => ['Halo dunia'],
            'huruf besar dan kecil (jurnal)' => ['Kriptografi AES'],
            'angka (jurnal)' => ['1234567890'],
            'karakter khusus (jurnal)' => ['Test@#2026!'],
            'unicode dan baris baru' => ["Pesan rahasia:\nBlok cipher — 128-bit ✓"],
            'tepat satu blok 16 byte' => ['ABCDEFGHIJKLMNOP'],
            'teks panjang multi-blok' => [str_repeat('BLOCKCIPHER-LAB-2026-', 20)],
        ];
    }

    #[DataProvider('plaintextProvider')]
    public function test_encrypt_decrypt_roundtrip(string $plaintext): void
    {
        $key = $this->service->generateKey('text')['key'];

        $encrypted = $this->service->encrypt($plaintext, $key, 'text', true);
        $this->assertSame(128, $encrypted['block_size_bits']);
        $this->assertSame(128, $encrypted['key_size_bits']);
        $this->assertSame(10, $encrypted['rounds']);
        $this->assertNotEmpty($encrypted['ciphertext_base64']);
        $this->assertNotEmpty($encrypted['hmac_sha256']);
        $this->assertSame(32, strlen($encrypted['iv_hex'])); // 16 bytes

        $rawPayload = base64_decode($encrypted['ciphertext_base64'], true);
        $this->assertNotFalse($rawPayload);
        $this->assertSame(16, strlen(substr($rawPayload, 0, 16)));
        $this->assertSame(0, (strlen($rawPayload) - 16) % 16);

        $decrypted = $this->service->decrypt(
            $encrypted['ciphertext_base64'],
            $key,
            'text',
            $encrypted['hmac_sha256'],
        );

        $this->assertSame($plaintext, $decrypted['plaintext']);
        $this->assertTrue($decrypted['hmac_verified']);
    }

    public function test_same_plaintext_produces_different_ciphertexts_due_to_random_iv(): void
    {
        $key = 'kunci-rahasia-16';
        $plaintext = 'Halo dunia';

        $first = $this->service->encrypt($plaintext, $key);
        $second = $this->service->encrypt($plaintext, $key);

        $this->assertNotSame($first['iv_hex'], $second['iv_hex']);
        $this->assertNotSame($first['ciphertext_base64'], $second['ciphertext_base64']);
    }

    public function test_hex_key_format_works(): void
    {
        $keyData = $this->service->generateKey('hex');
        $this->assertSame(32, strlen($keyData['key']));

        $encrypted = $this->service->encrypt('Halo dunia', $keyData['key'], 'hex');
        $decrypted = $this->service->decrypt($encrypted['ciphertext_base64'], $keyData['key'], 'hex', $encrypted['hmac_sha256']);

        $this->assertSame('Halo dunia', $decrypted['plaintext']);
    }

    public function test_invalid_key_length_is_rejected(): void
    {
        $this->expectException(CipherException::class);
        $this->service->encrypt('Halo dunia', 'pendek');
    }

    public function test_tampered_ciphertext_fails_hmac_verification(): void
    {
        $key = $this->service->generateKey()['key'];
        $encrypted = $this->service->encrypt('Data integritas penting', $key, 'text', true);

        $raw = (string) base64_decode($encrypted['ciphertext_base64'], true);
        // Flip one bit in the last ciphertext byte
        $raw[strlen($raw) - 1] = chr(ord($raw[strlen($raw) - 1]) ^ 0x01);
        $tampered = base64_encode($raw);

        $this->expectException(CipherException::class);
        $this->service->decrypt($tampered, $key, 'text', $encrypted['hmac_sha256']);
    }
}
