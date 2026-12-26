<!DOCTYPE html>
<html lang="id">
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
<body class="bg-slate-50 text-slate-900 antialiased selection:bg-cyan-100 selection:text-cyan-900">
    <div class="flex min-h-screen">
        <!-- Mobile backdrop -->
        <div id="sidebar-backdrop" class="fixed inset-0 z-30 hidden bg-slate-950/50 backdrop-blur-sm lg:hidden"></div>

        <!-- Deep Navy Sidebar -->
        <aside id="lab-sidebar"
            class="fixed inset-y-0 left-0 z-40 flex w-[256px] -translate-x-full flex-col bg-[#0b162c] text-white transition-transform duration-300 lg:translate-x-0">
            <!-- Brand -->
            <div class="flex h-20 items-center justify-between px-6">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-cyan-400 to-sky-500 shadow-lg shadow-cyan-500/20">
                        <svg class="h-5 w-5 text-slate-950" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l8 4.5v9L12 21l-8-4.5v-9L12 3z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 12l8-4.5M12 12v9M12 12L4 7.5"/>
                        </svg>
                    </div>
                    <div class="leading-tight">
                        <div class="text-sm font-extrabold tracking-wide text-white">
                            BLOCKCIPHER <span class="text-cyan-400">LAB</span>
                        </div>
                        <div class="text-[10px] font-medium text-slate-400">
                            Simulasi Kriptografi
                        </div>
                    </div>
                </a>
                <button id="sidebar-close" type="button" class="rounded-lg p-1.5 text-slate-400 hover:bg-white/10 hover:text-white lg:hidden" aria-label="Tutup menu">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 space-y-1.5 overflow-y-auto px-4 py-4" aria-label="Menu Utama">
                <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <x-icon name="home" class="h-[18px] w-[18px] shrink-0" />
                    <span>Dashboard</span>
                </a>

                <div class="px-3 pb-1.5 pt-6 text-[10px] font-semibold uppercase tracking-widest text-slate-500">
                    Simulasi
                </div>

                <a href="{{ route('aes') }}" class="sidebar-link {{ request()->routeIs('aes') ? 'active' : '' }}">
                    <x-icon name="shield" class="h-[18px] w-[18px] shrink-0 text-emerald-400" />
                    <span class="flex-1">AES-128</span>
                </a>

                <a href="{{ route('des') }}" class="sidebar-link {{ request()->routeIs('des') ? 'active' : '' }}">
                    <x-icon name="lock" class="h-[18px] w-[18px] shrink-0 text-rose-400" />
                    <span class="flex-1">DES</span>
                </a>

                <a href="{{ route('triple-des') }}" class="sidebar-link {{ request()->routeIs('triple-des') ? 'active' : '' }}">
                    <x-icon name="layers" class="h-[18px] w-[18px] shrink-0 text-amber-400" />
                    <span class="flex-1">Triple DES</span>
                </a>

                <div class="px-3 pb-1.5 pt-6 text-[10px] font-semibold uppercase tracking-widest text-slate-500">
                    Eksplorasi
                </div>

                <a href="{{ route('compare') }}" class="sidebar-link {{ request()->routeIs('compare') ? 'active' : '' }}">
                    <x-icon name="chart" class="h-[18px] w-[18px] shrink-0 text-cyan-400" />
                    <span>Compare Algorithms</span>
                </a>

                <a href="{{ route('learn') }}" class="sidebar-link {{ request()->routeIs('learn') ? 'active' : '' }}">
                    <x-icon name="book" class="h-[18px] w-[18px] shrink-0" />
                    <span>Learn Block Cipher</span>
                </a>

                <a href="{{ route('research') }}" class="sidebar-link {{ request()->routeIs('research') ? 'active' : '' }}">
                    <x-icon name="academic" class="h-[18px] w-[18px] shrink-0" />
                    <span>About Research</span>
                </a>
            </nav>

            <!-- Quiet privacy badge -->
            <div class="px-5 py-5 border-t border-white/10">
                <div class="flex items-center gap-2 text-xs text-slate-300">
                    <span class="h-2 w-2 rounded-full bg-emerald-400 shrink-0"></span>
                    <span>Tanpa simpan data pengguna</span>
                </div>
            </div>
        </aside>

        <!-- Main Column -->
        <div class="flex flex-1 flex-col lg:pl-[256px]">
            <!-- Airy Top Navbar -->
            <header class="sticky top-0 z-20 flex h-16 items-center justify-between border-b border-slate-200/80 bg-white/90 px-5 backdrop-blur-md sm:px-8 lg:px-12">
                <div class="flex items-center gap-3">
                    <button id="sidebar-toggle" type="button" class="rounded-lg border border-slate-200 bg-white p-2 text-slate-600 hover:border-cyan-500 hover:text-cyan-700 lg:hidden" aria-label="Buka menu">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <h1 class="text-sm font-bold text-slate-800 sm:text-base">
                        @yield('page_title', 'Dashboard')
                    </h1>
                </div>

                <a href="{{ route('compare') }}" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-semibold text-slate-700 transition hover:border-cyan-500 hover:text-cyan-700">
                    <x-icon name="chart" class="h-3.5 w-3.5 text-cyan-600" />
                    <span>Bandingkan</span>
                </a>
            </header>

            <!-- Spacious Main Content -->
            <main class="flex-1 px-5 py-8 sm:px-8 sm:py-12 lg:px-12 lg:py-14">
                <div class="mx-auto max-w-5xl animate-fade-in">
                    @yield('content')
                </div>
            </main>

            <!-- Minimal Footer -->
            <footer class="border-t border-slate-200/70 px-5 py-6 text-xs text-slate-500 sm:px-8 lg:px-12">
                <div class="mx-auto flex max-w-5xl flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                    <p><span class="font-semibold text-slate-700">BLOCKCIPHER LAB</span> — Media Pembelajaran Kriptografi</p>
                    <p>Universitas Malikussaleh (JIKUM)</p>
                </div>
            </footer>
        </div>
    </div>

    <!-- Custom Confirmation Modal -->
    <div id="confirm-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="confirm-modal-title">
        <div id="confirm-modal-backdrop" class="absolute inset-0 bg-slate-900/45 backdrop-blur-sm"></div>
        <div class="relative z-10 w-full max-w-sm rounded-2xl border border-slate-200 bg-white p-6 shadow-2xl">
            <h3 id="confirm-modal-title" class="text-base font-bold text-slate-900">Konfirmasi</h3>
            <p id="confirm-modal-message" class="mt-2 text-sm leading-relaxed text-slate-600"></p>
            <div class="mt-6 flex items-center justify-end gap-3">
                <button id="confirm-modal-cancel" type="button" class="btn-secondary text-sm">Batal</button>
                <button id="confirm-modal-ok" type="button" class="btn-danger text-sm">Ya, Hapus</button>
            </div>
        </div>
    </div>

    <!-- Toast Notifications -->
    <div id="toast-stack" class="pointer-events-none fixed bottom-5 right-5 z-50 flex w-full max-w-sm flex-col gap-2 px-4 sm:px-0"></div>
</body>
</html>
