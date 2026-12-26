@extends('layouts.app')

@section('title', 'DES')
@section('page_title', 'DES')

@section('content')
<div id="cipher-lab-root"
     class="space-y-12"
     data-algo="des"
     data-generate-url="{{ route('api.des.generate-key') }}"
     data-encrypt-url="{{ route('api.des.encrypt') }}"
     data-decrypt-url="{{ route('api.des.decrypt') }}">

    <!-- Minimal Header -->
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <span class="inline-flex rounded-full border border-rose-200 bg-rose-50 px-3 py-0.5 text-xs font-semibold text-rose-700">
                Edukasi Historis • 56-bit Efektif • 16 Putaran
            </span>
            <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Simulasi Data Encryption Standard (DES)</h2>
            <p class="mt-1 text-sm text-slate-500">Hanya untuk pembelajaran — mode CBC digunakan sebagai implementasi simulasi aplikasi.</p>
        </div>

        <button id="btn-clear" type="button" class="btn-danger self-start sm:self-auto inline-flex items-center gap-1.5 text-xs">
            <x-icon name="trash" class="h-3.5 w-3.5" />
            <span>Bersihkan</span>
        </button>
    </div>

    <!-- Clean 2-Column Simulator -->
    <div class="grid gap-8 lg:grid-cols-12 items-start">
        <section class="lab-card p-6 sm:p-8 lg:col-span-6 space-y-6">
            <div class="flex rounded-xl bg-slate-100 p-1" role="tablist">
                <button id="mode-tab-encrypt" type="button" class="mode-tab active">
                    <x-icon name="lock" class="h-4 w-4" />
                    <span>Enkripsi</span>
                </button>
                <button id="mode-tab-decrypt" type="button" class="mode-tab">
                    <x-icon name="shield" class="h-4 w-4" />
                    <span>Dekripsi</span>
                </button>
            </div>

            <div id="panel-mode-encrypt" class="space-y-5">
                <div>
                    <div class="mb-2 flex items-center justify-between">
                        <label for="lab-plaintext" class="text-sm font-semibold text-slate-800">1. Pesan (Plaintext)</label>
                        <span id="plaintext-byte-count" class="text-xs font-mono text-slate-400">0 byte</span>
                    </div>
                    <textarea id="lab-plaintext" rows="4" class="lab-input" placeholder="Tulis pesan untuk simulasi DES..."></textarea>
                    <div class="mt-2.5 flex flex-wrap items-center gap-1.5">
                        <span class="text-[11px] text-slate-400 mr-1">Contoh:</span>
                        <button type="button" data-sample-text="Dokumen Digital" class="rounded-md bg-slate-100 px-2 py-0.5 text-[11px] font-mono text-slate-600 hover:bg-cyan-50 hover:text-cyan-700">Dokumen Digital</button>
                        <button type="button" data-sample-text="Test DES @2026!" class="rounded-md bg-slate-100 px-2 py-0.5 text-[11px] font-mono text-slate-600 hover:bg-cyan-50 hover:text-cyan-700">Test DES @2026!</button>
                    </div>
                </div>
            </div>

            <div id="panel-mode-decrypt" class="hidden space-y-5">
                <div>
                    <label for="lab-ciphertext" class="mb-2 block text-sm font-semibold text-slate-800">1. Ciphertext (Base64)</label>
                    <textarea id="lab-ciphertext" rows="4" class="lab-input font-mono text-xs sm:text-sm" placeholder="Tempel hasil ciphertext Base64 di sini..."></textarea>
                </div>
            </div>

            <div>
                <div class="mb-2 flex items-center justify-between">
                    <label for="lab-key" class="text-sm font-semibold text-slate-800">2. Kunci DES (8 byte)</label>
                    <span id="key-byte-count" class="text-xs font-mono text-slate-400">0/8 byte</span>
                </div>
                <div class="flex gap-2">
                    <input id="lab-key" type="text" class="lab-input font-mono text-sm" placeholder="Tepat 8 byte (mis. kunciDES)" autocomplete="off" spellcheck="false">
                    <button id="btn-toggle-key" type="button" class="btn-secondary shrink-0 px-3 text-xs">Sembunyi</button>
                </div>
                <button id="btn-generate-key" type="button" class="mt-2.5 inline-flex items-center gap-1.5 text-xs font-semibold text-cyan-700 hover:text-cyan-800">
                    <x-icon name="key" class="h-3.5 w-3.5" />
                    <span>Buat kunci acak otomatis</span>
                </button>
            </div>

            <details class="rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3">
                <summary class="flex cursor-pointer items-center justify-between text-xs font-semibold text-slate-600">
                    <span>Opsi Lanjutan (Format Kunci &amp; HMAC)</span>
                    <span class="text-slate-400">▾</span>
                </summary>
                <div class="mt-4 space-y-4 border-t border-slate-200 pt-4">
                    <div>
                        <label for="lab-key-format" class="mb-1 block text-xs font-medium text-slate-600">Format Kunci</label>
                        <select id="lab-key-format" class="lab-input text-sm py-2">
                            <option value="text">Text (8 karakter ASCII)</option>
                            <option value="hex">Hex (16 karakter hex)</option>
                        </select>
                    </div>
                    <label class="flex cursor-pointer items-start gap-2.5 text-xs text-slate-700">
                        <input id="lab-hmac-toggle" type="checkbox" checked class="mt-0.5 h-4 w-4 rounded border-slate-300 text-cyan-600 focus:ring-cyan-500">
                        <span>Aktifkan <strong>HMAC-SHA256</strong> untuk integritas ciphertext.</span>
                    </label>
                    <div>
                        <label for="lab-hmac" class="mb-1 block text-xs font-medium text-slate-600">Tag HMAC-SHA256 (opsional saat dekripsi)</label>
                        <input id="lab-hmac" type="text" class="lab-input font-mono text-xs py-2" placeholder="64 karakter hex" autocomplete="off" spellcheck="false">
                    </div>
                </div>
            </details>

            <div class="pt-1">
                <button id="btn-encrypt" type="button" class="btn-cyan w-full inline-flex items-center justify-center gap-2 text-sm py-3.5">
                    <x-icon name="lock" class="h-4 w-4" />
                    <span>Enkripsi Sekarang</span>
                </button>
                <button id="btn-decrypt" type="button" class="lab-hidden btn-navy w-full inline-flex items-center justify-center gap-2 text-sm py-3.5">
                    <x-icon name="shield" class="h-4 w-4" />
                    <span>Dekripsi Sekarang</span>
                </button>
            </div>
        </section>

        <!-- Result Card -->
        <section class="lab-card p-6 sm:p-8 lg:col-span-6 min-h-[380px] flex flex-col">
            <h3 class="text-sm font-semibold text-slate-800">Hasil</h3>

            <div id="lab-status" class="mt-4 hidden"></div>

            <div id="out-empty" class="flex flex-1 flex-col items-center justify-center py-12 text-center">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                    <x-icon name="lock" class="h-6 w-6" />
                </div>
                <p class="mt-4 text-sm font-semibold text-slate-700">Belum ada hasil</p>
                <p class="mt-1 max-w-xs text-xs leading-relaxed text-slate-500">
                    Masukkan pesan &amp; kunci 8 byte untuk menjalankan simulasi DES.
                </p>
            </div>

            <div id="out-encrypt-card" class="hidden mt-5 space-y-5">
                <div class="rounded-xl bg-slate-50 border border-slate-200 p-4">
                    <div class="flex items-center justify-between mb-1.5">
                        <span class="text-xs font-semibold text-slate-500">Ciphertext (Base64)</span>
                        <button id="btn-copy-cipher" type="button" class="text-xs font-semibold text-cyan-700 hover:text-cyan-800">Salin</button>
                    </div>
                    <p id="out-ciphertext" class="mono-scroll text-sm text-slate-900">—</p>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <p class="text-[11px] font-medium text-slate-400">IV Acak (8 Byte)</p>
                        <p id="out-iv-hex" class="mono-scroll mt-1 text-xs text-slate-700">—</p>
                    </div>
                    <div>
                        <p class="text-[11px] font-medium text-slate-400">Waktu Proses</p>
                        <p id="out-duration" class="mt-1 font-mono text-xs font-semibold text-slate-800">—</p>
                    </div>
                </div>

                <details class="text-xs text-slate-500">
                    <summary class="cursor-pointer font-medium text-slate-600 hover:text-cyan-700">Detail teknis &amp; HMAC ▾</summary>
                    <div class="mt-3 space-y-2 rounded-xl bg-slate-50 p-3 border border-slate-200">
                        <div class="flex items-center justify-between">
                            <span class="font-medium text-slate-500">HMAC-SHA256</span>
                            <button id="btn-copy-hmac" type="button" class="font-semibold text-cyan-700">Salin</button>
                        </div>
                        <p id="out-hmac" class="mono-scroll text-[11px] text-slate-700">—</p>
                        <p id="out-details" class="font-mono text-[11px] text-slate-400 pt-1">—</p>
                    </div>
                </details>

                <button id="btn-jump-decrypt" type="button" class="btn-secondary w-full inline-flex items-center justify-center gap-2 text-sm">
                    <span>Lanjut Uji Dekripsi</span>
                    <x-icon name="arrow-right" class="h-4 w-4" />
                </button>
            </div>

            <div id="out-decrypt-card" class="hidden mt-5 space-y-5">
                <div class="rounded-xl bg-emerald-50/70 border border-emerald-200 p-5">
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <span class="text-xs font-semibold text-emerald-800">Pesan Asli (Plaintext)</span>
                        <button id="btn-copy-decrypted" type="button" class="text-xs font-semibold text-emerald-700 hover:text-emerald-800">Salin</button>
                    </div>
                    <p id="out-decrypted" class="break-words text-base font-medium text-slate-900">—</p>
                </div>
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div id="out-match"></div>
                    <span id="out-decrypt-duration" class="font-mono text-xs text-slate-500">—</span>
                </div>
                <div class="text-xs text-slate-400">
                    IV terpisah: <span id="out-decrypt-iv" class="font-mono text-slate-600">—</span>
                </div>
            </div>
        </section>
    </div>

    <!-- Tabbed Reference -->
    <section class="lab-card overflow-hidden" data-info-tabs>
        <div class="flex overflow-x-auto border-b border-slate-200 px-6">
            <button type="button" data-info-tab="feistel" class="info-tab active">Struktur Feistel</button>
            <button type="button" data-info-tab="vector" class="info-tab">Contoh Baku Jurnal 1</button>
            <button type="button" data-info-tab="security" class="info-tab">Keterbatasan Keamanan</button>
        </div>

        <div class="p-6 sm:p-8">
            <div data-info-panel="feistel" class="space-y-6">
                <div class="inline-block rounded-xl bg-slate-900 px-5 py-3 font-mono text-sm text-cyan-300">
                    L<sub>i</sub> = R<sub>i−1</sub> &nbsp;&nbsp;|&nbsp;&nbsp; R<sub>i</sub> = L<sub>i−1</sub> ⊕ f(R<sub>i−1</sub>, K<sub>i</sub>)
                </div>

                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3 text-sm">
                    @foreach([
                        ['1. Initial Permutation (IP)', 'Mengacak urutan bit blok 64-bit.'],
                        ['2. Key Schedule', 'PC-1 memangkas kunci 64-bit menjadi 56-bit efektif.'],
                        ['3. 16 Subkunci', 'Pergeseran kiri + PC-2 menghasilkan K₁…K₁₆ (48-bit).'],
                        ['4. Bagi Blok L & R', 'Blok dibagi dua bagian masing-masing 32-bit.'],
                        ['5. 16 Putaran Feistel', 'Ekspansi → XOR Kᵢ → 8 S-Box → Permutasi P.'],
                        ['6. Final Permutation', 'Tukar R₁₆L₁₆ lalu terapkan IP⁻¹. Dekripsi membalik K₁₆…K₁.'],
                    ] as $step)
                        <div>
                            <h4 class="font-bold text-slate-900">{{ $step[0] }}</h4>
                            <p class="mt-1 text-xs text-slate-600 sm:text-sm">{{ $step[1] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div data-info-panel="vector" class="hidden space-y-4">
                <div class="flex items-center gap-2">
                    <span class="text-sm font-semibold text-slate-800">Uji Live Contoh Baku DES (Blok Tunggal 64-bit)</span>
                    @if($workedExample['matches_journal'])
                        <span class="rounded-full bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700">Cocok</span>
                    @endif
                </div>
                <dl class="grid gap-4 sm:grid-cols-2 rounded-xl bg-slate-50 border border-slate-200 p-5 font-mono text-xs">
                    <div><dt class="text-slate-400">Plaintext (M)</dt><dd class="mt-1 text-slate-900 font-semibold">{{ $workedExample['plaintext_hex'] }}</dd></div>
                    <div><dt class="text-slate-400">Kunci (K)</dt><dd class="mt-1 text-slate-900 font-semibold">{{ $workedExample['key_hex'] }}</dd></div>
                    <div><dt class="text-slate-400">Ciphertext Jurnal</dt><dd class="mt-1 text-slate-700">{{ $workedExample['expected_ciphertext_hex'] }}</dd></div>
                    <div><dt class="text-slate-400">Ciphertext Aktual PHP</dt><dd class="mt-1 text-emerald-700 font-semibold">{{ $workedExample['actual_ciphertext_hex'] }}</dd></div>
                </dl>
            </div>

            <div data-info-panel="security" class="hidden space-y-4">
                <x-security-banner type="danger" title="Tidak Aman untuk Produksi:">
                    DES hanya memiliki 56-bit kunci efektif (<strong>2<sup>56</sup> ≈ 72 kuadriliun</strong> kunci) sehingga rentan serangan <em>brute-force</em>.
                </x-security-banner>
                <p class="text-sm leading-relaxed text-slate-600">
                    Mode <strong>CBC + IV acak 8 byte + PKCS7</strong> merupakan pilihan implementasi simulasi aplikasi ini, bukan spesifikasi mode yang ditetapkan secara baku pada jurnal DES.
                </p>
            </div>
        </div>
    </section>
</div>
@endsection
