@extends('layouts.app')

@section('title', 'About Research')
@section('breadcrumb', 'Referensi Ilmiah')
@section('page_title', 'About Research')

@section('content')
<div class="space-y-8">
    <!-- Intro -->
    <section class="rounded-2xl border border-cyan-500/25 bg-gradient-to-br from-[#0c1d3a] via-[#091529] to-[#050c1b] p-6 sm:p-8">
        <div class="inline-flex items-center gap-2 rounded-full border border-cyan-400/30 bg-cyan-500/10 px-3 py-1 text-xs font-semibold text-cyan-200">
            JIKUM • Universitas Malikussaleh
        </div>
        <h2 class="mt-3 text-2xl font-extrabold text-white sm:text-3xl">Integrasi Tiga Penelitian Ilmiah</h2>
        <p class="mt-2 max-w-3xl text-sm leading-relaxed text-slate-300">
            <strong class="text-white">BLOCKCIPHER LAB</strong> dikembangkan sebagai implementasi praktis dan media pembelajaran
            terpadu yang menggabungkan tiga jurnal penelitian mengenai algoritma <strong class="text-rose-300">DES</strong>,
            <strong class="text-emerald-300">AES-128</strong>, dan <strong class="text-amber-300">Triple DES (3DES)</strong>.
            Seluruh judul, nama penulis, metode, dan temuan yang ditampilkan di halaman ini merujuk langsung pada dokumen jurnal yang dilampirkan.
        </p>
    </section>

    <!-- 3 Research Journals -->
    <section class="space-y-6">
        @foreach($journals as $journal)
            @php
                $badgeStyle = match($journal['badge_type']) {
                    'emerald' => 'border-emerald-400/35 bg-emerald-500/15 text-emerald-300',
                    'rose' => 'border-rose-400/35 bg-rose-500/15 text-rose-300',
                    default => 'border-amber-400/35 bg-amber-500/15 text-amber-300',
                };
            @endphp
            <article class="lab-card p-6 sm:p-7">
                <div class="flex flex-wrap items-center gap-2.5">
                    <span class="rounded-lg border border-cyan-500/35 bg-cyan-500/10 px-2.5 py-0.5 font-mono text-xs font-bold text-cyan-300">
                        JURNAL {{ $journal['number'] }}
                    </span>
                    <span class="rounded-full border px-2.5 py-0.5 text-[11px] font-semibold {{ $badgeStyle }}">
                        {{ $journal['algorithm'] }}
                    </span>
                    <span class="text-xs text-slate-400">{{ $journal['venue'] }}</span>
                </div>

                <h3 class="mt-3 text-lg font-extrabold leading-snug text-white sm:text-xl">
                    {{ $journal['title'] }}
                </h3>

                <dl class="mt-4 grid gap-4 rounded-xl border border-slate-800 bg-slate-950/65 p-4 text-xs sm:grid-cols-2">
                    <div>
                        <dt class="font-semibold uppercase tracking-wider text-slate-500">Penulis</dt>
                        <dd class="mt-1 leading-relaxed text-slate-200">{{ $journal['authors'] }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold uppercase tracking-wider text-slate-500">Institusi &amp; Metode</dt>
                        <dd class="mt-1 leading-relaxed text-slate-300">
                            <span class="font-medium text-cyan-200">{{ $journal['institution'] }}</span><br>
                            {{ $journal['method'] }}
                        </dd>
                    </div>
                </dl>

                <div class="mt-4">
                    <h4 class="text-xs font-semibold uppercase tracking-wider text-cyan-300">Ringkasan Kontribusi Utama</h4>
                    <ul class="mt-2 space-y-1.5 text-xs leading-relaxed text-slate-300 sm:text-sm">
                        @foreach($journal['contributions'] as $point)
                            <li class="flex items-start gap-2.5">
                                <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-cyan-400"></span>
                                <span>{{ $point }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </article>
        @endforeach
    </section>

    <!-- Relationship & Integration Goal -->
    <section class="grid gap-6 lg:grid-cols-12">
        <div class="lab-card p-6 lg:col-span-7">
            <h3 class="text-base font-bold text-white">Keterkaitan Ketiga Penelitian</h3>
            <p class="mt-2.5 text-sm leading-relaxed text-slate-300">
                Ketiga jurnal tersebut membentuk satu narasi evolusi kriptografi block cipher simetris yang utuh:
            </p>
            <ul class="mt-3 space-y-2.5 text-xs leading-relaxed text-slate-300 sm:text-sm">
                <li class="rounded-xl border border-slate-800 bg-slate-950/60 p-3.5">
                    <strong class="text-rose-300">DES (Fondasi Historis):</strong> Memperkenalkan arsitektur Feistel 16 putaran sekaligus mengungkap alasan mengapa ruang kunci 56-bit tidak lagi memadai di era modern.
                </li>
                <li class="rounded-xl border border-slate-800 bg-slate-950/60 p-3.5">
                    <strong class="text-amber-300">3DES (Solusi Transisi):</strong> Menjawab keterbatasan kunci DES melalui skema EDE tiga tahap, namun membuktikan kompromi performa (48 putaran) serta ancaman Meet-in-the-Middle dan Sweet32 pada blok 64-bit.
                </li>
                <li class="rounded-xl border border-slate-800 bg-slate-950/60 p-3.5">
                    <strong class="text-emerald-300">AES-128 (Standar Modern):</strong> Menjadi pengganti resmi dengan blok 128-bit, struktur Rijndael 10 putaran, implementasi praktis CBC + IV acak + PKCS7, dan penekanan pada perlunya autentikasi integritas (HMAC/GCM).
                </li>
            </ul>
        </div>

        <!-- Reference Table from Journal 1 -->
        <div class="lab-card p-6 lg:col-span-5">
            <h3 class="text-base font-bold text-white">Data Referensi Literatur (Jurnal 1)</h3>
            <p class="mt-1 text-xs leading-relaxed text-slate-400">
                Tabel berikut dikutip langsung dari Tabel 1 pada Jurnal 1 (merujuk Nabil &amp; Soetanto, 2025 — PHP pada Intel Core i7, RAM 8 GB).
                <strong>Ini bukan hasil pengukuran aplikasi BLOCKCIPHER LAB</strong>; untuk pengujian aktual gunakan menu
                <a href="{{ route('compare') }}" class="text-cyan-300 underline hover:text-cyan-200">Compare Algorithms</a>.
            </p>
            <div class="mt-4 overflow-x-auto rounded-xl border border-slate-800">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-950/80 text-[10px] uppercase tracking-wider text-slate-400">
                        <tr>
                            <th class="px-3.5 py-2.5">Berkas (Ukuran)</th>
                            <th class="px-3.5 py-2.5 text-emerald-300">AES-128</th>
                            <th class="px-3.5 py-2.5 text-rose-300">DES</th>
                            <th class="px-3.5 py-2.5 text-cyan-300">Rasio</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/80 font-mono">
                        @foreach($literatureBenchmark as $row)
                            <tr>
                                <td class="px-3.5 py-2.5 font-sans text-slate-200">{{ $row['type'] }}</td>
                                <td class="px-3.5 py-2.5 text-emerald-200">{{ $row['aes'] }}</td>
                                <td class="px-3.5 py-2.5 text-rose-200">{{ $row['des'] }}</td>
                                <td class="px-3.5 py-2.5 text-cyan-200">{{ $row['ratio'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- Engineering Decisions -->
    <section class="lab-card p-6">
        <h3 class="text-base font-bold text-white">Keputusan Teknis Implementasi</h3>
        <div class="mt-3 grid gap-4 text-xs leading-relaxed text-slate-300 md:grid-cols-2 sm:text-[13px]">
            <div class="rounded-xl border border-slate-800 bg-slate-950/60 p-4">
                <h4 class="font-bold text-cyan-300">Kompatibilitas OpenSSL 3 &amp; phpseclib3</h4>
                <p class="mt-1">
                    Pada PHP 8.4 dengan OpenSSL 3.4, algoritma <code class="font-mono text-white">des-cbc</code> dinonaktifkan secara default karena berada pada <em>legacy provider</em>.
                    Untuk menjamin konsistensi lintas platform (lokal maupun Docker/cloud), <strong>AES-128</strong> dijalankan dengan PHP OpenSSL native sedangkan <strong>DES</strong> dan <strong>3DES</strong> dijalankan menggunakan pustaka teruji <strong>phpseclib3</strong>.
                </p>
            </div>
            <div class="rounded-xl border border-slate-800 bg-slate-950/60 p-4">
                <h4 class="font-bold text-cyan-300">Arsitektur Stateless &amp; Keamanan</h4>
                <p class="mt-1">
                    Aplikasi tidak menyimpan plaintext maupun secret key ke database atau log server. Seluruh endpoint API dilindungi CSRF token Laravel, validasi ketat (<code>FormRequest</code>), pembatasan laju (rate limiting), header keamanan HTTP, serta opsi autentikasi <strong>HMAC-SHA256</strong> untuk mode CBC.
                </p>
            </div>
        </div>
    </section>
</div>
@endsection
