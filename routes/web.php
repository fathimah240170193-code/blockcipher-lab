<?php

use App\Http\Controllers\AesController;
use App\Http\Controllers\ComparisonController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DesController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\TripleDesController;
use Illuminate\Support\Facades\Route;

// Web Pages
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/aes-128', [AesController::class, 'index'])->name('aes');
Route::get('/des', [DesController::class, 'index'])->name('des');
Route::get('/triple-des', [TripleDesController::class, 'index'])->name('triple-des');
Route::get('/compare', [ComparisonController::class, 'index'])->name('compare');
Route::get('/learn', [PageController::class, 'learn'])->name('learn');
Route::get('/about-research', [PageController::class, 'research'])->name('research');

// CSRF-protected Simulation API Endpoints (web middleware group)
Route::prefix('api')->middleware('throttle:60,1')->group(function (): void {
    // AES-128
    Route::post('/aes/generate-key', [AesController::class, 'generateKey'])->name('api.aes.generate-key');
    Route::post('/aes/encrypt', [AesController::class, 'encrypt'])->name('api.aes.encrypt');
    Route::post('/aes/decrypt', [AesController::class, 'decrypt'])->name('api.aes.decrypt');

    // DES
    Route::post('/des/generate-key', [DesController::class, 'generateKey'])->name('api.des.generate-key');
    Route::post('/des/encrypt', [DesController::class, 'encrypt'])->name('api.des.encrypt');
    Route::post('/des/decrypt', [DesController::class, 'decrypt'])->name('api.des.decrypt');

    // Triple DES
    Route::post('/3des/generate-key', [TripleDesController::class, 'generateKey'])->name('api.3des.generate-key');
    Route::post('/3des/encrypt', [TripleDesController::class, 'encrypt'])->name('api.3des.encrypt');
    Route::post('/3des/decrypt', [TripleDesController::class, 'decrypt'])->name('api.3des.decrypt');

    // Live Comparison
    Route::post('/compare', [ComparisonController::class, 'run'])->name('api.compare.run');
});
