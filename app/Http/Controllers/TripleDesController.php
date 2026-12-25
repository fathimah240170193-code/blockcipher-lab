<?php

namespace App\Http\Controllers;

use App\Exceptions\CipherException;
use App\Http\Requests\DecryptRequest;
use App\Http\Requests\EncryptRequest;
use App\Services\TripleDesEncryptionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TripleDesController extends Controller
{
    public function __construct(
        private readonly TripleDesEncryptionService $service,
    ) {
    }

    public function index(): View
    {
        return view('pages.triple-des');
    }

    public function generateKey(Request $request): JsonResponse
    {
        $variant = in_array($request->input('variant'), ['2-key', '3-key'], true)
            ? $request->input('variant')
            : TripleDesEncryptionService::VARIANT_3KEY;

        $format = in_array($request->input('format'), ['text', 'hex'], true)
            ? $request->input('format')
            : 'text';

        return response()->json([
            'ok' => true,
            'data' => $this->service->generateKey($variant, $format),
        ]);
    }

    public function encrypt(EncryptRequest $request): JsonResponse
    {
        $variant = (string) ($request->validated('variant') ?? TripleDesEncryptionService::VARIANT_3KEY);

        try {
            $result = $this->service->encrypt(
                plaintext: (string) $request->validated('plaintext'),
                key: (string) $request->validated('key'),
                variant: $variant,
                keyFormat: (string) ($request->validated('key_format') ?? 'text'),
                withHmac: (bool) ($request->validated('with_hmac') ?? true),
            );

            return response()->json([
                'ok' => true,
                'message' => 'Enkripsi 3DES-EDE-CBC (simulasi) berhasil dijalankan.',
                'data' => $result,
            ]);
        } catch (CipherException $e) {
            return response()->json([
                'ok' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function decrypt(DecryptRequest $request): JsonResponse
    {
        $variant = (string) ($request->validated('variant') ?? TripleDesEncryptionService::VARIANT_3KEY);

        try {
            $result = $this->service->decrypt(
                ciphertextBase64: (string) $request->validated('ciphertext'),
                key: (string) $request->validated('key'),
                variant: $variant,
                keyFormat: (string) ($request->validated('key_format') ?? 'text'),
                hmacHex: $request->validated('hmac'),
            );

            return response()->json([
                'ok' => true,
                'message' => 'Dekripsi 3DES-EDE-CBC (simulasi) berhasil dijalankan.',
                'data' => $result,
            ]);
        } catch (CipherException $e) {
            return response()->json([
                'ok' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }
}
