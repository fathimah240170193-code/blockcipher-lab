@extends('layouts.app')

@section('title', 'Compare Algorithms')
@section('breadcrumb', 'Analisis & Perbandingan')
@section('page_title', 'Compare Algorithms: AES-128 vs DES vs 3DES')

@section('content')
<div id="compare-lab-root" data-compare-url="{{ route('api.compare.run') }}">
    <!-- Header -->
    <div class="mb-6">
        <div class="inline-flex items-center gap-2 rounded-full border border-cyan-400/30 bg-cyan-500/10 px-3 py-1 text-xs font-semibold text-cyan-200">
            Pengukuran Langsung &amp; Aktual (Zero Hardcoded Numbers)
        </div>
        <h2 class="mt-2.5 text-2xl font-extrabold text-white">Perbandingan Algoritma Block Cipher</h2>
        <p class="mt-1 max-w-3xl text-sm text-slate-400">
            Inti integrasi tiga jurnal penelitian: bandingkan karakteristik arsitektur sekaligus jalankan enkripsi,
            dekripsi, dan pencatatan waktu proses secara langsung menggunakan plaintext yang sama pada perangkat server saat ini.
        </p>
    </div>

    <!-- Static Specification Matrix -->
    <section class="lab-card overflow-hidden">
        <div class="border-b border-slate-800/80 p-5">
            <h3 class="text-base font-bold text-white">Tabel Perbandingan Karakteristik Arsitektur</h3>
            <p class="mt-0.5 text-xs text-slate-400">Dirangkum langsung dari ketiga jurnal penelitian JIKUM.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-950/75 text-[11px] uppercase tracking-wider text-slate-400">
                    <tr>
                        <th class="px-5 py-3.5">Parameter</th>
                        <th class="px-5 py-3.5 text-emerald-300">AES-128</th>
                        <th class="px-5 py-3.5 text-rose-300">DES</th>
                        <th class="px-5 py-3.5 text-amber-300">3DES</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/75 text-xs sm:text-sm">
                    @foreach($matrix as $row)
                        <tr class="hover:bg-cyan-500/5 transition-colors">
                            <td class="px-5 py-3.5 font-semibold text-slate-200 whitespace-nowrap">{{ $row['parameter'] }}</td>
                            <td class="px-5 py-3.5 text-slate-300">{{ $row['aes'] }}</td>
                            <td class="px-5 py-3.5 text-slate-300">{{ $row['des'] }}</td>
                            <td class="px-5 py-3.5 text-slate-300">{{ $row['tdes'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <!-- Live Comparison Form -->
    <section class="mt-8 lab-card p-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <h3 class="text-lg font-bold text-white">Pengujian Perbandingan Langsung (Live Benchmark)</h3>
                <p class="mt-0.5 text-xs text-slate-400">
                    Satu plaintext yang sama dienkripsi &amp; didekripsi dengan AES-128, DES, 3DES (2-Key), dan 3DES (3-Key) menggunakan timer <code class="font-mono text-cyan-300">hrtime(true)</code>.
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <button type="button" data-sample-compare="BLOCKCIPHER LAB: Uji perbandingan AES-128, DES, dan Triple DES!"
                    class="rounded-lg border border-slate-700 bg-slate-900/70 px-2.5 py-1 text-xs text-cyan-200 hover:border-cyan-400/50">
                    Teks Pendek
                </button>
                <button type="button" data-sample-compare="{{ str_repeat('Pengujian kinerja kriptografi block cipher pada teks panjang 2026. ', 12) }}"
                    class="rounded-lg border border-slate-700 bg-slate-900/70 px-2.5 py-1 text-xs text-cyan-200 hover:border-cyan-400/50">
                    Teks Panjang (~760B)
                </button>
            </div>
        </div>

        <form id="compare-form" class="mt-5 space-y-4">
            <div>
                <div class="mb-1.5 flex items-center justify-between">
                    <label for="compare-plaintext" class="text-xs font-semibold uppercase tracking-wider text-slate-300">Plaintext Pengujian</label>
                    <span id="compare-byte-count" class="text-xs font-mono text-slate-400">0 karakter • 0 byte</span>
                </div>
                <textarea id="compare-plaintext" rows="4" class="lab-input"
                    placeholder="Masukkan pesan yang ingin diuji pada seluruh algoritma...">Integrasi penelitian AES-128, DES, dan Triple DES (3DES) dalam BLOCKCIPHER LAB.</textarea>
            </div>

            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div class="w-full sm:max-w-xs">
                    <label for="compare-iterations" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-300">
                        Jumlah Iterasi Rata-rata (1–100)
                    </label>
                    <select id="compare-iterations" class="lab-input font-mono text-sm">
                        <option value="1">1 iterasi (cepat)</option>
                        <option value="10" selected>10 iterasi (stabil &amp; direkomendasikan)</option>
                        <option value="25">25 iterasi (lebih akurat)</option>
                        <option value="50">50 iterasi (benchmark halus)</option>
                    </select>
                </div>

                <div class="flex flex-wrap gap-2.5">
                    <button id="btn-run-compare" type="submit" class="btn-cyan inline-flex items-center gap-2 text-sm">
                        <x-icon name="chart" class="h-4 w-4" />
                        <span>Jalankan Perbandingan</span>
                    </button>
                    <button id="btn-clear-compare" type="button" class="btn-danger inline-flex items-center gap-2 text-sm">
                        <x-icon name="trash" class="h-4 w-4" />
                        <span>Clear</span>
                    </button>
                </div>
            </div>
        </form>

        <div id="compare-status" class="mt-5 hidden"></div>
    </section>

    <!-- Results Section -->
    <div id="compare-results-wrap" class="mt-8 hidden space-y-6">
        <!-- Summary badges -->
        <div class="flex flex-wrap items-center justify-between gap-3">
            <span id="compare-fastest-badge" class="inline-flex items-center gap-2 rounded-full border border-emerald-400/35 bg-emerald-500/15 px-4 py-1.5 text-xs font-semibold text-emerald-300"></span>
            <span id="compare-size-info" class="text-xs font-mono text-slate-400"></span>
        </div>

        <!-- Charts -->
        <div class="grid gap-6 lg:grid-cols-2">
            <div class="lab-card p-6">
                <h4 class="text-sm font-bold text-white">Grafik Waktu Proses Rata-rata (µs)</h4>
                <p class="mt-0.5 text-xs text-slate-400">Diukur aktual pada sesi ini — nilai lebih rendah berarti lebih cepat.</p>
                <div class="mt-4 h-72">
                    <canvas id="compare-timing-chart"></canvas>
                </div>
            </div>
            <div class="lab-card p-6">
                <h4 class="text-sm font-bold text-white">Perbandingan Ukuran Paket IV + Ciphertext (Byte)</h4>
                <p class="mt-0.5 text-xs text-slate-400">Memperlihatkan pengaruh ukuran blok (16B vs 8B) dan IV terhadap overhead.</p>
                <div class="mt-4 h-72">
                    <canvas id="compare-size-chart"></canvas>
                </div>
            </div>
        </div>

        <!-- Actual Results Table -->
        <div class="lab-card overflow-hidden">
            <div class="border-b border-slate-800/80 p-5">
                <h4 class="text-base font-bold text-white">Hasil Pengukuran Aktual</h4>
                <p class="mt-0.5 text-xs text-slate-400">Semua ciphertext merupakan hasil enkripsi real-time dengan kunci CSPRNG sekali pakai (tidak disimpan).</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-950/75 text-[11px] uppercase tracking-wider text-slate-400">
                        <tr>
                            <th class="px-4 py-3.5">Algoritma</th>
                            <th class="px-4 py-3.5">Blok / Putaran</th>
                            <th class="px-4 py-3.5">Status</th>
                            <th class="px-4 py-3.5">Sample Ciphertext (Base64)</th>
                            <th class="px-4 py-3.5">Waktu Rata-rata</th>
                            <th class="px-4 py-3.5 text-center">Dekripsi</th>
                        </tr>
                    </thead>
                    <tbody id="compare-results-body" class="text-xs sm:text-[13px]"></tbody>
                </table>
            </div>
        </div>

        <!-- Methodology disclaimer -->
        <div class="rounded-xl border border-slate-700/70 bg-slate-950/70 p-4 text-xs leading-relaxed text-slate-400">
            <p class="font-semibold text-slate-200">Transparansi Lingkungan &amp; Metodologi Pengujian</p>
            <p id="compare-env-info" class="mt-1 font-mono text-[11px] text-slate-400"></p>
        </div>
    </div>
</div>
@endsection
