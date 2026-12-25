<?php

namespace App\Http\Controllers;

use App\Exceptions\CipherException;
use App\Http\Requests\DecryptRequest;
use App\Http\Requests\EncryptRequest;
use App\Services\DesEncryptionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DesController extends Controller
{
    public function __construct(
        private readonly DesEncryptionService $service,
    ) {
    }

    public function index(): View
    {
        return view('pages.des', [
            'workedExample' => $this->service->verifyWorkedExample(),
        ]);
    }

    public function generateKey(Request $request): JsonResponse
    {
        $format = in_array($request->input('format'), ['text', 'hex'], true)
            ? $request->input('format')
            : 'text';

        return response()->json([
            'ok' => true,
            'data' => $this->service->generateKey($format),
        ]);
    }

    public function encrypt(EncryptRequest $request): JsonResponse
    {
        try {
            $result = $this->service->encrypt(
                plaintext: (string) $request->validated('plaintext'),
                key: (string) $request->validated('key'),
                keyFormat: (string) ($request->validated('key_format') ?? 'text'),
                withHmac: (bool) ($request->validated('with_hmac') ?? true),
            );

            return response()->json([
                'ok' => true,
                'message' => 'Enkripsi DES-CBC (simulasi) berhasil dijalankan.',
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
        try {
            $result = $this->service->decrypt(
                ciphertextBase64: (string) $request->validated('ciphertext'),
                key: (string) $request->validated('key'),
                keyFormat: (string) ($request->validated('key_format') ?? 'text'),
                hmacHex: $request->validated('hmac'),
            );

            return response()->json([
                'ok' => true,
                'message' => 'Dekripsi DES-CBC (simulasi) berhasil dijalankan.',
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
