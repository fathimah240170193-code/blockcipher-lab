@extends('layouts.app')

@section('title', 'Learn Block Cipher')
@section('breadcrumb', 'Materi Pembelajaran')
@section('page_title', 'Learn Block Cipher')

@section('content')
<div class="space-y-8">
    <!-- Intro Banner -->
    <section class="rounded-2xl border border-cyan-500/25 bg-gradient-to-br from-[#0b1f3d] via-[#091529] to-[#050c1a] p-6 sm:p-8">
        <div class="inline-flex items-center gap-2 rounded-full border border-cyan-400/30 bg-cyan-500/10 px-3 py-1 text-xs font-semibold text-cyan-200">
            Panduan Dasar Kriptografi • Bahasa Indonesia
        </div>
        <h2 class="mt-3 text-2xl font-extrabold text-white sm:text-3xl">Memahami Block Cipher dari Nol</h2>
        <p class="mt-2 max-w-3xl text-sm leading-relaxed text-slate-300">
            Halaman ini dirancang bagi pemula yang baru mempelajari keamanan informasi dan kriptografi simetris.
            Seluruh konsep dijelaskan dengan bahasa yang sederhana beserta ilustrasi alur kerja enkripsi dan dekripsi.
        </p>
    </section>

    <!-- Visual Flow: Encrypt & Decrypt -->
    <section class="grid gap-6 lg:grid-cols-2">
        <div class="lab-card p-6">
            <h3 class="text-base font-bold text-cyan-300">Ilustrasi Alur Enkripsi</h3>
            <p class="mt-1 text-xs text-slate-400">Mengubah pesan yang dapat dibaca menjadi sandi rahasia.</p>
            <div class="mt-5 flex flex-col items-center gap-2 sm:flex-row sm:justify-between">
                <div class="w-full rounded-xl border border-slate-700 bg-slate-950 p-3.5 text-center sm:w-auto sm:flex-1">
                    <div class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Input</div>
                    <div class="mt-0.5 text-sm font-bold text-white">Plaintext</div>
                </div>
                <span class="text-cyan-400 font-bold text-lg sm:rotate-0 rotate-90">→</span>
                <div class="w-full rounded-xl border border-cyan-500/45 bg-cyan-950/35 p-3.5 text-center sm:w-auto sm:flex-[1.3]">
                    <div class="text-[10px] font-semibold uppercase tracking-wider text-cyan-300">Proses</div>
                    <div class="mt-0.5 text-sm font-bold text-white">Encryption + Key</div>
                </div>
                <span class="text-cyan-400 font-bold text-lg sm:rotate-0 rotate-90">→</span>
                <div class="w-full rounded-xl border border-sky-500/40 bg-sky-950/30 p-3.5 text-center sm:w-auto sm:flex-1">
                    <div class="text-[10px] font-semibold uppercase tracking-wider text-sky-300">Output</div>
                    <div class="mt-0.5 text-sm font-bold text-white">Ciphertext</div>
                </div>
            </div>
        </div>

        <div class="lab-card p-6">
            <h3 class="text-base font-bold text-emerald-300">Ilustrasi Alur Dekripsi</h3>
            <p class="mt-1 text-xs text-slate-400">Mengembalikan sandi ke pesan asli dengan kunci yang sama.</p>
            <div class="mt-5 flex flex-col items-center gap-2 sm:flex-row sm:justify-between">
                <div class="w-full rounded-xl border border-sky-500/40 bg-sky-950/30 p-3.5 text-center sm:w-auto sm:flex-1">
                    <div class="text-[10px] font-semibold uppercase tracking-wider text-sky-300">Input</div>
                    <div class="mt-0.5 text-sm font-bold text-white">Ciphertext</div>
                </div>
                <span class="text-emerald-400 font-bold text-lg sm:rotate-0 rotate-90">→</span>
                <div class="w-full rounded-xl border border-emerald-500/45 bg-emerald-950/35 p-3.5 text-center sm:w-auto sm:flex-[1.3]">
                    <div class="text-[10px] font-semibold uppercase tracking-wider text-emerald-300">Proses</div>
                    <div class="mt-0.5 text-sm font-bold text-white">Decryption + Key</div>
                </div>
                <span class="text-emerald-400 font-bold text-lg sm:rotate-0 rotate-90">→</span>
                <div class="w-full rounded-xl border border-slate-700 bg-slate-950 p-3.5 text-center sm:w-auto sm:flex-1">
                    <div class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Output</div>
                    <div class="mt-0.5 text-sm font-bold text-white">Plaintext</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Core Concepts Grid -->
    <section class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
        @foreach([
            ['1. Pengertian Kriptografi', 'Ilmu dan teknik untuk mengamankan informasi agar hanya dapat dibaca oleh pihak yang berwenang. Kriptografi menjaga kerahasiaan data saat disimpan maupun dikirim melalui jaringan komputer.'],
            ['2. Pengertian Block Cipher', 'Algoritma kriptografi simetris yang memotong pesan menjadi blok-blok berukuran tetap (mis. 64-bit atau 128-bit) lalu mengenkripsi tiap blok menggunakan kunci rahasia yang sama.'],
            ['3. Plaintext dan Ciphertext', 'Plaintext adalah pesan asli yang mudah dipahami manusia (seperti teks atau dokumen). Ciphertext adalah hasil enkripsi berupa susunan karakter acak yang tidak dapat dipahami tanpa kunci.'],
            ['4. Enkripsi dan Dekripsi', 'Enkripsi mengunci plaintext menjadi ciphertext untuk mencegah kebocoran. Dekripsi adalah proses kebalikannya yang membuka ciphertext kembali menjadi plaintext identik.'],
            ['5. Secret Key (Kunci Rahasia)', 'Deretan byte rahasia yang menjadi penentu utama keamanan algoritma simetris. Siapa pun yang memiliki kunci ini dapat mendekripsi pesan, sehingga kerahasiaannya wajib dijaga.'],
            ['6. Padding & IV (Mode CBC)', 'Jika pesan tidak pas kelipatan ukuran blok, PKCS7 menambahkan byte pelengkap. Pada mode CBC, Initialization Vector (IV) acak membuat pesan yang sama menghasilkan ciphertext berbeda.'],
        ] as $topic)
            <article class="lab-card p-5">
                <h3 class="text-sm font-bold text-white">{{ $topic[0] }}</h3>
                <p class="mt-2 text-xs leading-relaxed text-slate-300 sm:text-[13px]">{{ $topic[1] }}</p>
            </article>
        @endforeach
    </section>

    <!-- Block Cipher vs Stream Cipher -->
    <section class="lab-card overflow-hidden">
        <div class="border-b border-slate-800/80 p-5">
            <h3 class="text-base font-bold text-white">Perbedaan Block Cipher dan Stream Cipher</h3>
            <p class="mt-0.5 text-xs text-slate-400">Dua kategori utama algoritma kriptografi simetris berdasarkan cara memproses data.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-slate-950/75 text-[11px] uppercase tracking-wider text-slate-400">
                    <tr>
                        <th class="px-5 py-3.5">Aspek</th>
                        <th class="px-5 py-3.5 text-cyan-300">Block Cipher</th>
                        <th class="px-5 py-3.5 text-sky-300">Stream Cipher</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/75">
                    <tr>
                        <td class="px-5 py-3.5 font-semibold text-white">Cara Memproses Data</td>
                        <td class="px-5 py-3.5 text-slate-300">Per blok berukuran tetap (mis. 64-bit / 128-bit)</td>
                        <td class="px-5 py-3.5 text-slate-300">Bit demi bit atau byte demi byte secara kontinu</td>
                    </tr>
                    <tr>
                        <td class="px-5 py-3.5 font-semibold text-white">Kebutuhan Padding</td>
                        <td class="px-5 py-3.5 text-slate-300">Memerlukan padding (mis. PKCS7) pada mode blok seperti CBC</td>
                        <td class="px-5 py-3.5 text-slate-300">Umumnya tidak memerlukan padding</td>
                    </tr>
                    <tr>
                        <td class="px-5 py-3.5 font-semibold text-white">Contoh Algoritma</td>
                        <td class="px-5 py-3.5 text-slate-300">DES, Triple DES (3DES), Blowfish, Twofish, AES</td>
                        <td class="px-5 py-3.5 text-slate-300">Algoritma berbasis keystream (seperti pada komunikasi real-time)</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Evolution Timeline: DES -> 3DES -> AES -->
    <section class="lab-card p-6">
        <h3 class="text-lg font-bold text-white">Perkembangan DES → 3DES → AES</h3>
        <p class="mt-1 text-xs text-slate-400">Bagaimana kebutuhan keamanan mendorong evolusi standar block cipher simetris.</p>

        <div class="mt-6 grid gap-5 lg:grid-cols-3">
            <div class="relative rounded-xl border border-rose-500/30 bg-rose-950/15 p-5">
                <div class="text-xs font-mono font-bold text-rose-300">ERA 1 • HISTORIS</div>
                <h4 class="mt-1 text-lg font-extrabold text-white">DES</h4>
                <p class="mt-2 text-xs leading-relaxed text-slate-300">
                    Standar awal pengolahan informasi federal AS dengan blok 64-bit dan 16 putaran Feistel.
                    Namun panjang kunci efektif <strong>56-bit</strong> terbukti terlalu pendek sehingga mudah diserang brute-force di era komputasi modern.
                </p>
                <a href="{{ route('des') }}" class="mt-4 inline-block text-xs font-semibold text-rose-300 hover:text-rose-200">Coba Simulasi DES →</a>
            </div>

            <div class="relative rounded-xl border border-amber-500/30 bg-amber-950/15 p-5">
                <div class="text-xs font-mono font-bold text-amber-300">ERA 2 • TRANSISI</div>
                <h4 class="mt-1 text-lg font-extrabold text-white">Triple DES (3DES)</h4>
                <p class="mt-2 text-xs leading-relaxed text-slate-300">
                    Solusi perantara yang menjalankan DES 3 kali (skema EDE, 48 putaran) agar kompatibel dengan infrastruktur lama.
                    Meskipun lebih kuat dari DES, 3DES lambat, terbatas blok 64-bit (Sweet32), keamanan efektifnya 112-bit, dan resmi <strong>dipensiunkan NIST (2023)</strong>.
                </p>
                <a href="{{ route('triple-des') }}" class="mt-4 inline-block text-xs font-semibold text-amber-300 hover:text-amber-200">Coba Simulasi 3DES →</a>
            </div>

            <div class="relative rounded-xl border border-emerald-500/35 bg-emerald-950/15 p-5">
                <div class="text-xs font-mono font-bold text-emerald-300">ERA 3 • STANDAR MODERN</div>
                <h4 class="mt-1 text-lg font-extrabold text-white">AES-128</h4>
                <p class="mt-2 text-xs leading-relaxed text-slate-300">
                    Ditetapkan NIST tahun 2001 (FIPS PUB 197) berbasis Rijndael dengan blok 128-bit dan 10 putaran (untuk kunci 128-bit).
                    Jauh lebih cepat dan aman dengan ruang kunci 2<sup>128</sup>, sehingga menggantikan peran DES dan 3DES.
                </p>
                <a href="{{ route('aes') }}" class="mt-4 inline-block text-xs font-semibold text-emerald-300 hover:text-emerald-200">Coba Simulasi AES-128 →</a>
            </div>
        </div>
    </section>
</div>
@endsection
