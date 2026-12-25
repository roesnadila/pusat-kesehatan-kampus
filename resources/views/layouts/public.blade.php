<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('site.name'))</title>
    <meta name="description" content="@yield('meta_description', config('site.description'))">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white text-slate-900 flex flex-col antialiased">
    @php
        $navItems = [
            ['label' => 'Beranda', 'route' => 'home', 'active' => request()->routeIs('home')],
            ['label' => 'Profil', 'route' => 'profile', 'active' => request()->routeIs('profile')],
            ['label' => 'Layanan', 'route' => 'services.index', 'active' => request()->routeIs('services.*')],
            ['label' => 'Artikel', 'route' => 'articles.index', 'active' => request()->routeIs('articles.*')],
            ['label' => 'Fasilitas', 'route' => 'facilities.index', 'active' => request()->routeIs('facilities.*')],
            ['label' => 'Pengumuman', 'route' => 'announcements.index', 'active' => request()->routeIs('announcements.*')],
            ['label' => 'Kontak', 'route' => 'contact', 'active' => request()->routeIs('contact')],
        ];
    @endphp

    {{-- Top Emergency Mini Bar --}}
    <div class="bg-medical-900 text-white text-xs">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-2 px-4 py-2 sm:px-6 lg:px-8">
            <div class="flex items-center gap-2 min-w-0">
                <span class="inline-block h-2 w-2 shrink-0 rounded-full bg-health-500 animate-gentle-ping"></span>
                <span class="truncate text-sky-100">Layanan Buka: Senin–Kamis 08.00–16.00 • Jumat 08.00–15.00 WITA</span>
            </div>
            <a href="tel:{{ preg_replace('/[^0-9+]/', '', config('site.emergency_phone')) }}" class="font-semibold text-emerald-300 hover:text-emerald-200 transition whitespace-nowrap">
                Darurat P3K: {{ config('site.emergency_phone') }}
            </a>
        </div>
    </div>

    {{-- Sticky Public Navbar --}}
    <header x-data="{ mobileOpen: false }" class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/95 backdrop-blur-md">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-3 px-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="shrink-0 focus:outline-none">
                <x-brand-logo />
            </a>

            <nav class="hidden lg:flex items-center gap-1" aria-label="Navigasi Utama">
                @foreach ($navItems as $item)
                    <a
                        href="{{ route($item['route']) }}"
                        class="rounded-lg px-3 py-2 text-sm font-semibold transition whitespace-nowrap {{ $item['active'] ? 'bg-medical-50 text-medical-700' : 'text-slate-600 hover:bg-slate-50 hover:text-medical-700' }}"
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="flex items-center gap-2">
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="hidden sm:inline-flex items-center gap-1.5 rounded-xl bg-health-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-health-700 transition whitespace-nowrap">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="3" width="7" height="7" rx="1"/>
                            <rect x="14" y="3" width="7" height="7" rx="1"/>
                            <rect x="14" y="14" width="7" height="7" rx="1"/>
                            <rect x="3" y="14" width="7" height="7" rx="1"/>
                        </svg>
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="hidden sm:inline-flex items-center gap-1.5 rounded-xl bg-medical-700 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-medical-600 transition whitespace-nowrap">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"/>
                        </svg>
                        Login Admin
                    </a>
                @endauth

                <button
                    type="button"
                    @click="mobileOpen = !mobileOpen"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50 lg:hidden cursor-pointer"
                    :aria-expanded="mobileOpen.toString()"
                    aria-label="Toggle Menu"
                >
                    <svg x-show="!mobileOpen" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg x-show="mobileOpen" x-cloak class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile Menu --}}
        <div
            x-show="mobileOpen"
            x-cloak
            x-transition
            class="border-t border-slate-200 bg-white lg:hidden"
        >
            <nav class="mx-auto max-w-7xl space-y-1 px-4 py-3 sm:px-6" aria-label="Navigasi Mobile">
                @foreach ($navItems as $item)
                    <a
                        href="{{ route($item['route']) }}"
                        class="block rounded-xl px-3.5 py-2.5 text-sm font-semibold transition {{ $item['active'] ? 'bg-medical-50 text-medical-700' : 'text-slate-700 hover:bg-slate-50' }}"
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach
                <div class="pt-2 border-t border-slate-100 mt-2">
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="flex w-full items-center justify-center rounded-xl bg-health-600 px-4 py-2.5 text-sm font-semibold text-white">
                            Buka Dashboard Admin
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="flex w-full items-center justify-center rounded-xl bg-medical-700 px-4 py-2.5 text-sm font-semibold text-white">
                            Login Admin
                        </a>
                    @endauth
                </div>
            </nav>
        </div>
    </header>

    {{-- Flash Message --}}
    @if (session('success'))
        <div class="mx-auto w-full max-w-7xl px-4 pt-4 sm:px-6 lg:px-8">
            <div x-data="{ show: true }" x-show="show" class="flex items-center justify-between gap-3 rounded-xl bg-health-50 px-4 py-3 text-sm font-medium text-health-700 ring-1 ring-health-600/20">
                <span>{{ session('success') }}</span>
                <button type="button" @click="show = false" class="text-health-700 hover:text-health-900 cursor-pointer" aria-label="Tutup">×</button>
            </div>
        </div>
    @endif

    <main class="flex-1 w-full">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="mt-16 bg-medical-900 text-slate-200">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-4">
                <div class="space-y-4">
                    <x-brand-logo :light="true" />
                    <p class="text-sm leading-relaxed text-sky-100/80">
                        Layanan kesehatan resmi kampus bagi mahasiswa dan civitas akademika dengan pelayanan poli umum, gigi, konseling mental, P3K, serta edukasi kesehatan terpercaya.
                    </p>
                </div>

                <div>
                    <h3 class="text-sm font-bold uppercase tracking-wider text-white">Navigasi Cepat</h3>
                    <ul class="mt-4 space-y-2.5 text-sm">
                        @foreach ($navItems as $item)
                            <li>
                                <a href="{{ route($item['route']) }}" class="text-sky-100/80 hover:text-white transition">
                                    {{ $item['label'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div>
                    <h3 class="text-sm font-bold uppercase tracking-wider text-white">Kontak Layanan</h3>
                    <ul class="mt-4 space-y-3 text-sm text-sky-100/85">
                        <li class="flex items-start gap-2.5">
                            <svg class="h-4 w-4 mt-1 shrink-0 text-emerald-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-6-5.686-6-10a6 6 0 1112 0c0 4.314-6 10-6 10z"/>
                                <circle cx="12" cy="11" r="2"/>
                            </svg>
                            <span>{{ config('site.address') }}, {{ config('site.city') }}</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <svg class="h-4 w-4 shrink-0 text-emerald-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/>
                            </svg>
                            <span>{{ config('site.phone') }} (Darurat: {{ config('site.emergency_phone') }})</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <svg class="h-4 w-4 shrink-0 text-emerald-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                            </svg>
                            <span class="break-all">{{ config('site.email') }}</span>
                        </li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-sm font-bold uppercase tracking-wider text-white">Jam Operasional</h3>
                    <ul class="mt-4 space-y-2 text-sm">
                        @foreach (config('site.hours', []) as $row)
                            <li class="flex items-start justify-between gap-2 border-b border-white/10 pb-2">
                                <span class="text-sky-100/80">{{ $row['day'] }}</span>
                                <span class="font-semibold text-white text-right">{{ $row['time'] }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="mt-10 flex flex-col items-center justify-between gap-3 border-t border-white/15 pt-6 text-xs text-sky-200/80 sm:flex-row">
                <p>© {{ date('Y') }} Portal Pusat Kesehatan Kampus. Hak Cipta Dilindungi.</p>
                <p>Project 32 — Layanan &amp; Edukasi Kesehatan Civitas Akademika</p>
            </div>
        </div>
    </footer>
</body>
</html>
