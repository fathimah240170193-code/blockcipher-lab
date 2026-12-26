@extends('layouts.app')

@section('title', 'About Research')
@section('page_title', 'About Research')

@section('content')
<div class="space-y-12">
    <div>
        <span class="inline-flex rounded-full border border-cyan-200 bg-cyan-50 px-3 py-0.5 text-xs font-semibold text-cyan-700">
            JIKUM • Universitas Malikussaleh
        </span>
        <h2 class="mt-2.5 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Tiga Jurnal Sumber</h2>
        <p class="mt-1.5 text-sm text-slate-500">Aplikasi ini mengintegrasikan tiga penelitian kriptografi block cipher ke dalam satu platform.</p>
    </div>

    <!-- Clean 3 Journal Cards -->
    <section class="space-y-6">
        @foreach($journals as $journal)
            @php
                $badgeStyle = match($journal['badge_type']) {
                    'emerald' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                    'rose' => 'bg-rose-50 text-rose-700 border-rose-200',
                    default => 'bg-amber-50 text-amber-800 border-amber-200',
                };
            @endphp
            <article class="lab-card p-6 sm:p-8">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="rounded-full border px-2.5 py-0.5 text-[11px] font-semibold {{ $badgeStyle }}">
                        {{ $journal['algorithm'] }}
                    </span>
                    <span class="text-xs text-slate-400">Jurnal {{ $journal['number'] }}</span>
                </div>

                <h3 class="mt-3 text-base font-bold leading-snug text-slate-900 sm:text-lg">
                    {{ $journal['title'] }}
                </h3>
                <p class="mt-2 text-xs text-slate-500 leading-relaxed">
                    {{ $journal['authors'] }} — {{ $journal['institution'] }}
                </p>

                <details class="mt-5 border-t border-slate-100 pt-4">
                    <summary class="cursor-pointer text-xs font-semibold text-cyan-700 hover:text-cyan-800">
                        Lihat ringkasan poin penelitian ▾
                    </summary>
                    <ul class="mt-3 space-y-2 text-xs sm:text-sm text-slate-600 leading-relaxed">
                        @foreach($journal['contributions'] as $point)
                            <li class="flex items-start gap-2.5">
                                <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-cyan-500"></span>
                                <span>{{ $point }}</span>
                            </li>
                        @endforeach
                    </ul>
                </details>
            </article>
        @endforeach
    </section>

    <!-- Reference Literature Benchmark (Clearly separated) -->
    <section class="lab-card overflow-hidden">
        <div class="border-b border-slate-100 px-6 py-5">
            <h3 class="text-base font-bold text-slate-900">Referensi Tabel Literatur (Jurnal 1)</h3>
            <p class="mt-1 text-xs text-slate-500">
                Dikutip dari Nabil &amp; Soetanto (2025) dalam Jurnal 1 — bukan hasil pengujian aplikasi ini.
            </p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-3.5">Berkas (Ukuran)</th>
                        <th class="px-6 py-3.5 text-emerald-700">AES-128</th>
                        <th class="px-6 py-3.5 text-rose-700">DES</th>
                        <th class="px-6 py-3.5 text-cyan-700">Rasio</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-mono">
                    @foreach($literatureBenchmark as $row)
                        <tr>
                            <td class="px-6 py-3.5 font-sans text-slate-800">{{ $row['type'] }}</td>
                            <td class="px-6 py-3.5 text-slate-700">{{ $row['aes'] }}</td>
                            <td class="px-6 py-3.5 text-slate-700">{{ $row['des'] }}</td>
                            <td class="px-6 py-3.5 text-cyan-700 font-semibold">{{ $row['ratio'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
