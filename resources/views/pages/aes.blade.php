@extends('layouts.app')

@section('title', 'AES-128')
@section('page_title', 'AES-128')

@section('content')
<div id="cipher-lab-root"
     class="space-y-12"
     data-algo="aes-128"
     data-generate-url="{{ route('api.aes.generate-key') }}"
     data-encrypt-url="{{ route('api.aes.encrypt') }}"
     data-decrypt-url="{{ route('api.aes.decrypt') }}">

    <!-- Minimal Header -->
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <span class="inline-flex rounded-full border border-emerald-200 bg-emerald-50 px-3 py-0.5 text-xs font-semibold text-emerald-700">
                Modern • 128-bit • 10 Putaran
            </span>
            <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Simulasi AES-128</h2>
            <p class="mt-1 text-sm text-slate-500">Mode CBC dengan IV acak 16 byte dan padding PKCS7.</p>
        </div>

        <button id="btn-clear" type="button" class="btn-danger self-start sm:self-auto inline-flex items-center gap-1.5 text-xs">
            <x-icon name="trash" class="h-3.5 w-3.5" />
            <span>Bersihkan</span>
        </button>
    </div>

    <!-- Clean 2-Column Guided Simulator -->
    <div class="grid gap-8 lg:grid-cols-12 items-start">
        <!-- Input Card -->
        <section class="lab-card p-6 sm:p-8 lg:col-span-6 space-y-6">
            <!-- Mode Switch -->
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

            <!-- Encrypt Fields -->
            <div id="panel-mode-encrypt" class="space-y-5">
                <div>
                    <div class="mb-2 flex items-center justify-between">
                        <label for="lab-plaintext" class="text-sm font-semibold text-slate-800">1. Pesan (Plaintext)</label>
                        <span id="plaintext-byte-count" class="text-xs font-mono text-slate-400">0 byte</span>
                    </div>
                    <textarea id="lab-plaintext" rows="4" class="lab-input" placeholder="Tulis pesan yang ingin dienkripsi..."></textarea>
                    <div class="mt-2.5 flex flex-wrap items-center gap-1.5">
                        <span class="text-[11px] text-slate-400 mr-1">Contoh:</span>
                        @foreach(['Halo dunia', 'Kriptografi AES', '1234567890', 'Test@#2026!'] as $sample)
                            <button type="button" data-sample-text="{{ $sample }}"
                                class="rounded-md bg-slate-100 px-2 py-0.5 text-[11px] font-mono text-slate-600 hover:bg-cyan-50 hover:text-cyan-700 transition">
                                {{ $sample }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Decrypt Fields -->
            <div id="panel-mode-decrypt" class="hidden space-y-5">
                <div>
                    <label for="lab-ciphertext" class="mb-2 block text-sm font-semibold text-slate-800">1. Ciphertext (Base64)</label>
                    <textarea id="lab-ciphertext" rows="4" class="lab-input font-mono text-xs sm:text-sm"
                        placeholder="Tempel hasil ciphertext Base64 di sini..."></textarea>
                </div>
            </div>

            <!-- Shared Key Field -->
            <div>
                <div class="mb-2 flex items-center justify-between">
                    <label for="lab-key" class="text-sm font-semibold text-slate-800">2. Kunci Rahasia (16 byte)</label>
                    <span id="key-byte-count" class="text-xs font-mono text-slate-400">0/16 byte</span>
                </div>
                <div class="flex gap-2">
                    <input id="lab-key" type="text" class="lab-input font-mono text-sm" placeholder="Contoh: kunci-rahasia-16" autocomplete="off" spellcheck="false">
                    <button id="btn-toggle-key" type="button" class="btn-secondary shrink-0 px-3 text-xs">Sembunyi</button>
                </div>
                <button id="btn-generate-key" type="button" class="mt-2.5 inline-flex items-center gap-1.5 text-xs font-semibold text-cyan-700 hover:text-cyan-800">
                    <x-icon name="key" class="h-3.5 w-3.5" />
                    <span>Buat kunci acak otomatis</span>
                </button>
            </div>

            <!-- Collapsible Advanced Options -->
            <details class="rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3">
                <summary class="flex cursor-pointer items-center justify-between text-xs font-semibold text-slate-600">
                    <span>Opsi Lanjutan (Format Kunci &amp; HMAC)</span>
                    <span class="text-slate-400">▾</span>
                </summary>
                <div class="mt-4 space-y-4 border-t border-slate-200 pt-4">
                    <div>
                        <label for="lab-key-format" class="mb-1 block text-xs font-medium text-slate-600">Format Kunci</label>
                        <select id="lab-key-format" class="lab-input text-sm py-2">
                            <option value="text">Text (16 karakter ASCII)</option>
                            <option value="hex">Hex (32 karakter hex)</option>
                        </select>
                    </div>
                    <label class="flex cursor-pointer items-start gap-2.5 text-xs text-slate-700">
                        <input id="lab-hmac-toggle" type="checkbox" checked class="mt-0.5 h-4 w-4 rounded border-slate-300 text-cyan-600 focus:ring-cyan-500">
                        <span>Aktifkan <strong>HMAC-SHA256</strong> untuk melindungi integritas mode CBC.</span>
                    </label>
                    <div>
                        <label for="lab-hmac" class="mb-1 block text-xs font-medium text-slate-600">Tag HMAC-SHA256 (opsional saat dekripsi)</label>
                        <input id="lab-hmac" type="text" class="lab-input font-mono text-xs py-2" placeholder="64 karakter hex" autocomplete="off" spellcheck="false">
                    </div>
                </div>
            </details>

            <!-- Single Clear Primary Action Button -->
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

        <!-- Clean Result Card -->
        <section class="lab-card p-6 sm:p-8 lg:col-span-6 min-h-[380px] flex flex-col">
            <h3 class="text-sm font-semibold text-slate-800">Hasil</h3>

            <div id="lab-status" class="mt-4 hidden"></div>

            <!-- Empty State -->
            <div id="out-empty" class="flex flex-1 flex-col items-center justify-center py-12 text-center">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                    <x-icon name="shield" class="h-6 w-6" />
                </div>
                <p class="mt-4 text-sm font-semibold text-slate-700">Belum ada hasil</p>
                <p class="mt-1 max-w-xs text-xs leading-relaxed text-slate-500">
                    Masukkan pesan &amp; kunci di sebelah kiri, lalu tekan tombol untuk melihat hasilnya.
                </p>
            </div>

            <!-- Encrypt Result -->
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
                        <p class="text-[11px] font-medium text-slate-400">IV Acak (16 Byte)</p>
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

            <!-- Decrypt Result -->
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

    <!-- Calm Tabbed Reference Below (Zero Clutter) -->
    <section class="lab-card overflow-hidden" data-info-tabs>
        <div class="flex overflow-x-auto border-b border-slate-200 px-6">
            <button type="button" data-info-tab="flow" class="info-tab active">Cara Kerja</button>
            <button type="button" data-info-tab="diagram" class="info-tab">Diagram Putaran</button>
            <button type="button" data-info-tab="security" class="info-tab">Catatan Keamanan</button>
        </div>

        <div class="p-6 sm:p-8">
            <div data-info-panel="flow" class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 text-sm">
                @foreach([
                    ['SubBytes', 'Substitusi non-linear setiap byte dengan tabel S-Box.'],
                    ['ShiftRows', 'Pergeseran baris state 4×4 secara siklik ke kiri.'],
                    ['MixColumns', 'Pencampuran kolom di GF(2⁸) untuk difusi kuat. Dilewati pada putaran ke-10.'],
                    ['AddRoundKey', 'Operasi XOR antara state dengan round key 128-bit.'],
                    ['Mode CBC & IV', 'Setiap blok di-XOR dengan blok sebelumnya. IV acak 16 byte memastikan ciphertext selalu unik.'],
                    ['Padding PKCS7', 'Menambahkan byte pelengkap agar panjang pesan menjadi kelipatan 16 byte.'],
                ] as $item)
                    <div>
                        <h4 class="font-bold text-slate-900">{{ $item[0] }}</h4>
                        <p class="mt-1.5 text-xs leading-relaxed text-slate-600 sm:text-sm">{{ $item[1] }}</p>
                    </div>
                @endforeach
            </div>

            <div data-info-panel="diagram" class="hidden">
                <div class="overflow-x-auto">
                    <svg viewBox="0 0 880 120" class="w-full min-w-[640px]" role="img" aria-label="Diagram satu putaran AES-128">
                        <defs>
                            <marker id="arrAes" viewBox="0 0 10 10" refX="8" refY="5" markerWidth="6" markerHeight="6" orient="auto">
                                <path d="M 0 1 L 10 5 L 0 9 z" fill="#0891b2"/>
                            </marker>
                        </defs>
                        <rect x="10" y="26" width="126" height="66" rx="12" fill="#f8fafc" stroke="#cbd5e1"/>
                        <text x="73" y="54" text-anchor="middle" fill="#0f172a" font-size="12" font-weight="700">Input State</text>
                        <text x="73" y="72" text-anchor="middle" fill="#0891b2" font-size="10.5" font-family="monospace">4×4 Byte</text>
                        <line x1="136" y1="59" x2="170" y2="59" stroke="#0891b2" stroke-width="2" marker-end="url(#arrAes)"/>

                        <rect x="174" y="26" width="132" height="66" rx="12" fill="#ecfeff" stroke="#06b6d4"/>
                        <text x="240" y="54" text-anchor="middle" fill="#0e7490" font-size="12" font-weight="700">SubBytes</text>
                        <text x="240" y="72" text-anchor="middle" fill="#475569" font-size="10">S-Box</text>
                        <line x1="306" y1="59" x2="342" y2="59" stroke="#0891b2" stroke-width="2" marker-end="url(#arrAes)"/>

                        <rect x="346" y="26" width="132" height="66" rx="12" fill="#f0f9ff" stroke="#0284c7"/>
                        <text x="412" y="54" text-anchor="middle" fill="#0369a1" font-size="12" font-weight="700">ShiftRows</text>
                        <text x="412" y="72" text-anchor="middle" fill="#475569" font-size="10">Geser Baris</text>
                        <line x1="478" y1="59" x2="514" y2="59" stroke="#0891b2" stroke-width="2" marker-end="url(#arrAes)"/>

                        <rect x="518" y="26" width="136" height="66" rx="12" fill="#ecfdf5" stroke="#10b981"/>
                        <text x="586" y="54" text-anchor="middle" fill="#047857" font-size="12" font-weight="700">MixColumns*</text>
                        <text x="586" y="72" text-anchor="middle" fill="#475569" font-size="10">Difusi GF(2⁸)</text>
                        <line x1="654" y1="59" x2="690" y2="59" stroke="#0891b2" stroke-width="2" marker-end="url(#arrAes)"/>

                        <rect x="694" y="26" width="166" height="66" rx="12" fill="#0b162c"/>
                        <text x="777" y="54" text-anchor="middle" fill="#ffffff" font-size="12" font-weight="700">AddRoundKey</text>
                        <text x="777" y="72" text-anchor="middle" fill="#67e8f9" font-size="10">XOR Round Key</text>
                    </svg>
                </div>
                <p class="mt-3 text-xs text-slate-500">*Putaran ke-10 tidak menjalankan MixColumns.</p>
            </div>

            <div data-info-panel="security" class="hidden space-y-4">
                <x-security-banner type="info" title="Catatan Mode CBC:">
                    CBC hanya menjamin kerahasiaan, bukan integritas otomatis. Aplikasi ini menyediakan opsi <strong>HMAC-SHA256</strong> untuk mendeteksi manipulasi ciphertext.
                </x-security-banner>
                <p class="text-sm leading-relaxed text-slate-600">
                    AES (Rijndael, FIPS PUB 197) memiliki ruang kunci <strong>2<sup>128</sup></strong> sehingga masih menjadi standar yang relevan. Untuk sistem produksi, perhatikan manajemen kunci dan pertimbangkan mode AEAD seperti AES-GCM.
                </p>
            </div>
        </div>
    </section>
</div>
@endsection
