@extends('layouts.app')

@section('title', 'Triple DES (3DES)')
@section('breadcrumb', 'Simulasi Algoritma')
@section('page_title', 'Triple Data Encryption Standard (3DES)')

@section('content')
<div id="cipher-lab-root"
     data-algo="3des"
     data-generate-url="{{ route('api.3des.generate-key') }}"
     data-encrypt-url="{{ route('api.3des.encrypt') }}"
     data-decrypt-url="{{ route('api.3des.decrypt') }}">

    <!-- Header -->
    <div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <div class="inline-flex items-center gap-2 rounded-full border border-amber-400/35 bg-amber-500/15 px-3 py-1 text-xs font-semibold text-amber-300">
                Deprecated • NIST (2023) • Skema EDE • 48 Putaran DES
            </div>
            <h2 class="mt-2.5 text-2xl font-extrabold text-white">Simulasi Triple DES (3DES) — EDE</h2>
            <p class="mt-1 text-sm text-slate-400">
                <code class="font-mono text-cyan-300">Ciphertext = E(K3, D(K2, E(K1, Plaintext)))</code> • Blok 64-bit • Varian 2-Key &amp; 3-Key.
            </p>
        </div>
        <div class="flex flex-wrap gap-2">
            <button type="button" data-sample-text="Transisi DES ke 3DES menuju AES"
                class="rounded-lg border border-slate-700/80 bg-slate-900/70 px-3 py-1.5 text-xs font-mono text-cyan-200 hover:border-cyan-400/50">
                Sampel Teks
            </button>
        </div>
    </div>

    <x-security-banner type="warning" title="Status Standar: Deprecated / Dipensiunkan oleh NIST (2023)">
        3DES disediakan untuk <strong>pembelajaran dan simulasi</strong>. Walaupun panjang kunci teoritis 3-Key mencapai 168-bit,
        keamanan efektifnya turun menjadi <strong>112-bit</strong> akibat serangan <em>Meet-in-the-Middle</em>. Ukuran blok 64-bit juga membuatnya rentan terhadap
        serangan kolisi <strong>Sweet32</strong>. Mode CBC dengan IV acak 8 byte dan padding PKCS7 dipilih untuk implementasi simulasi aplikasi ini.
    </x-security-banner>

    <!-- Main Workbench -->
    <div class="mt-6 grid gap-6 lg:grid-cols-12">
        <!-- Input Panel -->
        <section class="lab-card p-6 lg:col-span-6">
            <h3 class="text-base font-bold text-white">Panel Input 3DES</h3>
            <p class="mt-0.5 text-xs text-slate-400">Pilih varian 2-Key (16 byte, K3=K1) atau 3-Key (24 byte, K1≠K2≠K3).</p>

            <div class="mt-5 space-y-5">
                <!-- Variant Selector -->
                <div>
                    <label for="lab-variant" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-300">Varian Kunci 3DES</label>
                    <select id="lab-variant" class="lab-input font-medium">
                        <option value="3-key" selected>3-Key 3DES (Option 1) — 24 byte / 168-bit teoritis (K1, K2, K3)</option>
                        <option value="2-key">2-Key 3DES (Option 2) — 16 byte / 112-bit teoritis (K1, K2, K3 = K1)</option>
                    </select>
                </div>

                <!-- Plaintext -->
                <div>
                    <div class="mb-1.5 flex items-center justify-between">
                        <label for="lab-plaintext" class="text-xs font-semibold uppercase tracking-wider text-slate-300">Plaintext</label>
                        <span id="plaintext-byte-count" class="text-xs font-mono text-slate-400">0 karakter • 0 byte</span>
                    </div>
                    <textarea id="lab-plaintext" rows="3" class="lab-input"
                        placeholder="Masukkan pesan untuk dienkripsi dengan skema EDE..."></textarea>
                </div>

                <!-- Key Input -->
                <div>
                    <div class="mb-1.5 flex flex-wrap items-center justify-between gap-2">
                        <label for="lab-key" class="text-xs font-semibold uppercase tracking-wider text-slate-300">Secret Key 3DES</label>
                        <div class="flex items-center gap-2">
                            <span id="key-byte-count" class="text-xs font-mono text-amber-300">0/24 byte</span>
                            <select id="lab-key-format" class="rounded-lg border border-slate-700 bg-slate-950 px-2 py-0.5 text-xs text-slate-200 focus:border-cyan-400 focus:outline-none">
                                <option value="text">Text (UTF-8)</option>
                                <option value="hex">Hex</option>
                            </select>
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <input id="lab-key" type="text" class="lab-input font-mono text-xs sm:text-sm"
                            placeholder="16 byte (2-Key) atau 24 byte (3-Key)" autocomplete="off" spellcheck="false">
                        <button id="btn-toggle-key" type="button" class="btn-secondary shrink-0 px-3 text-xs">Sembunyikan</button>
                    </div>
                </div>

                <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-800 bg-slate-950/60 p-3.5 transition hover:border-cyan-500/30">
                    <input id="lab-hmac-toggle" type="checkbox" checked class="mt-0.5 h-4 w-4 rounded border-slate-600 bg-slate-900 text-cyan-500 focus:ring-cyan-400">
                    <div class="text-xs">
                        <span class="font-semibold text-white">Sertakan Autentikasi HMAC-SHA256</span>
                        <p class="mt-0.5 text-slate-400">Melindungi integritas paket <code class="font-mono text-cyan-300">IV + Ciphertext</code>.</p>
                    </div>
                </label>

                <div class="border-t border-slate-800/80 pt-5 space-y-4">
                    <div>
                        <label for="lab-ciphertext" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-300">Ciphertext Base64 (IV + Ciphertext)</label>
                        <textarea id="lab-ciphertext" rows="3" class="lab-input font-mono text-xs text-cyan-200"
                            placeholder="Terisi otomatis setelah Encrypt..."></textarea>
                    </div>
                    <div>
                        <label for="lab-hmac" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-300">Tag HMAC-SHA256 (Opsional)</label>
                        <input id="lab-hmac" type="text" class="lab-input font-mono text-xs text-emerald-200"
                            placeholder="64 karakter hex" autocomplete="off" spellcheck="false">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-2.5 pt-1 sm:grid-cols-3">
                    <button id="btn-generate-key" type="button" class="btn-secondary inline-flex items-center justify-center gap-1.5 text-xs sm:text-sm">
                        <x-icon name="key" class="h-4 w-4 text-cyan-400" />
                        <span>Generate Key</span>
                    </button>
                    <button id="btn-encrypt" type="button" class="btn-cyan inline-flex items-center justify-center gap-1.5 text-xs sm:text-sm">
                        <x-icon name="lock" class="h-4 w-4" />
                        <span>Encrypt</span>
                    </button>
                    <button id="btn-decrypt" type="button" class="btn-secondary inline-flex items-center justify-center gap-1.5 border-emerald-500/40 bg-emerald-500/10 text-xs text-emerald-200 hover:bg-emerald-500/20 sm:text-sm">
                        <x-icon name="shield" class="h-4 w-4 text-emerald-400" />
                        <span>Decrypt</span>
                    </button>
                    <button id="btn-copy-cipher" type="button" class="btn-secondary inline-flex items-center justify-center gap-1.5 text-xs sm:text-sm sm:col-span-2">
                        <x-icon name="copy" class="h-4 w-4" />
                        <span>Copy Result</span>
                    </button>
                    <button id="btn-clear" type="button" class="btn-danger inline-flex items-center justify-center gap-1.5 text-xs sm:text-sm">
                        <x-icon name="trash" class="h-4 w-4" />
                        <span>Clear</span>
                    </button>
                </div>
            </div>
        </section>

        <!-- Output Panel -->
        <section class="lab-card flex flex-col p-6 lg:col-span-6">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-white">Hasil Pemrosesan 3DES</h3>
                    <p class="mt-0.5 text-xs text-slate-400">Dekripsi membalik urutan EDE menjadi <code class="text-cyan-300">D(K1, E(K2, D(K3, C)))</code>.</p>
                </div>
                <span class="rounded-lg border border-amber-500/35 bg-amber-950/40 px-2.5 py-1 font-mono text-[11px] text-amber-300">EDE-CBC</span>
            </div>

            <div id="lab-status" class="mt-4 hidden"></div>

            <div class="mt-5 flex-1 space-y-4">
                <div class="rounded-xl border border-slate-800 bg-slate-950/70 p-4">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Ciphertext Base64 (IV || CT)</span>
                        <button type="button" data-copy-target="out-ciphertext" data-copy-label="Ciphertext 3DES" class="text-[11px] font-medium text-cyan-300 hover:text-cyan-200">Salin</button>
                    </div>
                    <p id="out-ciphertext" class="mono-scroll mt-1.5 text-xs text-cyan-200 sm:text-[13px]">—</p>
                </div>

                <div class="grid gap-3 sm:grid-cols-2">
                    <div class="rounded-xl border border-slate-800 bg-slate-950/70 p-4">
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">IV Acak (8 Byte / Hex)</span>
                        <p id="out-iv-hex" class="mono-scroll mt-1.5 text-xs text-sky-300">—</p>
                    </div>
                    <div class="rounded-xl border border-slate-800 bg-slate-950/70 p-4">
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Waktu Pemrosesan</span>
                        <p id="out-duration" class="mt-1.5 font-mono text-xs text-white">—</p>
                    </div>
                </div>

                <div class="rounded-xl border border-slate-800 bg-slate-950/70 p-4">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">HMAC-SHA256</span>
                        <button id="btn-copy-hmac" type="button" class="text-[11px] font-medium text-cyan-300 hover:text-cyan-200">Salin</button>
                    </div>
                    <p id="out-hmac" class="mono-scroll mt-1.5 text-xs text-emerald-300">—</p>
                </div>

                <div class="rounded-xl border border-slate-800 bg-slate-950/70 p-4">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Plaintext</span>
                        <span id="out-match" class="text-xs">—</span>
                    </div>
                    <p id="out-plaintext" class="mt-1.5 break-words text-xs text-slate-300 sm:text-sm">—</p>
                </div>

                <div class="rounded-xl border border-emerald-500/20 bg-emerald-950/15 p-4">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-emerald-300">Hasil Dekripsi</span>
                        <button id="btn-copy-decrypted" type="button" class="text-[11px] font-medium text-emerald-300 hover:text-emerald-200">Salin</button>
                    </div>
                    <p id="out-decrypted" class="mt-1.5 break-words text-xs text-white sm:text-sm">—</p>
                </div>

                <p id="out-details" class="text-[11px] font-mono text-slate-400">—</p>
            </div>
        </section>
    </div>

    <!-- Visual EDE Process (Encryption & Reverse Decryption) -->
    <section class="mt-8 grid gap-6 lg:grid-cols-2">
        <div class="lab-card p-6">
            <div class="flex items-center justify-between gap-2">
                <h3 class="text-base font-bold text-white">Alur Enkripsi EDE (48 Putaran)</h3>
                <span id="ede-variant-label" class="rounded-full border border-cyan-500/30 bg-cyan-500/10 px-2.5 py-0.5 text-[11px] font-medium text-cyan-200">
                    3-Key 3DES (K1 ≠ K2 ≠ K3)
                </span>
            </div>

            <div class="mt-5 flex flex-col items-center gap-2 text-center">
                <div class="w-full max-w-sm rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm font-bold text-white">Plaintext (64-bit blok)</div>
                <span class="text-cyan-400 text-lg">↓</span>
                <div class="w-full max-w-sm rounded-xl border border-emerald-500/40 bg-emerald-950/30 px-4 py-3">
                    <div class="text-sm font-bold text-emerald-300">1. Encryption (E) menggunakan K1</div>
                    <div class="mt-0.5 flex items-center justify-center gap-2 text-[11px] text-slate-400">
                        <span>16 putaran DES</span> • <span id="ede-k1-fp" class="font-mono text-emerald-200">8 byte</span>
                    </div>
                </div>
                <span class="text-cyan-400 text-lg">↓</span>
                <div class="w-full max-w-sm rounded-xl border border-amber-500/40 bg-amber-950/30 px-4 py-3">
                    <div class="text-sm font-bold text-amber-300">2. Decryption (D) menggunakan K2</div>
                    <div class="mt-0.5 flex items-center justify-center gap-2 text-[11px] text-slate-400">
                        <span>16 putaran DES</span> • <span id="ede-k2-fp" class="font-mono text-amber-200">8 byte</span>
                    </div>
                </div>
                <span class="text-cyan-400 text-lg">↓</span>
                <div class="w-full max-w-sm rounded-xl border border-cyan-500/40 bg-cyan-950/30 px-4 py-3">
                    <div class="text-sm font-bold text-cyan-300">3. Encryption (E) menggunakan K3</div>
                    <div class="mt-0.5 flex flex-wrap items-center justify-center gap-2 text-[11px] text-slate-400">
                        <span>16 putaran DES</span> • <span id="ede-k3-note">K3 independen</span> • <span id="ede-k3-fp" class="font-mono text-cyan-200">8 byte</span>
                    </div>
                </div>
                <span class="text-cyan-400 text-lg">↓</span>
                <div class="w-full max-w-sm rounded-xl border border-sky-400/50 bg-sky-950/35 px-4 py-2.5 text-sm font-bold text-sky-200">Ciphertext</div>
            </div>
        </div>

        <div class="lab-card flex flex-col justify-between p-6">
            <div>
                <h3 class="text-base font-bold text-white">Alur Dekripsi Berlawanan (DED)</h3>
                <p class="mt-1 text-xs text-slate-400">Untuk mengembalikan plaintext secara akurat, urutan operasi dan kunci harus dibalik.</p>

                <div class="mt-5 flex flex-col items-center gap-2 text-center">
                    <div class="w-full max-w-sm rounded-xl border border-sky-400/50 bg-sky-950/35 px-4 py-2.5 text-sm font-bold text-sky-200">Ciphertext</div>
                    <span class="text-cyan-400 text-lg">↓</span>
                    <div class="w-full max-w-sm rounded-xl border border-slate-700 bg-slate-950/80 px-4 py-2.5 text-xs sm:text-sm font-semibold text-white">1. Decryption (D) dengan K3</div>
                    <span class="text-cyan-400 text-lg">↓</span>
                    <div class="w-full max-w-sm rounded-xl border border-slate-700 bg-slate-950/80 px-4 py-2.5 text-xs sm:text-sm font-semibold text-white">2. Encryption (E) dengan K2</div>
                    <span class="text-cyan-400 text-lg">↓</span>
                    <div class="w-full max-w-sm rounded-xl border border-slate-700 bg-slate-950/80 px-4 py-2.5 text-xs sm:text-sm font-semibold text-white">3. Decryption (D) dengan K1</div>
                    <span class="text-cyan-400 text-lg">↓</span>
                    <div class="w-full max-w-sm rounded-xl border border-emerald-500/40 bg-emerald-950/30 px-4 py-2.5 text-sm font-bold text-emerald-200">Plaintext Awal</div>
                </div>
            </div>

            <div class="mt-5 rounded-xl border border-slate-800 bg-slate-950/70 p-4 font-mono text-xs text-cyan-200">
                P = D(K1, E(K2, D(K3, C)))
            </div>
        </div>
    </section>

    <!-- Security & Characteristics Grid -->
    <section class="mt-8 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
        @foreach([
            ['Blok 64-bit & 48 Putaran', '3DES tetap menggunakan blok data 64-bit milik DES, namun menjalankan 16 putaran DES sebanyak tiga kali sehingga totalnya mencapai 48 putaran per blok.'],
            ['Perbedaan 2-Key vs 3-Key', 'Varian 2-Key (Option 2) memakai K1 dan K2 dengan K3 = K1 (112-bit teoritis). Varian 3-Key (Option 1) memakai K1, K2, dan K3 independen (168-bit teoritis).'],
            ['Kompatibilitas Mundur DES', 'Penggunaan tahap D(K2) di tengah membuat 3DES otomatis setara dengan DES tunggal apabila K1 = K2 = K3.'],
            ['Serangan Meet-in-the-Middle', 'Meskipun 3-Key memiliki 168-bit kunci teoritis, serangan Meet-in-the-Middle memangkas keamanan efektifnya menjadi sekitar 112-bit.'],
            ['Kerentanan Sweet32', 'Ukuran blok kecil (64-bit) membuka peluang serangan kolisi blok (Sweet32, Bhargavan & Leurent 2016) saat volume data sangat besar dienkripsi dalam satu kunci sesi.'],
            ['Keterbatasan Kecepatan', 'Operasi berulang tiga kali menghasilkan overhead komputasi sekitar 3× DES sehingga relatif lambat di perangkat lunak dibanding AES.'],
        ] as $card)
            <article class="lab-card p-5">
                <h4 class="text-sm font-bold text-amber-300">{{ $card[0] }}</h4>
                <p class="mt-2 text-xs leading-relaxed text-slate-300 sm:text-[13px]">{{ $card[1] }}</p>
            </article>
        @endforeach
    </section>
</div>
@endsection
