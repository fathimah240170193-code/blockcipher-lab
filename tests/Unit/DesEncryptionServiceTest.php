<?php

namespace Tests\Unit;

use App\Exceptions\CipherException;
use App\Services\DesEncryptionService;
use PHPUnit\Framework\TestCase;

class DesEncryptionServiceTest extends TestCase
{
    private DesEncryptionService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new DesEncryptionService();
    }

    public function test_journal_worked_example_matches_exact_vector(): void
    {
        $result = $this->service->verifyWorkedExample();

        $this->assertTrue($result['matches_journal']);
        $this->assertSame('85E813540F0AB405', $result['actual_ciphertext_hex']);
        $this->assertSame('0123456789ABCDEF', $result['decrypted_hex']);
    }

    public function test_encrypt_decrypt_roundtrip_with_special_characters(): void
    {
        $key = $this->service->generateKey('text')['key'];
        $plaintext = 'Dokumen Digital @2026! #DES-CBC 1234567890';

        $encrypted = $this->service->encrypt($plaintext, $key, 'text', true);
        $this->assertSame(64, $encrypted['block_size_bits']);
        $this->assertSame(56, $encrypted['effective_key_bits']);
        $this->assertSame(16, $encrypted['rounds']);
        $this->assertSame(16, strlen($encrypted['iv_hex'])); // 8 bytes

        $decrypted = $this->service->decrypt(
            $encrypted['ciphertext_base64'],
            $key,
            'text',
            $encrypted['hmac_sha256'],
        );

        $this->assertSame($plaintext, $decrypted['plaintext']);
        $this->assertTrue($decrypted['hmac_verified']);
    }

    public function test_random_iv_differs_on_repeated_encryption(): void
    {
        $key = '133457799BBCDFF1';
        $first = $this->service->encrypt('Halo DES', $key, 'hex');
        $second = $this->service->encrypt('Halo DES', $key, 'hex');

        $this->assertNotSame($first['iv_hex'], $second['iv_hex']);
        $this->assertNotSame($first['ciphertext_base64'], $second['ciphertext_base64']);
    }

    public function test_invalid_key_is_rejected(): void
    {
        $this->expectException(CipherException::class);
        $this->service->encrypt('Halo', '1234');
    }

    public function test_invalid_iv_is_rejected(): void
    {
        $this->expectException(CipherException::class);
        $this->service->encrypt('Halo', '12345678', 'text', false, 'short');
    }

    public function test_short_payload_is_rejected_on_decrypt(): void
    {
        $this->expectException(CipherException::class);
        $this->service->decrypt(base64_encode('tiny'), '12345678');
    }
}
