@extends('layouts.app')

@section('title', 'AES-128')
@section('breadcrumb', 'Simulasi Algoritma')
@section('page_title', 'Advanced Encryption Standard (AES-128)')

@section('content')
<div id="cipher-lab-root"
     data-algo="aes-128"
     data-generate-url="{{ route('api.aes.generate-key') }}"
     data-encrypt-url="{{ route('api.aes.encrypt') }}"
     data-decrypt-url="{{ route('api.aes.decrypt') }}">

    <!-- Header & Notice -->
    <div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <div class="inline-flex items-center gap-2 rounded-full border border-emerald-400/35 bg-emerald-500/15 px-3 py-1 text-xs font-semibold text-emerald-300">
                Modern • FIPS PUB 197 (Rijndael) • 10 Putaran
            </div>
            <h2 class="mt-2.5 text-2xl font-extrabold text-white">Simulasi AES-128 Mode CBC</h2>
            <p class="mt-1 text-sm text-slate-400">
                Blok 128-bit • Kunci 16 byte (128-bit) • IV acak 16 byte • Padding PKCS7 • Output Base64(IV + Ciphertext).
            </p>
        </div>
        <div class="flex flex-wrap gap-2">
            <span class="text-xs text-slate-400 self-center mr-1">Sampel Jurnal:</span>
            @foreach(['Halo dunia', 'Kriptografi AES', '1234567890', 'Test@#2026!'] as $sample)
                <button type="button" data-sample-text="{{ $sample }}"
                    class="rounded-lg border border-slate-700/80 bg-slate-900/70 px-2.5 py-1 text-xs font-mono text-cyan-200 transition hover:border-cyan-400/50 hover:bg-cyan-500/10">
                    {{ $sample }}
                </button>
            @endforeach
        </div>
    </div>

    <x-security-banner type="info" title="Catatan Keamanan Mode CBC (Sesuai Jurnal AES-128)">
        AES-CBC hanya menjamin <strong>kerahasiaan (confidentiality)</strong>, bukan autentikasi maupun integritas data secara otomatis.
        Aplikasi ini menyertakan opsi <strong>HMAC-SHA256 (Encrypt-then-MAC)</strong> untuk mendeteksi manipulasi ciphertext, IV, atau kunci sebelum proses dekripsi.
        Untuk sistem produksi modern, pertimbangkan juga mode AEAD seperti AES-GCM serta manajemen kunci yang aman.
    </x-security-banner>

    <!-- Main Workbench -->
    <div class="mt-6 grid gap-6 lg:grid-cols-12">
        <!-- Input Panel -->
        <section class="lab-card p-6 lg:col-span-6">
            <h3 class="text-base font-bold text-white">Panel Input</h3>
            <p class="mt-0.5 text-xs text-slate-400">Masukkan pesan dan secret key tepat 16 byte (128-bit).</p>

            <div class="mt-5 space-y-5">
                <!-- Plaintext -->
                <div>
                    <div class="mb-1.5 flex items-center justify-between">
                        <label for="lab-plaintext" class="text-xs font-semibold uppercase tracking-wider text-slate-300">Plaintext</label>
                        <span id="plaintext-byte-count" class="text-xs font-mono text-slate-400">0 karakter • 0 byte</span>
                    </div>
                    <textarea id="lab-plaintext" rows="4" class="lab-input font-sans"
                        placeholder="Ketik pesan rahasia yang ingin dienkripsi, contoh: Halo dunia"></textarea>
                </div>

                <!-- Key Format & Key Input -->
                <div>
                    <div class="mb-1.5 flex flex-wrap items-center justify-between gap-2">
                        <label for="lab-key" class="text-xs font-semibold uppercase tracking-wider text-slate-300">Secret Key (128-bit / 16 byte)</label>
                        <div class="flex items-center gap-2">
                            <span id="key-byte-count" class="text-xs font-mono text-amber-300">0/16 byte</span>
                            <select id="lab-key-format" class="rounded-lg border border-slate-700 bg-slate-950 px-2 py-0.5 text-xs text-slate-200 focus:border-cyan-400 focus:outline-none">
                                <option value="text">Text (UTF-8)</option>
                                <option value="hex">Hex (32 char)</option>
                            </select>
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <input id="lab-key" type="text" class="lab-input font-mono"
                            placeholder="Masukkan tepat 16 byte (mis. kunci-rahasia-16)" autocomplete="off" spellcheck="false">
                        <button id="btn-toggle-key" type="button" class="btn-secondary shrink-0 px-3 text-xs">Sembunyikan</button>
                    </div>
                </div>

                <!-- HMAC Option -->
                <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-800 bg-slate-950/60 p-3.5 transition hover:border-cyan-500/30">
                    <input id="lab-hmac-toggle" type="checkbox" checked class="mt-0.5 h-4 w-4 rounded border-slate-600 bg-slate-900 text-cyan-500 focus:ring-cyan-400">
                    <div class="text-xs">
                        <span class="font-semibold text-white">Sertakan Autentikasi HMAC-SHA256 (Encrypt-then-MAC)</span>
                        <p class="mt-0.5 text-slate-400">Melindungi integritas paket <code class="font-mono text-cyan-300">IV + Ciphertext</code> dari modifikasi.</p>
                    </div>
                </label>

                <!-- Ciphertext & HMAC inputs for decryption -->
                <div class="border-t border-slate-800/80 pt-5 space-y-4">
                    <div>
                        <label for="lab-ciphertext" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-300">
                            Ciphertext Paket Base64 (IV + Ciphertext)
                        </label>
                        <textarea id="lab-ciphertext" rows="3" class="lab-input font-mono text-xs text-cyan-200"
                            placeholder="Terisi otomatis setelah Encrypt, atau tempel ciphertext Base64 untuk Decrypt..."></textarea>
                    </div>
                    <div>
                        <label for="lab-hmac" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-300">
                            Tag HMAC-SHA256 <span class="font-normal lowercase text-slate-500">(opsional saat decrypt eksternal)</span>
                        </label>
                        <input id="lab-hmac" type="text" class="lab-input font-mono text-xs text-emerald-200"
                            placeholder="64 karakter hex — terisi otomatis saat Encrypt dengan HMAC aktif" autocomplete="off" spellcheck="false">
                    </div>
                </div>

                <!-- Action Buttons -->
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
                    <h3 class="text-base font-bold text-white">Hasil Pemrosesan</h3>
                    <p class="mt-0.5 text-xs text-slate-400">Menampilkan status, IV acak, Base64 ciphertext, HMAC, dan hasil dekripsi.</p>
                </div>
                <span class="rounded-lg border border-slate-700 bg-slate-950 px-2.5 py-1 font-mono text-[11px] text-cyan-300">AES-128-CBC</span>
            </div>

            <div id="lab-status" class="mt-4 hidden"></div>

            <div class="mt-5 flex-1 space-y-4">
                <div class="rounded-xl border border-slate-800 bg-slate-950/70 p-4">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Ciphertext Base64 (IV || CT)</span>
                        <button type="button" data-copy-target="out-ciphertext" data-copy-label="Ciphertext Base64" class="text-[11px] font-medium text-cyan-300 hover:text-cyan-200">Salin</button>
                    </div>
                    <p id="out-ciphertext" class="mono-scroll mt-1.5 text-xs text-cyan-200 sm:text-[13px]">—</p>
                </div>

                <div class="grid gap-3 sm:grid-cols-2">
                    <div class="rounded-xl border border-slate-800 bg-slate-950/70 p-4">
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">IV Acak (16 Byte / Hex)</span>
                        <p id="out-iv-hex" class="mono-scroll mt-1.5 text-xs text-sky-300">—</p>
                    </div>
                    <div class="rounded-xl border border-slate-800 bg-slate-950/70 p-4">
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Waktu Proses</span>
                        <p id="out-duration" class="mt-1.5 font-mono text-xs text-white">—</p>
                    </div>
                </div>

                <div class="rounded-xl border border-slate-800 bg-slate-950/70 p-4">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">HMAC-SHA256 (Integritas)</span>
                        <button id="btn-copy-hmac" type="button" class="text-[11px] font-medium text-cyan-300 hover:text-cyan-200">Salin</button>
                    </div>
                    <p id="out-hmac" class="mono-scroll mt-1.5 text-xs text-emerald-300">—</p>
                </div>

                <div class="rounded-xl border border-slate-800 bg-slate-950/70 p-4">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Plaintext Awal</span>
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

    <!-- Visual Flow Diagram: AES-128 & CBC -->
    <section class="mt-8 lab-card p-6">
        <h3 class="text-lg font-bold text-white">Visualisasi Alur Proses AES-128 (Mode CBC)</h3>
        <p class="mt-1 text-xs text-slate-400">Alur enkripsi sesuai jurnal implementasi AES-128 dan struktur 10 putaran Rijndael (FIPS PUB 197).</p>

        <div class="mt-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
            @foreach([
                ['01', 'Plaintext + Padding', 'Data dibagi menjadi blok 16 byte dan dilengkapi padding PKCS7.', 'cyan'],
                ['02', 'Random IV (16B)', 'IV unik dibangkitkan dengan CSPRNG & di-XOR dengan blok pertama.', 'sky'],
                ['03', 'Initial AddRoundKey', 'State 4×4 byte di-XOR dengan round key pertama.', 'indigo'],
                ['04', '10 Putaran AES', 'SubBytes → ShiftRows → MixColumns* → AddRoundKey.', 'emerald'],
                ['05', 'Base64(IV + CT)', 'IV digabung di depan ciphertext lalu dienkode Base64.', 'cyan'],
            ] as $step)
                <div class="relative rounded-xl border border-slate-800 bg-slate-950/70 p-4">
                    <div class="text-[11px] font-mono font-bold text-cyan-400">TAHAP {{ $step[0] }}</div>
                    <div class="mt-1 text-sm font-bold text-white">{{ $step[1] }}</div>
                    <p class="mt-1.5 text-xs leading-relaxed text-slate-400">{{ $step[2] }}</p>
                </div>
            @endforeach
        </div>
        <p class="mt-2.5 text-[11px] text-slate-500">
            *Catatan teknis FIPS PUB 197: Pada putaran ke-10 (putaran terakhir), tahap <code class="text-slate-300">MixColumns</code> tidak dilakukan.
        </p>

        <!-- Round Operations SVG -->
        <div class="mt-6 overflow-x-auto rounded-xl border border-slate-800 bg-[#040a18] p-5">
            <svg viewBox="0 0 880 120" class="w-full min-w-[680px]" role="img" aria-label="Diagram transformasi satu putaran AES-128">
                <defs>
                    <marker id="arrowCyan" viewBox="0 0 10 10" refX="8" refY="5" markerWidth="6" markerHeight="6" orient="auto-start-reverse">
                        <path d="M 0 1 L 10 5 L 0 9 z" fill="#22d3ee"/>
                    </marker>
                </defs>
                <rect x="10" y="25" width="120" height="68" rx="12" fill="#0b1529" stroke="#334155"/>
                <text x="70" y="54" text-anchor="middle" fill="#cbd5e1" font-size="12" font-weight="700">Input State</text>
                <text x="70" y="74" text-anchor="middle" fill="#22d3ee" font-size="11" font-family="monospace">4×4 Byte (128b)</text>

                <line x1="130" y1="59" x2="170" y2="59" stroke="#22d3ee" stroke-width="2" marker-end="url(#arrowCyan)"/>

                <rect x="174" y="25" width="132" height="68" rx="12" fill="#0c2238" stroke="#06b6d4"/>
                <text x="240" y="54" text-anchor="middle" fill="#ecfeff" font-size="12" font-weight="700">SubBytes</text>
                <text x="240" y="74" text-anchor="middle" fill="#94a3b8" font-size="10">Substitusi S-Box</text>

                <line x1="306" y1="59" x2="346" y2="59" stroke="#22d3ee" stroke-width="2" marker-end="url(#arrowCyan)"/>

                <rect x="350" y="25" width="132" height="68" rx="12" fill="#0c2238" stroke="#38bdf8"/>
                <text x="416" y="54" text-anchor="middle" fill="#ecfeff" font-size="12" font-weight="700">ShiftRows</text>
                <text x="416" y="74" text-anchor="middle" fill="#94a3b8" font-size="10">Geser Baris Siklik</text>

                <line x1="482" y1="59" x2="522" y2="59" stroke="#22d3ee" stroke-width="2" marker-end="url(#arrowCyan)"/>

                <rect x="526" y="25" width="136" height="68" rx="12" fill="#0c2238" stroke="#10b981"/>
                <text x="594" y="54" text-anchor="middle" fill="#ecfeff" font-size="12" font-weight="700">MixColumns*</text>
                <text x="594" y="74" text-anchor="middle" fill="#94a3b8" font-size="10">Difusi Kolom GF(2⁸)</text>

                <line x1="662" y1="59" x2="702" y2="59" stroke="#22d3ee" stroke-width="2" marker-end="url(#arrowCyan)"/>

                <rect x="706" y="25" width="160" height="68" rx="12" fill="#0c2930" stroke="#22d3ee"/>
                <text x="786" y="54" text-anchor="middle" fill="#ecfeff" font-size="12" font-weight="700">AddRoundKey</text>
                <text x="786" y="74" text-anchor="middle" fill="#67e8f9" font-size="10">XOR dengan Round Key</text>
            </svg>
        </div>
    </section>

    <!-- Educational Info Cards -->
    <section class="mt-8 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
        @foreach([
            ['Pengertian AES', 'Advanced Encryption Standard (AES) adalah block cipher simetris berbasis algoritma Rijndael rancangan Daemen dan Rijmen (2002) yang ditetapkan NIST pada 2001 (FIPS PUB 197) sebagai pengganti DES.'],
            ['SubBytes', 'Tahap substitusi non-linear yang mengganti setiap byte pada state 4×4 menggunakan tabel S-Box untuk memberikan sifat confusion.'],
            ['ShiftRows', 'Tahap transposisi yang menggeser setiap baris pada state secara siklik ke kiri (baris 0 tetap, baris 1 geser 1 byte, baris 2 geser 2 byte, baris 3 geser 3 byte).'],
            ['MixColumns', 'Tahap pencampuran data pada setiap kolom state menggunakan perkalian matriks di medan hingga GF(2⁸) guna menghasilkan difusi kuat. Dilewati pada putaran terakhir.'],
            ['AddRoundKey', 'Tahap penggabungan state dengan round key 128-bit hasil ekspansi kunci melalui operasi bitwise XOR.'],
            ['Mode CBC, IV & PKCS7', 'CBC mengaitkan tiap blok dengan ciphertext blok sebelumnya melalui XOR. IV acak 16 byte memastikan plaintext yang sama selalu menghasilkan ciphertext berbeda. PKCS7 menambahkan byte padding agar panjang data menjadi kelipatan 16 byte.'],
        ] as $card)
            <article class="lab-card p-5">
                <h4 class="text-sm font-bold text-cyan-300">{{ $card[0] }}</h4>
                <p class="mt-2 text-xs leading-relaxed text-slate-300 sm:text-[13px]">{{ $card[1] }}</p>
            </article>
        @endforeach
    </section>
</div>
@endsection
