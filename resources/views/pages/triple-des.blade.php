@extends('layouts.app')

@section('title', 'Triple DES (3DES)')
@section('page_title', 'Triple DES (3DES)')

@section('content')
<div id="cipher-lab-root"
     class="space-y-12"
     data-algo="3des"
     data-generate-url="{{ route('api.3des.generate-key') }}"
     data-encrypt-url="{{ route('api.3des.encrypt') }}"
     data-decrypt-url="{{ route('api.3des.decrypt') }}">

    <!-- Minimal Header -->
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <span class="inline-flex rounded-full border border-amber-200 bg-amber-50 px-3 py-0.5 text-xs font-semibold text-amber-800">
                Deprecated (NIST 2023) • EDE • 48 Putaran
            </span>
            <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Simulasi Triple DES (3DES)</h2>
            <p class="mt-1 text-sm text-slate-500">Skema E(K3, D(K2, E(K1, P))) untuk pembelajaran varian 2-Key dan 3-Key.</p>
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

            <!-- Variant Selector -->
            <div>
                <label for="lab-variant" class="mb-2 block text-sm font-semibold text-slate-800">Varian Kunci</label>
                <select id="lab-variant" class="lab-input text-sm">
                    <option value="3-key" selected>3-Key 3DES — 24 byte (168-bit teoritis)</option>
                    <option value="2-key">2-Key 3DES — 16 byte (K3 = K1, 112-bit)</option>
                </select>
            </div>

            <div id="panel-mode-encrypt" class="space-y-5">
                <div>
                    <div class="mb-2 flex items-center justify-between">
                        <label for="lab-plaintext" class="text-sm font-semibold text-slate-800">1. Pesan (Plaintext)</label>
                        <span id="plaintext-byte-count" class="text-xs font-mono text-slate-400">0 byte</span>
                    </div>
                    <textarea id="lab-plaintext" rows="3" class="lab-input" placeholder="Tulis pesan untuk simulasi 3DES..."></textarea>
                </div>
            </div>

            <div id="panel-mode-decrypt" class="hidden space-y-5">
                <div>
                    <label for="lab-ciphertext" class="mb-2 block text-sm font-semibold text-slate-800">1. Ciphertext (Base64)</label>
                    <textarea id="lab-ciphertext" rows="3" class="lab-input font-mono text-xs sm:text-sm" placeholder="Tempel hasil ciphertext Base64 di sini..."></textarea>
                </div>
            </div>

            <div>
                <div class="mb-2 flex items-center justify-between">
                    <label for="lab-key" class="text-sm font-semibold text-slate-800">2. Kunci 3DES</label>
                    <span id="key-byte-count" class="text-xs font-mono text-slate-400">0/24 byte</span>
                </div>
                <div class="flex gap-2">
                    <input id="lab-key" type="text" class="lab-input font-mono text-xs sm:text-sm" placeholder="16 byte (2-Key) atau 24 byte (3-Key)" autocomplete="off" spellcheck="false">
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
                            <option value="text">Text (UTF-8)</option>
                            <option value="hex">Hex</option>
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
                    <x-icon name="layers" class="h-6 w-6" />
                </div>
                <p class="mt-4 text-sm font-semibold text-slate-700">Belum ada hasil</p>
                <p class="mt-1 max-w-xs text-xs leading-relaxed text-slate-500">
                    Pilih varian 2-Key atau 3-Key, lalu jalankan enkripsi untuk melihat hasilnya.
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
            <button type="button" data-info-tab="ede" class="info-tab active">Alur EDE</button>
            <button type="button" data-info-tab="security" class="info-tab">Keamanan &amp; Kelemahan</button>
        </div>

        <div class="p-6 sm:p-8">
            <div data-info-panel="ede" class="space-y-5">
                <div class="flex items-center justify-between flex-wrap gap-2">
                    <p class="font-mono text-xs sm:text-sm text-cyan-800 font-semibold">Ciphertext = E(K3, D(K2, E(K1, Plaintext)))</p>
                    <span id="ede-variant-label" class="rounded-full bg-slate-100 px-3 py-0.5 text-xs font-medium text-slate-600">3-Key (168-bit teoritis)</span>
                </div>

                <div class="grid gap-4 sm:grid-cols-5 items-center text-center text-xs">
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-3.5 font-bold text-slate-800">Plaintext</div>
                    <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-3.5">
                        <div class="font-bold text-emerald-800">E(K1)</div>
                        <div id="ede-k1-fp" class="mt-0.5 font-mono text-[10px] text-emerald-700">8 byte</div>
                    </div>
                    <div class="rounded-xl border border-amber-200 bg-amber-50 p-3.5">
                        <div class="font-bold text-amber-800">D(K2)</div>
                        <div id="ede-k2-fp" class="mt-0.5 font-mono text-[10px] text-amber-700">8 byte</div>
                    </div>
                    <div class="rounded-xl border border-cyan-200 bg-cyan-50 p-3.5">
                        <div class="font-bold text-cyan-800">E(K3)</div>
                        <div class="mt-0.5 text-[10px] text-cyan-700"><span id="ede-k3-note">K3 independen</span></div>
                        <div id="ede-k3-fp" class="font-mono text-[10px] text-cyan-700">8 byte</div>
                    </div>
                    <div class="rounded-xl bg-[#0b162c] p-3.5 font-bold text-white">Ciphertext</div>
                </div>
                <p class="text-xs text-slate-500">
                    Total <strong>48 putaran DES</strong> (3 × 16). Pada dekripsi, urutan dibalik menjadi <code class="font-mono text-slate-700">D(K1, E(K2, D(K3, C)))</code>.
                </p>
            </div>

            <div data-info-panel="security" class="hidden space-y-4">
                <x-security-banner type="warning" title="Status NIST: Deprecated (2023)">
                    Jangan gunakan 3DES untuk data produksi baru. Gunakan <strong>AES-128</strong> atau standar modern lainnya.
                </x-security-banner>
                <div class="grid gap-5 sm:grid-cols-3 text-sm pt-2">
                    <div>
                        <h4 class="font-bold text-slate-900">Meet-in-the-Middle</h4>
                        <p class="mt-1 text-xs leading-relaxed text-slate-600">Keamanan efektif 3-Key turun dari 168-bit menjadi <strong>112-bit</strong>.</p>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-900">Sweet32</h4>
                        <p class="mt-1 text-xs leading-relaxed text-slate-600">Blok 64-bit rentan kolisi pada volume data besar dalam satu kunci sesi.</p>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-900">Kecepatan Lambat</h4>
                        <p class="mt-1 text-xs leading-relaxed text-slate-600">Overhead sekitar 3× DES karena 48 putaran per blok.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
