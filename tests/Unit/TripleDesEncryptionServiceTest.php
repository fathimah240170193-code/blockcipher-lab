<?php

namespace Tests\Unit;

use App\Exceptions\CipherException;
use App\Services\TripleDesEncryptionService;
use phpseclib3\Crypt\DES;
use PHPUnit\Framework\TestCase;

class TripleDesEncryptionServiceTest extends TestCase
{
    private TripleDesEncryptionService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new TripleDesEncryptionService();
    }

    public function test_two_key_3des_roundtrip(): void
    {
        $key = $this->service->generateKey(TripleDesEncryptionService::VARIANT_2KEY, 'text')['key'];
        $plaintext = 'Simulasi 2-Key 3DES EDE @2026!';

        $encrypted = $this->service->encrypt($plaintext, $key, TripleDesEncryptionService::VARIANT_2KEY, 'text', true);
        $this->assertSame(112, $encrypted['theoretical_key_bits']);
        $this->assertSame(112, $encrypted['effective_key_bits']);
        $this->assertSame(48, $encrypted['rounds']);
        $this->assertTrue($encrypted['k3_equals_k1']);
        $this->assertSame(
            $encrypted['subkey_fingerprints']['k1'],
            $encrypted['subkey_fingerprints']['k3'],
        );

        $decrypted = $this->service->decrypt(
            $encrypted['ciphertext_base64'],
            $key,
            TripleDesEncryptionService::VARIANT_2KEY,
            'text',
            $encrypted['hmac_sha256'],
        );

        $this->assertSame($plaintext, $decrypted['plaintext']);
        $this->assertTrue($decrypted['hmac_verified']);
    }

    public function test_three_key_3des_roundtrip(): void
    {
        $key = $this->service->generateKey(TripleDesEncryptionService::VARIANT_3KEY, 'hex')['key'];
        $plaintext = 'Simulasi 3-Key 3DES EDE dengan karakter khusus #$%&!';

        $encrypted = $this->service->encrypt($plaintext, $key, TripleDesEncryptionService::VARIANT_3KEY, 'hex', true);
        $this->assertSame(168, $encrypted['theoretical_key_bits']);
        $this->assertSame(112, $encrypted['effective_key_bits']);
        $this->assertFalse($encrypted['k3_equals_k1']);

        $decrypted = $this->service->decrypt(
            $encrypted['ciphertext_base64'],
            $key,
            TripleDesEncryptionService::VARIANT_3KEY,
            'hex',
            $encrypted['hmac_sha256'],
        );

        $this->assertSame($plaintext, $decrypted['plaintext']);
        $this->assertTrue($decrypted['hmac_verified']);
    }

    public function test_3des_matches_manual_ede_single_block(): void
    {
        $k1 = (string) hex2bin('0123456789ABCDEF');
        $k2 = (string) hex2bin('FEDCBA9876543210');
        $k3 = (string) hex2bin('133457799BBCDFF1');
        $block = 'ABCDEFGH'; // exact 8 bytes

        // Manual E(K3, D(K2, E(K1, P)))
        $d1 = new DES('ecb');
        $d1->disablePadding();
        $d1->setKey($k1);
        $step1 = $d1->encrypt($block);

        $d2 = new DES('ecb');
        $d2->disablePadding();
        $d2->setKey($k2);
        $step2 = $d2->decrypt($step1);

        $d3 = new DES('ecb');
        $d3->disablePadding();
        $d3->setKey($k3);
        $expectedRaw = $d3->encrypt($step2);

        // Encrypt via TripleDesEncryptionService with zero IV on first 8-byte block
        $iv = str_repeat("\x00", 8);
        $encrypted = $this->service->encrypt(
            $block,
            bin2hex($k1 . $k2 . $k3),
            TripleDesEncryptionService::VARIANT_3KEY,
            'hex',
            false,
            $iv,
        );

        $payload = (string) base64_decode($encrypted['ciphertext_base64'], true);
        $firstCipherBlock = substr($payload, 8, 8);

        $this->assertSame(bin2hex($expectedRaw), bin2hex($firstCipherBlock));
    }

    public function test_variant_key_length_mismatch_is_rejected(): void
    {
        $key16 = $this->service->generateKey(TripleDesEncryptionService::VARIANT_2KEY)['key'];

        $this->expectException(CipherException::class);
        $this->service->encrypt('Halo 3DES', $key16, TripleDesEncryptionService::VARIANT_3KEY);
    }
}
