@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')
<div class="space-y-12">
    <!-- Clean, Airy Hero -->
    <section class="relative overflow-hidden rounded-3xl bg-[#0b162c] px-8 py-12 text-white shadow-xl sm:px-12 sm:py-16">
        <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-cyan-500/20 blur-3xl"></div>
        <div class="relative z-10 max-w-2xl">
            <p class="text-xs font-semibold uppercase tracking-widest text-cyan-300">
                BLOCKCIPHER LAB
            </p>
            <h2 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-[2.75rem] lg:leading-[1.15]">
                Pelajari &amp; Uji Tiga Algoritma Block Cipher
            </h2>
            <p class="mt-4 text-base leading-relaxed text-slate-300">
                Enkripsi, dekripsi, dan bandingkan <strong>AES-128</strong>, <strong>DES</strong>, dan <strong>Triple DES</strong> secara langsung dalam satu laboratorium.
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('aes') }}" class="btn-cyan inline-flex items-center gap-2 text-sm">
                    <span>Start Encryption</span>
                    <x-icon name="arrow-right" class="h-4 w-4" />
                </a>
                <a href="{{ route('compare') }}" class="inline-flex items-center gap-2 rounded-xl border border-white/20 bg-white/5 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/10">
                    <span>Compare Algorithms</span>
                </a>
            </div>
        </div>
    </section>

    <!-- Simple 3-Step Flow -->
    <section>
        <h3 class="text-xs font-semibold uppercase tracking-widest text-slate-400">Alur Penggunaan</h3>
        <div class="mt-4 grid gap-5 sm:grid-cols-3">
            @foreach([
                ['1', 'Pilih Algoritma', 'Mulai dari AES-128, DES, atau Triple DES.'],
                ['2', 'Enkripsi & Dekripsi', 'Tulis pesan, buat kunci, lalu uji hasilnya.'],
                ['3', 'Bandingkan', 'Lihat kecepatan & keamanan aktual ketiganya.'],
            ] as $step)
                <div class="flex items-start gap-4 rounded-2xl bg-white p-5 border border-slate-200/80">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-cyan-50 text-sm font-bold text-cyan-700">
                        {{ $step[0] }}
                    </span>
                    <div>
                        <p class="font-bold text-slate-900 text-sm">{{ $step[1] }}</p>
                        <p class="mt-1 text-xs leading-relaxed text-slate-500">{{ $step[2] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- 3 Clean Algorithm Cards -->
    <section>
        <div class="mb-5 flex items-end justify-between">
            <h3 class="text-xl font-bold text-slate-900">Algoritma Tersedia</h3>
            <span class="text-xs font-medium text-slate-500">3 algoritma</span>
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            @foreach($algorithms as $algo)
                @php
                    $badgeStyle = match($algo['badge_type']) {
                        'emerald' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                        'rose' => 'bg-rose-50 text-rose-700 border-rose-200',
                        default => 'bg-amber-50 text-amber-700 border-amber-200',
                    };
                @endphp
                <article class="lab-card lab-card-hover flex flex-col p-7">
                    <div class="flex items-start justify-between gap-2">
                        <h4 class="text-xl font-extrabold text-slate-900">{{ $algo['name'] }}</h4>
                        <span class="shrink-0 rounded-full border px-2.5 py-0.5 text-[11px] font-semibold {{ $badgeStyle }}">
                            {{ explode(' /', $algo['badge'])[0] }}
                        </span>
                    </div>

                    <dl class="mt-6 space-y-2.5 text-sm">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-2.5">
                            <dt class="text-slate-500">Blok</dt>
                            <dd class="font-mono font-semibold text-slate-900">{{ $algo['block_size'] }}</dd>
                        </div>
                        <div class="flex items-center justify-between border-b border-slate-100 pb-2.5">
                            <dt class="text-slate-500">Kunci</dt>
                            <dd class="font-mono font-semibold text-slate-900 text-right">{{ $algo['key_size'] }}</dd>
                        </div>
                        <div class="flex items-center justify-between">
                            <dt class="text-slate-500">Putaran</dt>
                            <dd class="font-mono font-semibold text-cyan-700">{{ $algo['rounds'] }}</dd>
                        </div>
                    </dl>

                    <div class="mt-auto pt-7">
                        <a href="{{ $algo['route'] }}" class="btn-secondary flex w-full items-center justify-center gap-2 text-sm">
                            <span>Buka Simulasi</span>
                            <x-icon name="arrow-right" class="h-4 w-4" />
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <!-- Quiet collapsible overview for those who want details -->
    <details class="lab-card group overflow-hidden">
        <summary class="flex cursor-pointer items-center justify-between px-6 py-5 font-semibold text-slate-800 hover:bg-slate-50 transition-colors">
            <span class="text-sm">Lihat Ringkasan Spesifikasi Lengkap &amp; Catatan Keamanan</span>
            <span class="text-cyan-600 text-xs font-medium group-open:hidden">Buka ↓</span>
            <span class="text-slate-400 text-xs font-medium hidden group-open:inline">Tutup ↑</span>
        </summary>
        <div class="border-t border-slate-100 px-6 pb-6 pt-5 space-y-5">
            <p class="text-sm leading-relaxed text-slate-600">
                <strong>Block cipher</strong> membagi pesan menjadi blok berukuran tetap lalu mengenkripsinya dengan kunci yang sama.
                <strong>DES</strong> dan <strong>3DES</strong> hanya untuk pembelajaran, bukan data produksi.
                <strong>AES-128</strong> adalah standar modern yang paling relevan di antara ketiganya.
            </p>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-slate-200 text-xs uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="py-3 pr-4">Parameter</th>
                            <th class="py-3 px-4 text-emerald-700">AES-128</th>
                            <th class="py-3 px-4 text-rose-700">DES</th>
                            <th class="py-3 pl-4 text-amber-700">3DES</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs sm:text-sm">
                        @foreach($matrix as $row)
                            <tr>
                                <td class="py-3 pr-4 font-medium text-slate-800 whitespace-nowrap">{{ $row['parameter'] }}</td>
                                <td class="py-3 px-4 text-slate-600">{{ $row['aes'] }}</td>
                                <td class="py-3 px-4 text-slate-600">{{ $row['des'] }}</td>
                                <td class="py-3 pl-4 text-slate-600">{{ $row['tdes'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </details>
</div>
@endsection
