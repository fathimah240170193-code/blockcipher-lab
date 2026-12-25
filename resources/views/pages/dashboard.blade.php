@extends('layouts.app')

@section('title', 'Dashboard')
@section('breadcrumb', 'BLOCKCIPHER LAB')
@section('page_title', 'Laboratorium Kriptografi Block Cipher')

@section('content')
    <!-- Hero Section -->
    <section class="relative overflow-hidden rounded-2xl border border-cyan-500/25 bg-gradient-to-br from-[#0c1d3a] via-[#091529] to-[#050c1b] p-6 shadow-2xl sm:p-8 lg:p-10">
        <div class="pointer-events-none absolute -right-20 -top-24 h-72 w-72 rounded-full bg-cyan-500/15 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 left-16 h-64 w-64 rounded-full bg-sky-500/10 blur-3xl"></div>

        <div class="relative z-10 grid gap-8 lg:grid-cols-12 lg:items-center">
            <div class="lg:col-span-8">
                <div class="inline-flex items-center gap-2 rounded-full border border-cyan-400/30 bg-cyan-500/10 px-3.5 py-1 text-xs font-semibold text-cyan-200">
                    <span class="h-1.5 w-1.5 rounded-full bg-cyan-400"></span>
                    Integrasi 3 Jurnal Penelitian Kriptografi
                </div>
                <h2 class="mt-4 text-3xl font-extrabold tracking-tight text-white sm:text-4xl lg:text-[2.6rem] lg:leading-[1.12]">
                    BLOCKCIPHER <span class="bg-gradient-to-r from-cyan-300 to-sky-400 bg-clip-text text-transparent">LAB</span>
                </h2>
                <p class="mt-2 text-base font-medium text-cyan-200/90 sm:text-lg">
                    “Explore, Encrypt, Decrypt, and Compare Block Cipher Algorithms.”
                </p>
                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-slate-300 sm:text-[15px]">
                    Platform laboratorium kriptografi digital berbasis web untuk mempelajari mekanisme internal,
                    melakukan enkripsi dan dekripsi sesungguhnya, serta membandingkan performa aktual algoritma
                    <strong class="text-white">AES-128</strong>, <strong class="text-white">DES</strong>, dan
                    <strong class="text-white">Triple DES (3DES)</strong> dalam satu lingkungan terpadu.
                </p>

                <div class="mt-7 flex flex-wrap gap-3">
                    <a href="{{ route('aes') }}" class="btn-cyan inline-flex items-center gap-2 text-sm">
                        <span>Start Encryption</span>
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                    <a href="{{ route('compare') }}" class="btn-secondary inline-flex items-center gap-2 text-sm">
                        <x-icon name="chart" class="h-4 w-4 text-cyan-400" />
                        <span>Compare Algorithms</span>
                    </a>
                    <a href="{{ route('learn') }}" class="btn-secondary inline-flex items-center gap-2 text-sm">
                        <x-icon name="book" class="h-4 w-4" />
                        <span>Pelajari Konsep</span>
                    </a>
                </div>
            </div>

            <!-- Live Quick Stats -->
            <div class="grid grid-cols-2 gap-3 lg:col-span-4">
                <div class="rounded-xl border border-slate-700/70 bg-slate-950/60 p-4">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Algoritma</p>
                    <p class="mt-1.5 text-2xl font-extrabold text-cyan-300">3</p>
                    <p class="mt-0.5 text-[11px] text-slate-400">AES-128, DES, 3DES</p>
                </div>
                <div class="rounded-xl border border-slate-700/70 bg-slate-950/60 p-4">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Mode Uji</p>
                    <p class="mt-1.5 text-2xl font-extrabold text-white">CBC</p>
                    <p class="mt-0.5 text-[11px] text-slate-400">IV acak + PKCS7</p>
                </div>
                <div class="rounded-xl border border-slate-700/70 bg-slate-950/60 p-4">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Integritas</p>
                    <p class="mt-1.5 text-lg font-extrabold text-emerald-300">HMAC</p>
                    <p class="mt-0.5 text-[11px] text-slate-400">SHA-256 Opsional</p>
                </div>
                <div class="rounded-xl border border-slate-700/70 bg-slate-950/60 p-4">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Privasi</p>
                    <p class="mt-1.5 text-lg font-extrabold text-sky-300">Stateless</p>
                    <p class="mt-0.5 text-[11px] text-slate-400">Tanpa simpan kunci</p>
                </div>
            </div>
        </div>
    </section>

    <!-- What is Block Cipher -->
    <section class="mt-8 grid gap-6 lg:grid-cols-12">
        <div class="lab-card p-6 lg:col-span-7">
            <h3 class="text-base font-bold text-white">Apa itu Block Cipher?</h3>
            <p class="mt-2.5 text-sm leading-relaxed text-slate-300">
                <strong class="text-cyan-300">Block cipher</strong> adalah algoritma kriptografi simetris yang membagi
                pesan asli (<em>plaintext</em>) menjadi blok-blok berukuran tetap (misalnya 64-bit atau 128-bit),
                kemudian mengenkripsi setiap blok menggunakan kunci rahasia (<em>secret key</em>) yang sama untuk
                proses enkripsi dan dekripsi. Jika panjang pesan bukan kelipatan ukuran blok, ditambahkan
                <em>padding</em> (seperti PKCS7).
            </p>
        </div>

        <div class="lab-card p-6 lg:col-span-5">
            <h3 class="text-base font-bold text-white">Peringatan Penggunaan</h3>
            <p class="mt-2.5 text-sm leading-relaxed text-slate-300">
                <span class="font-semibold text-rose-300">DES</span> dan
                <span class="font-semibold text-amber-300">3DES</span> disediakan semata-mata untuk
                <strong>simulasi dan pembelajaran</strong>, bukan perlindungan data produksi. Di antara ketiganya,
                <span class="font-semibold text-emerald-300">AES-128</span> paling relevan secara modern — namun
                tetap memerlukan pengelolaan kunci dan mekanisme integritas seperti HMAC atau mode GCM.
            </p>
        </div>
    </section>

    <!-- 3 Algorithm Cards -->
    <section class="mt-8">
        <div class="mb-4 flex items-center justify-between">
            <div>
                <h3 class="text-lg font-bold text-white">Algoritma yang Tersedia</h3>
                <p class="text-xs text-slate-400">Pilih salah satu modul di bawah untuk menjalankan simulasi enkripsi &amp; dekripsi nyata.</p>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            @foreach($algorithms as $algo)
                @php
                    $badgeStyle = match($algo['badge_type']) {
                        'emerald' => 'border-emerald-400/35 bg-emerald-500/15 text-emerald-300',
                        'rose' => 'border-rose-400/35 bg-rose-500/15 text-rose-300',
                        default => 'border-amber-400/35 bg-amber-500/15 text-amber-300',
                    };
                    $accentBar = match($algo['badge_type']) {
                        'emerald' => 'from-emerald-400 to-cyan-400',
                        'rose' => 'from-rose-400 to-orange-400',
                        default => 'from-amber-400 to-yellow-300',
                    };
                @endphp
                <article class="lab-card lab-card-hover flex flex-col overflow-hidden">
                    <div class="h-1 w-full bg-gradient-to-r {{ $accentBar }}"></div>
                    <div class="flex flex-1 flex-col p-6">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <h4 class="text-xl font-extrabold text-white">{{ $algo['name'] }}</h4>
                                <p class="text-xs text-slate-400">{{ $algo['full_name'] }}</p>
                            </div>
                            <span class="shrink-0 rounded-full border px-2.5 py-0.5 text-[10px] font-semibold {{ $badgeStyle }}">
                                {{ $algo['badge'] }}
                            </span>
                        </div>

                        <p class="mt-4 text-sm leading-relaxed text-slate-300">
                            {{ $algo['summary'] }}
                        </p>

                        <dl class="mt-5 grid grid-cols-2 gap-3 rounded-xl border border-slate-800/90 bg-slate-950/60 p-3.5 text-xs">
                            <div>
                                <dt class="text-slate-500">Ukuran Blok</dt>
                                <dd class="mt-0.5 font-mono font-semibold text-white">{{ $algo['block_size'] }}</dd>
                            </div>
                            <div>
                                <dt class="text-slate-500">Panjang Kunci</dt>
                                <dd class="mt-0.5 font-mono font-semibold text-white">{{ $algo['key_size'] }}</dd>
                            </div>
                            <div>
                                <dt class="text-slate-500">Jumlah Putaran</dt>
                                <dd class="mt-0.5 font-mono font-semibold text-cyan-300">{{ $algo['rounds'] }}</dd>
                            </div>
                            <div>
                                <dt class="text-slate-500">Mode Simulasi</dt>
                                <dd class="mt-0.5 font-medium text-slate-200">{{ $algo['mode'] }}</dd>
                            </div>
                        </dl>

                        <div class="mt-3 text-xs text-slate-400">
                            Struktur: <span class="font-medium text-slate-200">{{ $algo['structure'] }}</span>
                        </div>

                        <div class="mt-6 pt-2">
                            <a href="{{ $algo['route'] }}" class="btn-secondary flex w-full items-center justify-center gap-2 text-sm hover:text-cyan-200">
                                <span>Buka Laboratorium {{ $algo['name'] }}</span>
                                <x-icon name="arrow-right" class="h-4 w-4" />
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <!-- Quick Spec Overview Table -->
    <section class="mt-8 lab-card overflow-hidden">
        <div class="flex flex-col gap-2 border-b border-slate-800/80 p-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h3 class="text-base font-bold text-white">Ringkasan Spesifikasi Teknis</h3>
                <p class="text-xs text-slate-400">Berdasarkan integrasi tiga jurnal penelitian JIKUM Universitas Malikussaleh.</p>
            </div>
            <a href="{{ route('compare') }}" class="text-xs font-semibold text-cyan-300 hover:text-cyan-200">
                Uji Perbandingan Aktual →
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-950/70 text-[11px] uppercase tracking-wider text-slate-400">
                    <tr>
                        <th class="px-5 py-3.5">Parameter</th>
                        <th class="px-5 py-3.5 text-emerald-300">AES-128</th>
                        <th class="px-5 py-3.5 text-rose-300">DES</th>
                        <th class="px-5 py-3.5 text-amber-300">3DES</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/70 text-xs sm:text-sm">
                    @foreach($matrix as $row)
                        <tr class="hover:bg-cyan-500/5 transition-colors">
                            <td class="px-5 py-3 font-semibold text-slate-200 whitespace-nowrap">{{ $row['parameter'] }}</td>
                            <td class="px-5 py-3 text-slate-300">{{ $row['aes'] }}</td>
                            <td class="px-5 py-3 text-slate-300">{{ $row['des'] }}</td>
                            <td class="px-5 py-3 text-slate-300">{{ $row['tdes'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
