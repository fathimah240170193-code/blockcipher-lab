<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="BLOCKCIPHER LAB — Laboratorium pembelajaran dan simulasi algoritma block cipher AES-128, DES, dan Triple DES (3DES).">
    <title>@yield('title', 'Dashboard') — BLOCKCIPHER LAB</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="text-slate-100 antialiased selection:bg-cyan-500/30 selection:text-cyan-100">
    <div class="lab-grid-bg flex min-h-screen">
        <!-- Mobile backdrop -->
        <div id="sidebar-backdrop" class="fixed inset-0 z-30 hidden bg-slate-950/75 backdrop-blur-sm lg:hidden"></div>

        <!-- Sidebar -->
        <aside id="lab-sidebar"
            class="fixed inset-y-0 left-0 z-40 flex w-[268px] -translate-x-full flex-col border-r border-slate-800/80 bg-[#060d1c]/95 backdrop-blur-xl transition-transform duration-300 lg:translate-x-0">
            <!-- Brand Header -->
            <div class="flex h-16 items-center justify-between border-b border-slate-800/80 px-5">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-cyan-400 to-sky-600 shadow-lg shadow-cyan-500/25 ring-1 ring-cyan-300/30">
                        <svg class="h-5 w-5 text-slate-950" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l8 4.5v9L12 21l-8-4.5v-9L12 3z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 12l8-4.5M12 12v9M12 12L4 7.5"/>
                        </svg>
                    </div>
                    <div>
                        <div class="text-sm font-extrabold tracking-wide text-white leading-tight group-hover:text-cyan-300 transition-colors">
                            BLOCKCIPHER <span class="text-cyan-400">LAB</span>
                        </div>
                        <div class="text-[10px] font-medium uppercase tracking-widest text-slate-400">
                            Cryptography Suite
                        </div>
                    </div>
                </a>
                <button id="sidebar-close" type="button" class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-800 hover:text-white lg:hidden" aria-label="Tutup navigasi">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Navigation Menu -->
            <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-5" aria-label="Menu Utama">
                <div class="px-3 pb-2 text-[10px] font-semibold uppercase tracking-widest text-slate-500">
                    Laboratorium
                </div>

                <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <x-icon name="home" class="h-4.5 w-4.5 shrink-0" />
                    <span>Dashboard</span>
                </a>

                <div class="px-3 pb-2 pt-5 text-[10px] font-semibold uppercase tracking-widest text-slate-500">
                    Simulasi Algoritma
                </div>

                <a href="{{ route('aes') }}" class="sidebar-link {{ request()->routeIs('aes') ? 'active' : '' }}">
                    <x-icon name="shield" class="h-4.5 w-4.5 shrink-0 text-emerald-400" />
                    <span class="flex-1">AES-128</span>
                    <span class="h-2 w-2 rounded-full bg-emerald-400/90" title="Modern"></span>
                </a>

                <a href="{{ route('des') }}" class="sidebar-link {{ request()->routeIs('des') ? 'active' : '' }}">
                    <x-icon name="lock" class="h-4.5 w-4.5 shrink-0 text-rose-400" />
                    <span class="flex-1">DES</span>
                    <span class="h-2 w-2 rounded-full bg-rose-400/90" title="Lemah"></span>
                </a>

                <a href="{{ route('triple-des') }}" class="sidebar-link {{ request()->routeIs('triple-des') ? 'active' : '' }}">
                    <x-icon name="layers" class="h-4.5 w-4.5 shrink-0 text-amber-400" />
                    <span class="flex-1">Triple DES</span>
                    <span class="h-2 w-2 rounded-full bg-amber-400/90" title="Deprecated"></span>
                </a>

                <div class="px-3 pb-2 pt-5 text-[10px] font-semibold uppercase tracking-widest text-slate-500">
                    Analisis & Referensi
                </div>

                <a href="{{ route('compare') }}" class="sidebar-link {{ request()->routeIs('compare') ? 'active' : '' }}">
                    <x-icon name="chart" class="h-4.5 w-4.5 shrink-0 text-cyan-400" />
                    <span>Compare Algorithms</span>
                </a>

                <a href="{{ route('learn') }}" class="sidebar-link {{ request()->routeIs('learn') ? 'active' : '' }}">
                    <x-icon name="book" class="h-4.5 w-4.5 shrink-0" />
                    <span>Learn Block Cipher</span>
                </a>

                <a href="{{ route('research') }}" class="sidebar-link {{ request()->routeIs('research') ? 'active' : '' }}">
                    <x-icon name="academic" class="h-4.5 w-4.5 shrink-0" />
                    <span>About Research</span>
                </a>
            </nav>

            <!-- Security Footer Card -->
            <div class="border-t border-slate-800/80 p-4">
                <div class="rounded-xl border border-cyan-500/20 bg-cyan-950/25 p-3">
                    <div class="flex items-center gap-2 text-xs font-semibold text-cyan-200">
                        <span class="h-2 w-2 rounded-full bg-emerald-400 shadow-[0_0_8px_rgba(52,211,153,0.8)]"></span>
                        Stateless Security Active
                    </div>
                    <p class="mt-1 text-[11px] leading-relaxed text-slate-400">
                        Plaintext &amp; secret key tidak disimpan ke database maupun dicatat pada log server.
                    </p>
                </div>
            </div>
        </aside>

        <!-- Main Column -->
        <div class="flex flex-1 flex-col lg:pl-[268px]">
            <!-- Top Navbar -->
            <header class="sticky top-0 z-20 flex h-16 items-center justify-between border-b border-slate-800/80 bg-[#040914]/85 px-4 backdrop-blur-xl sm:px-6 lg:px-8">
                <div class="flex items-center gap-3">
                    <button id="sidebar-toggle" type="button" class="rounded-lg border border-slate-700/70 bg-slate-900/70 p-2 text-slate-300 hover:border-cyan-400/50 hover:text-white lg:hidden" aria-label="Buka navigasi">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <div>
                        <p class="text-[11px] font-medium uppercase tracking-wider text-cyan-400/90">
                            @yield('breadcrumb', 'BLOCKCIPHER LAB')
                        </p>
                        <h1 class="text-sm font-bold text-white sm:text-base leading-tight">
                            @yield('page_title', 'Dashboard')
                        </h1>
                    </div>
                </div>

                <div class="flex items-center gap-2.5">
                    <span class="hidden items-center gap-1.5 rounded-full border border-slate-700/70 bg-slate-900/80 px-3 py-1 text-[11px] font-medium text-slate-300 md:inline-flex">
                        <span class="h-1.5 w-1.5 rounded-full bg-cyan-400"></span>
                        OpenSSL + phpseclib3
                    </span>
                    <a href="{{ route('compare') }}" class="inline-flex items-center gap-1.5 rounded-lg border border-cyan-500/35 bg-cyan-500/10 px-3 py-1.5 text-xs font-semibold text-cyan-200 transition hover:bg-cyan-500/20">
                        <x-icon name="chart" class="h-3.5 w-3.5" />
                        <span class="hidden sm:inline">Bandingkan</span>
                    </a>
                </div>
            </header>

            <!-- Content -->
            <main class="flex-1 px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
                <div class="mx-auto max-w-7xl animate-fade-in">
                    @yield('content')
                </div>
            </main>

            <!-- Footer -->
            <footer class="border-t border-slate-800/70 px-4 py-5 text-xs text-slate-500 sm:px-6 lg:px-8">
                <div class="mx-auto flex max-w-7xl flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                    <p>
                        <span class="font-semibold text-slate-300">BLOCKCIPHER LAB</span> —
                        “Explore, Encrypt, Decrypt, and Compare Block Cipher Algorithms.”
                    </p>
                    <p class="text-slate-500">
                        Platform Edukasi Kriptografi • Universitas Malikussaleh (JIKUM)
                    </p>
                </div>
            </footer>
        </div>
    </div>

    <!-- Custom Confirmation Modal -->
    <div id="confirm-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="confirm-modal-title">
        <div id="confirm-modal-backdrop" class="absolute inset-0 bg-slate-950/80 backdrop-blur-sm"></div>
        <div class="relative z-10 w-full max-w-md rounded-2xl border border-slate-700/80 bg-[#0b1529] p-6 shadow-2xl">
            <h3 id="confirm-modal-title" class="text-base font-bold text-white">Konfirmasi</h3>
            <p id="confirm-modal-message" class="mt-2 text-sm leading-relaxed text-slate-300"></p>
            <div class="mt-6 flex items-center justify-end gap-3">
                <button id="confirm-modal-cancel" type="button" class="btn-secondary text-sm">Batal</button>
                <button id="confirm-modal-ok" type="button" class="btn-danger text-sm">Ya, Hapus</button>
            </div>
        </div>
    </div>

    <!-- Toast Notification Stack -->
    <div id="toast-stack" class="pointer-events-none fixed bottom-5 right-5 z-50 flex w-full max-w-sm flex-col gap-2 px-4 sm:px-0"></div>
</body>
</html>
