<?php

namespace Tests\Feature;

use Tests\TestCase;

class BlockCipherLabTest extends TestCase
{
    public function test_all_pages_render_successfully_with_security_headers(): void
    {
        $routes = [
            '/' => 'BLOCKCIPHER',
            '/aes-128' => 'AES-128',
            '/des' => 'Data Encryption Standard',
            '/triple-des' => 'Triple DES',
            '/compare' => 'Compare Algorithms',
            '/learn' => 'Learn Block Cipher',
            '/about-research' => 'Integrasi Tiga Penelitian Ilmiah',
        ];

        foreach ($routes as $uri => $expectedText) {
            $response = $this->get($uri);
            $response->assertOk();
            $response->assertSee($expectedText);
            $response->assertHeader('X-Content-Type-Options', 'nosniff');
            $response->assertHeader('X-Frame-Options', 'DENY');
        }
    }

    public function test_aes_api_workflow(): void
    {
        $key = $this->postJson('/api/aes/generate-key', ['format' => 'text'])
            ->assertOk()
            ->json('data.key');

        $encrypted = $this->postJson('/api/aes/encrypt', [
            'plaintext' => 'Test@#2026!',
            'key' => $key,
            'key_format' => 'text',
            'with_hmac' => true,
        ])->assertOk()->json('data');

        $this->postJson('/api/aes/decrypt', [
            'ciphertext' => $encrypted['ciphertext_base64'],
            'key' => $key,
            'key_format' => 'text',
            'hmac' => $encrypted['hmac_sha256'],
        ])
            ->assertOk()
            ->assertJsonPath('data.plaintext', 'Test@#2026!')
            ->assertJsonPath('data.hmac_verified', true);
    }

    public function test_des_api_workflow_and_validation(): void
    {
        $this->postJson('/api/des/encrypt', [
            'plaintext' => 'Halo DES',
            'key' => 'short',
        ])->assertStatus(422);

        $key = $this->postJson('/api/des/generate-key', ['format' => 'hex'])
            ->assertOk()
            ->json('data.key');

        $encrypted = $this->postJson('/api/des/encrypt', [
            'plaintext' => 'Dokumen Rahasia #1',
            'key' => $key,
            'key_format' => 'hex',
            'with_hmac' => true,
        ])->assertOk()->json('data');

        $this->postJson('/api/des/decrypt', [
            'ciphertext' => $encrypted['ciphertext_base64'],
            'key' => $key,
            'key_format' => 'hex',
            'hmac' => $encrypted['hmac_sha256'],
        ])
            ->assertOk()
            ->assertJsonPath('data.plaintext', 'Dokumen Rahasia #1');
    }

    public function test_triple_des_api_workflow_for_both_variants(): void
    {
        foreach (['2-key', '3-key'] as $variant) {
            $key = $this->postJson('/api/3des/generate-key', [
                'variant' => $variant,
                'format' => 'text',
            ])->assertOk()->json('data.key');

            $encrypted = $this->postJson('/api/3des/encrypt', [
                'plaintext' => "Pengujian 3DES varian {$variant}!",
                'key' => $key,
                'variant' => $variant,
                'key_format' => 'text',
                'with_hmac' => true,
            ])->assertOk()->json('data');

            $this->postJson('/api/3des/decrypt', [
                'ciphertext' => $encrypted['ciphertext_base64'],
                'key' => $key,
                'variant' => $variant,
                'key_format' => 'text',
                'hmac' => $encrypted['hmac_sha256'],
            ])
                ->assertOk()
                ->assertJsonPath('data.plaintext', "Pengujian 3DES varian {$variant}!");
        }
    }

    public function test_comparison_api_returns_actual_measurements_for_all_algorithms(): void
    {
        $response = $this->postJson('/api/compare', [
            'plaintext' => 'Perbandingan aktual AES-128, DES, dan 3DES!',
            'iterations' => 5,
        ])->assertOk();

        $results = $response->json('data.results');
        $this->assertCount(4, $results);

        foreach ($results as $row) {
            $this->assertTrue($row['decrypted_match']);
            $this->assertGreaterThan(0, $row['payload_bytes']);
            $this->assertGreaterThanOrEqual(0, $row['avg_encrypt_us']);
            $this->assertGreaterThanOrEqual(0, $row['avg_decrypt_us']);
        }
    }
}
