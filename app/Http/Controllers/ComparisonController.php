<?php

namespace App\Http\Controllers;

use App\Http\Requests\CompareRequest;
use App\Services\AlgorithmComparisonService;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class ComparisonController extends Controller
{
    public function __construct(
        private readonly AlgorithmComparisonService $service,
    ) {
    }

    public function index(): View
    {
        return view('pages.compare', [
            'matrix' => $this->service->specificationMatrix(),
        ]);
    }

    public function run(CompareRequest $request): JsonResponse
    {
        $result = $this->service->compare(
            plaintext: (string) $request->validated('plaintext'),
            iterations: (int) ($request->validated('iterations') ?? 10),
        );

        return response()->json([
            'ok' => true,
            'message' => 'Pengujian perbandingan aktual berhasil dijalankan.',
            'data' => $result,
        ]);
    }
}
