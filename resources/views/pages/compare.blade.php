@extends('layouts.app')

@section('title', 'Compare Algorithms')
@section('page_title', 'Compare Algorithms')

@section('content')
<div id="compare-lab-root" class="space-y-12" data-compare-url="{{ route('api.compare.run') }}">
    <!-- Minimal Header -->
    <div>
        <h2 class="text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Bandingkan Algoritma</h2>
        <p class="mt-1.5 text-sm text-slate-500">Uji satu pesan yang sama pada AES-128, DES, dan 3DES secara langsung.</p>
    </div>

    <!-- Clean Live Benchmark Form -->
    <section class="lab-card p-6 sm:p-8">
        <form id="compare-form" class="space-y-6">
            <div>
                <div class="mb-2 flex items-center justify-between">
                    <label for="compare-plaintext" class="text-sm font-semibold text-slate-800">Pesan Pengujian</label>
                    <span id="compare-byte-count" class="text-xs font-mono text-slate-400">0 byte</span>
                </div>
                <textarea id="compare-plaintext" rows="3" class="lab-input"
                    placeholder="Masukkan teks yang ingin dibandingkan...">Integrasi penelitian AES-128, DES, dan Triple DES (3DES) dalam BLOCKCIPHER LAB.</textarea>
                <div class="mt-2.5 flex flex-wrap items-center gap-1.5">
                    <span class="text-[11px] text-slate-400 mr-1">Contoh:</span>
                    <button type="button" data-sample-compare="BLOCKCIPHER LAB: Uji perbandingan AES-128, DES, dan 3DES!"
                        class="rounded-md bg-slate-100 px-2.5 py-0.5 text-[11px] text-slate-600 hover:bg-cyan-50 hover:text-cyan-700">
                        Teks Pendek
                    </button>
                    <button type="button" data-sample-compare="{{ str_repeat('Pengujian kinerja kriptografi block cipher 2026. ', 15) }}"
                        class="rounded-md bg-slate-100 px-2.5 py-0.5 text-[11px] text-slate-600 hover:bg-cyan-50 hover:text-cyan-700">
                        Teks Panjang (~700B)
                    </button>
                </div>
            </div>

            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div class="w-full sm:w-56">
                    <label for="compare-iterations" class="mb-1.5 block text-xs font-semibold text-slate-600">Iterasi Rata-rata</label>
                    <select id="compare-iterations" class="lab-input text-sm py-2.5">
                        <option value="1">1 iterasi</option>
                        <option value="10" selected>10 iterasi</option>
                        <option value="25">25 iterasi</option>
                        <option value="50">50 iterasi</option>
                    </select>
                </div>

                <div class="flex gap-2.5">
                    <button id="btn-run-compare" type="submit" class="btn-cyan inline-flex items-center gap-2 text-sm">
                        <x-icon name="chart" class="h-4 w-4" />
                        <span>Jalankan Uji</span>
                    </button>
                    <button id="btn-clear-compare" type="button" class="btn-secondary text-sm">Bersihkan</button>
                </div>
            </div>
        </form>

        <div id="compare-status" class="mt-5 hidden"></div>
    </section>

    <!-- Live Results -->
    <div id="compare-results-wrap" class="hidden space-y-8">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <span id="compare-fastest-badge" class="inline-flex rounded-full border border-emerald-200 bg-emerald-50 px-3.5 py-1 text-xs font-semibold text-emerald-700"></span>
            <span id="compare-size-info" class="text-xs font-mono text-slate-500"></span>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <div class="lab-card p-6 sm:p-7">
                <h3 class="text-sm font-bold text-slate-900">Waktu Proses Rata-rata (µs)</h3>
                <p class="mt-0.5 text-xs text-slate-500">Lebih rendah berarti lebih cepat.</p>
                <div class="mt-5 h-64">
                    <canvas id="compare-timing-chart"></canvas>
                </div>
            </div>
            <div class="lab-card p-6 sm:p-7">
                <h3 class="text-sm font-bold text-slate-900">Ukuran Payload (Byte)</h3>
                <p class="mt-0.5 text-xs text-slate-500">Termasuk IV acak + padding PKCS7.</p>
                <div class="mt-5 h-64">
                    <canvas id="compare-size-chart"></canvas>
                </div>
            </div>
        </div>

        <div class="lab-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-5 py-3.5">Algoritma</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5">Ciphertext (Base64)</th>
                            <th class="px-5 py-3.5">Waktu</th>
                            <th class="px-5 py-3.5 text-center">Dekripsi</th>
                        </tr>
                    </thead>
                    <tbody id="compare-results-body" class="text-xs sm:text-sm"></tbody>
                </table>
            </div>
        </div>

        <p id="compare-env-info" class="text-[11px] font-mono text-slate-400 leading-relaxed"></p>
    </div>

    <!-- Clean Static Specification Table -->
    <section class="lab-card overflow-hidden">
        <div class="border-b border-slate-100 px-6 py-5">
            <h3 class="text-base font-bold text-slate-900">Tabel Perbandingan Spesifikasi</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-3.5">Parameter</th>
                        <th class="px-6 py-3.5 text-emerald-700">AES-128</th>
                        <th class="px-6 py-3.5 text-rose-700">DES</th>
                        <th class="px-6 py-3.5 text-amber-700">3DES</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($matrix as $row)
                        <tr>
                            <td class="px-6 py-3.5 font-medium text-slate-800 whitespace-nowrap">{{ $row['parameter'] }}</td>
                            <td class="px-6 py-3.5 text-slate-600">{{ $row['aes'] }}</td>
                            <td class="px-6 py-3.5 text-slate-600">{{ $row['des'] }}</td>
                            <td class="px-6 py-3.5 text-slate-600">{{ $row['tdes'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
