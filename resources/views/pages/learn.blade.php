@extends('layouts.app')

@section('title', 'Learn Block Cipher')
@section('page_title', 'Learn Block Cipher')

@section('content')
<div class="space-y-12">
    <div>
        <h2 class="text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Konsep Dasar Block Cipher</h2>
        <p class="mt-1.5 text-sm text-slate-500">Penjelasan singkat dan mudah dipahami tentang cara kerja enkripsi blok.</p>
    </div>

    <!-- Clean Visual Flow -->
    <section class="grid gap-6 lg:grid-cols-2">
        <div class="lab-card p-6 sm:p-7">
            <p class="text-xs font-semibold uppercase tracking-wider text-cyan-700">Enkripsi</p>
            <div class="mt-5 flex flex-col items-center gap-2 sm:flex-row">
                <div class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3 py-3 text-center text-sm font-bold text-slate-800 sm:flex-1">Plaintext</div>
                <span class="text-cyan-600 font-bold rotate-90 sm:rotate-0">→</span>
                <div class="w-full rounded-xl bg-cyan-50 border border-cyan-200 px-3 py-3 text-center text-sm font-bold text-cyan-900 sm:flex-[1.25]">Encrypt + Key</div>
                <span class="text-cyan-600 font-bold rotate-90 sm:rotate-0">→</span>
                <div class="w-full rounded-xl bg-[#0b162c] px-3 py-3 text-center text-sm font-bold text-white sm:flex-1">Ciphertext</div>
            </div>
        </div>

        <div class="lab-card p-6 sm:p-7">
            <p class="text-xs font-semibold uppercase tracking-wider text-emerald-700">Dekripsi</p>
            <div class="mt-5 flex flex-col items-center gap-2 sm:flex-row">
                <div class="w-full rounded-xl bg-[#0b162c] px-3 py-3 text-center text-sm font-bold text-white sm:flex-1">Ciphertext</div>
                <span class="text-emerald-600 font-bold rotate-90 sm:rotate-0">→</span>
                <div class="w-full rounded-xl bg-emerald-50 border border-emerald-200 px-3 py-3 text-center text-sm font-bold text-emerald-900 sm:flex-[1.25]">Decrypt + Key</div>
                <span class="text-emerald-600 font-bold rotate-90 sm:rotate-0">→</span>
                <div class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3 py-3 text-center text-sm font-bold text-slate-800 sm:flex-1">Plaintext</div>
            </div>
        </div>
    </section>

    <!-- 6 Short Scannable Terms -->
    <section class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @foreach([
            ['Kriptografi', 'Ilmu mengamankan pesan agar hanya dapat dibaca pemilik kunci.'],
            ['Block Cipher', 'Memotong pesan jadi blok berukuran tetap (64/128-bit) lalu mengenkripsi tiap blok.'],
            ['Plaintext & Ciphertext', 'Plaintext adalah pesan asli; ciphertext adalah hasil acakan setelah enkripsi.'],
            ['Enkripsi & Dekripsi', 'Enkripsi mengunci pesan; dekripsi membukanya kembali ke bentuk asli.'],
            ['Secret Key', 'Kunci rahasia yang sama untuk proses enkripsi dan dekripsi (simetris).'],
            ['Block vs Stream Cipher', 'Block memproses per kelompok byte tetap; stream memproses bit/byte kontinu.'],
        ] as $topic)
            <article class="lab-card p-6">
                <h3 class="text-sm font-bold text-slate-900">{{ $topic[0] }}</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $topic[1] }}</p>
            </article>
        @endforeach
    </section>

    <!-- Clean Evolution Timeline -->
    <section>
        <h3 class="mb-5 text-lg font-bold text-slate-900">Evolusi DES → 3DES → AES</h3>
        <div class="grid gap-6 lg:grid-cols-3">
            <div class="lab-card p-7 border-t-4 border-t-rose-500">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-rose-600">Historis</p>
                <h4 class="mt-1 text-lg font-extrabold text-slate-900">DES</h4>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">Kunci efektif 56-bit terlalu pendek sehingga rentan brute-force modern.</p>
                <a href="{{ route('des') }}" class="mt-5 inline-block text-xs font-semibold text-cyan-700 hover:underline">Coba DES →</a>
            </div>
            <div class="lab-card p-7 border-t-4 border-t-amber-500">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-amber-600">Transisi</p>
                <h4 class="mt-1 text-lg font-extrabold text-slate-900">Triple DES</h4>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">Mengulang DES 3× (EDE, 48 putaran). Lebih aman dari DES, namun lambat &amp; dipensiunkan NIST (2023).</p>
                <a href="{{ route('triple-des') }}" class="mt-5 inline-block text-xs font-semibold text-cyan-700 hover:underline">Coba 3DES →</a>
            </div>
            <div class="lab-card p-7 border-t-4 border-t-emerald-500">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-emerald-600">Standar Modern</p>
                <h4 class="mt-1 text-lg font-extrabold text-slate-900">AES-128</h4>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">Blok 128-bit, 10 putaran, cepat dan aman — standar pilihan pengganti DES dan 3DES.</p>
                <a href="{{ route('aes') }}" class="mt-5 inline-block text-xs font-semibold text-cyan-700 hover:underline">Coba AES-128 →</a>
            </div>
        </div>
    </section>
</div>
@endsection
