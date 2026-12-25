@extends('layouts.app')

@section('title', 'DES')
@section('breadcrumb', 'Simulasi Algoritma')
@section('page_title', 'Data Encryption Standard (DES)')

@section('content')
<div id="cipher-lab-root"
     data-algo="des"
     data-generate-url="{{ route('api.des.generate-key') }}"
     data-encrypt-url="{{ route('api.des.encrypt') }}"
     data-decrypt-url="{{ route('api.des.decrypt') }}">

    <!-- Header -->
    <div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <div class="inline-flex items-center gap-2 rounded-full border border-rose-400/35 bg-rose-500/15 px-3 py-1 text-xs font-semibold text-rose-300">
                Algoritma Usang • 56-bit Efektif • 16 Putaran Feistel
            </div>
            <h2 class="mt-2.5 text-2xl font-extrabold text-white">Simulasi Data Encryption Standard (DES)</h2>
            <p class="mt-1 text-sm text-slate-400">
                Blok 64-bit (8 byte) • Kunci eksternal 64-bit (56-bit efektif + 8 bit paritas) • Engine <code class="font-mono text-cyan-300">phpseclib3</code>.
            </p>
        </div>
        <div class="flex flex-wrap gap-2">
            <button type="button" data-sample-text="Keamanan Dokumen Digital"
                class="rounded-lg border border-slate-700/80 bg-slate-900/70 px-3 py-1.5 text-xs font-mono text-cyan-200 hover:border-cyan-400/50">
                Sampel Dokumen
            </button>
            <button type="button" data-sample-text="Test DES @2026!"
                class="rounded-lg border border-slate-700/80 bg-slate-900/70 px-3 py-1.5 text-xs font-mono text-cyan-200 hover:border-cyan-400/50">
                Sampel Karakter Khusus
            </button>
        </div>
    </div>

    <x-security-banner type="danger" title="Peringatan Keamanan & Catatan Mode Implementasi">
        <strong>DES hanya untuk edukasi dan simulasi historis, bukan untuk melindungi data produksi.</strong>
        Dengan kunci efektif <strong>56-bit</strong> (ruang kunci hanya 2<sup>56</sup> = 72.057.594.037.927.936 kemungkinan), DES sangat rentan terhadap serangan <em>brute-force</em>.
        Penggunaan mode <strong>CBC dengan IV acak 8 byte dan padding PKCS7</strong> merupakan <strong>pilihan implementasi aplikasi simulasi ini</strong>, bukan spesifikasi mode yang ditetapkan secara baku pada jurnal DES.
    </x-security-banner>

    <!-- Main Workbench -->
    <div class="mt-6 grid gap-6 lg:grid-cols-12">
        <!-- Input Panel -->
        <section class="lab-card p-6 lg:col-span-6">
            <h3 class="text-base font-bold text-white">Panel Input DES</h3>
            <p class="mt-0.5 text-xs text-slate-400">Kunci eksternal DES berukuran tepat 8 byte (64-bit, 56-bit efektif setelah PC-1).</p>

            <div class="mt-5 space-y-5">
                <div>
                    <div class="mb-1.5 flex items-center justify-between">
                        <label for="lab-plaintext" class="text-xs font-semibold uppercase tracking-wider text-slate-300">Plaintext</label>
                        <span id="plaintext-byte-count" class="text-xs font-mono text-slate-400">0 karakter • 0 byte</span>
                    </div>
                    <textarea id="lab-plaintext" rows="4" class="lab-input"
                        placeholder="Masukkan teks untuk simulasi DES-CBC..."></textarea>
                </div>

                <div>
                    <div class="mb-1.5 flex flex-wrap items-center justify-between gap-2">
                        <label for="lab-key" class="text-xs font-semibold uppercase tracking-wider text-slate-300">Secret Key DES (8 byte / 56-bit efektif)</label>
                        <div class="flex items-center gap-2">
                            <span id="key-byte-count" class="text-xs font-mono text-amber-300">0/8 byte</span>
                            <select id="lab-key-format" class="rounded-lg border border-slate-700 bg-slate-950 px-2 py-0.5 text-xs text-slate-200 focus:border-cyan-400 focus:outline-none">
                                <option value="text">Text (UTF-8)</option>
                                <option value="hex">Hex (16 char)</option>
                            </select>
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <input id="lab-key" type="text" class="lab-input font-mono"
                            placeholder="Tepat 8 byte (atau 16 hex, mis. 133457799BBCDFF1)" autocomplete="off" spellcheck="false">
                        <button id="btn-toggle-key" type="button" class="btn-secondary shrink-0 px-3 text-xs">Sembunyikan</button>
                    </div>
                </div>

                <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-800 bg-slate-950/60 p-3.5 transition hover:border-cyan-500/30">
                    <input id="lab-hmac-toggle" type="checkbox" checked class="mt-0.5 h-4 w-4 rounded border-slate-600 bg-slate-900 text-cyan-500 focus:ring-cyan-400">
                    <div class="text-xs">
                        <span class="font-semibold text-white">Sertakan Autentikasi HMAC-SHA256</span>
                        <p class="mt-0.5 text-slate-400">Menjaga integritas paket simulasi <code class="font-mono text-cyan-300">IV + Ciphertext</code>.</p>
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
                    <h3 class="text-base font-bold text-white">Hasil Pemrosesan DES</h3>
                    <p class="mt-0.5 text-xs text-slate-400">Plaintext, ciphertext, IV, hasil dekripsi, kecocokan, dan waktu proses aktual.</p>
                </div>
                <span class="rounded-lg border border-rose-500/35 bg-rose-950/40 px-2.5 py-1 font-mono text-[11px] text-rose-300">DES-CBC</span>
            </div>

            <div id="lab-status" class="mt-4 hidden"></div>

            <div class="mt-5 flex-1 space-y-4">
                <div class="rounded-xl border border-slate-800 bg-slate-950/70 p-4">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Ciphertext Base64 (IV || CT)</span>
                        <button type="button" data-copy-target="out-ciphertext" data-copy-label="Ciphertext DES" class="text-[11px] font-medium text-cyan-300 hover:text-cyan-200">Salin</button>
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

    <!-- Feistel Formula & Visual Diagram -->
    <section class="mt-8 grid gap-6 lg:grid-cols-12">
        <div class="lab-card p-6 lg:col-span-7">
            <h3 class="text-lg font-bold text-white">Struktur Jaringan Feistel DES (16 Putaran)</h3>
            <p class="mt-1 text-xs text-slate-400">Blok 64-bit dibagi menjadi bagian kiri (L) dan kanan (R) masing-masing 32-bit.</p>

            <div class="mt-4 rounded-xl border border-cyan-500/25 bg-[#040a18] p-4 font-mono text-sm text-cyan-200 sm:text-base">
                <div>L<sub>i</sub> = R<sub>i−1</sub></div>
                <div class="mt-1">R<sub>i</sub> = L<sub>i−1</sub> ⊕ f(R<sub>i−1</sub>, K<sub>i</sub>)</div>
            </div>

            <div class="mt-5 overflow-x-auto rounded-xl border border-slate-800 bg-[#040a18] p-4">
                <svg viewBox="0 0 600 220" class="w-full min-w-[480px]" role="img" aria-label="Diagram satu putaran jaringan Feistel DES">
                    <defs>
                        <marker id="arrF" viewBox="0 0 10 10" refX="8" refY="5" markerWidth="6" markerHeight="6" orient="auto">
                            <path d="M 0 1 L 10 5 L 0 9 z" fill="#22d3ee"/>
                        </marker>
                    </defs>
                    <!-- Top boxes -->
                    <rect x="40" y="14" width="160" height="40" rx="10" fill="#0b1529" stroke="#38bdf8"/>
                    <text x="120" y="39" text-anchor="middle" fill="#e0f2fe" font-size="13" font-family="monospace" font-weight="700">L(i−1) • 32-bit</text>

                    <rect x="380" y="14" width="160" height="40" rx="10" fill="#0b1529" stroke="#f43f5e"/>
                    <text x="460" y="39" text-anchor="middle" fill="#ffe4e6" font-size="13" font-family="monospace" font-weight="700">R(i−1) • 32-bit</text>

                    <!-- Round function f -->
                    <rect x="220" y="88" width="150" height="46" rx="10" fill="#0e243d" stroke="#22d3ee"/>
                    <text x="295" y="108" text-anchor="middle" fill="#ecfeff" font-size="12" font-weight="700">f(R(i−1), K(i))</text>
                    <text x="295" y="124" text-anchor="middle" fill="#94a3b8" font-size="9.5">Exp → XOR → 8 S-Box → P</text>

                    <!-- Key input -->
                    <rect x="225" y="162" width="140" height="32" rx="8" fill="#172033" stroke="#f59e0b"/>
                    <text x="295" y="182" text-anchor="middle" fill="#fde68a" font-size="11" font-family="monospace">Subkunci K(i) 48-bit</text>
                    <line x1="295" y1="162" x2="295" y2="136" stroke="#f59e0b" stroke-width="1.8" marker-end="url(#arrF)"/>

                    <!-- XOR circle -->
                    <circle cx="120" cy="111" r="18" fill="#0b1529" stroke="#22d3ee" stroke-width="2"/>
                    <text x="120" y="116" text-anchor="middle" fill="#22d3ee" font-size="18" font-weight="700">⊕</text>

                    <!-- Connections -->
                    <line x1="120" y1="54" x2="120" y2="91" stroke="#38bdf8" stroke-width="2" marker-end="url(#arrF)"/>
                    <line x1="460" y1="54" x2="460" y2="111" stroke="#f43f5e" stroke-width="2"/>
                    <line x1="460" y1="111" x2="372" y2="111" stroke="#f43f5e" stroke-width="2" marker-end="url(#arrF)"/>
                    <line x1="220" y1="111" x2="140" y2="111" stroke="#22d3ee" stroke-width="2" marker-end="url(#arrF)"/>

                    <!-- Cross swap to bottom -->
                    <path d="M 120 129 L 120 148 L 460 156 L 460 166" fill="none" stroke="#38bdf8" stroke-width="2" marker-end="url(#arrF)"/>
                    <path d="M 460 111 L 495 111 L 495 142 L 120 156 L 120 166" fill="none" stroke="#f43f5e" stroke-width="1.8" stroke-dasharray="4 3" marker-end="url(#arrF)"/>

                    <!-- Bottom boxes -->
                    <rect x="40" y="168" width="160" height="40" rx="10" fill="#0b1529" stroke="#f43f5e"/>
                    <text x="120" y="193" text-anchor="middle" fill="#ffe4e6" font-size="13" font-family="monospace" font-weight="700">L(i) = R(i−1)</text>

                    <rect x="380" y="168" width="160" height="40" rx="10" fill="#0b1529" stroke="#38bdf8"/>
                    <text x="460" y="193" text-anchor="middle" fill="#e0f2fe" font-size="13" font-family="monospace" font-weight="700">R(i) = L(i−1) ⊕ f</text>
                </svg>
            </div>
        </div>

        <!-- Live-verified Journal Worked Example -->
        <div class="lab-card flex flex-col p-6 lg:col-span-5">
            <div class="flex items-center justify-between gap-2">
                <h3 class="text-base font-bold text-white">Verifikasi Contoh Baku Jurnal 1</h3>
                @if($workedExample['matches_journal'])
                    <span class="rounded-full border border-emerald-400/35 bg-emerald-500/15 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-300">Terverifikasi Live</span>
                @endif
            </div>
            <p class="mt-1.5 text-xs leading-relaxed text-slate-400">
                Uji blok tunggal 64-bit (tanpa padding) langsung dijalankan oleh <code class="text-cyan-300">DesEncryptionService</code> saat halaman ini dimuat:
            </p>

            <dl class="mt-4 space-y-3 rounded-xl border border-slate-800 bg-slate-950/70 p-4 font-mono text-xs">
                <div>
                    <dt class="text-slate-500">Plaintext (M)</dt>
                    <dd class="mt-0.5 text-white">{{ $workedExample['plaintext_hex'] }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Kunci Eksternal (K)</dt>
                    <dd class="mt-0.5 text-amber-300">{{ $workedExample['key_hex'] }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Ciphertext Jurnal (C)</dt>
                    <dd class="mt-0.5 text-slate-300">{{ $workedExample['expected_ciphertext_hex'] }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Ciphertext Aktual PHP</dt>
                    <dd class="mt-0.5 text-emerald-300">{{ $workedExample['actual_ciphertext_hex'] }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Dekripsi Balik (Subkunci K16→K1)</dt>
                    <dd class="mt-0.5 text-cyan-300">{{ $workedExample['decrypted_hex'] }}</dd>
                </div>
            </dl>

            <div class="mt-4 rounded-xl border border-rose-500/25 bg-rose-950/20 p-4 text-xs leading-relaxed text-rose-100/90">
                <p class="font-semibold text-rose-300">Analisis Brute-Force Ruang Kunci</p>
                <p class="mt-1">
                    DES memiliki <strong>2<sup>56</sup> = 72.057.594.037.927.936</strong> kemungkinan kunci.
                    Rata-rata pencarian (2<sup>55</sup> kunci) hanya membutuhkan ~1,14 tahun pada 1 miliar kunci/detik
                    atau ~10 jam pada 1 triliun kunci/detik (estimasi teoritis dari jurnal).
                </p>
            </div>
        </div>
    </section>

    <!-- 6 Mechanism Steps -->
    <section class="mt-8 lab-card p-6">
        <h3 class="text-base font-bold text-white">Tahapan Mekanisme Enkripsi DES</h3>
        <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach([
                ['1. Initial Permutation (IP)', 'Mengacak ulang urutan bit blok plaintext 64-bit sebelum masuk ke putaran Feistel.'],
                ['2. Key Schedule (PC-1 & PC-2)', 'Kunci eksternal 64-bit dikompresi oleh PC-1 menjadi 56-bit (8 bit paritas dibuang), lalu dibagi menjadi C₀ dan D₀ masing-masing 28-bit.'],
                ['3. Pembangkitan 16 Subkunci', 'C dan D digeser ke kiri 1 atau 2 bit di setiap putaran, lalu dikompresi oleh PC-2 menjadi subkunci K₁ hingga K₁₆ berukuran 48-bit.'],
                ['4. Pembagian Blok L dan R', 'Hasil IP dibagi menjadi separuh kiri L₀ (32-bit) dan separuh kanan R₀ (32-bit).'],
                ['5. 16 Putaran Feistel', 'Setiap putaran mengeksekusi ekspansi (32→48 bit), XOR dengan Kᵢ, substitusi 8 S-Box (48→32 bit), dan permutasi P.'],
                ['6. Final Permutation (IP⁻¹)', 'Setelah putaran ke-16, L₁₆ dan R₁₆ ditukar menjadi R₁₆L₁₆ lalu dikenai IP⁻¹. Dekripsi memakai urutan subkunci terbalik (K₁₆…K₁).'],
            ] as $item)
                <div class="rounded-xl border border-slate-800 bg-slate-950/60 p-4">
                    <h4 class="text-sm font-bold text-cyan-300">{{ $item[0] }}</h4>
                    <p class="mt-1.5 text-xs leading-relaxed text-slate-300">{{ $item[1] }}</p>
                </div>
            @endforeach
        </div>
    </section>
</div>
@endsection
