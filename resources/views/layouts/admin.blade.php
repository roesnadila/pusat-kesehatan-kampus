<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Admin') — Portal Pusat Kesehatan Kampus</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased" x-data="{ sidebarOpen: false }">
    @php
        $user = auth()->user();
        $isAdmin = $user && $user->isAdmin();
    @endphp

    <div class="flex min-h-screen w-full overflow-x-clip">
        {{-- Mobile Sidebar Backdrop --}}
        <div
            x-show="sidebarOpen"
            x-cloak
            x-transition.opacity
            @click="sidebarOpen = false"
            class="fixed inset-0 z-40 bg-slate-900/50 backdrop-blur-xs lg:hidden"
        ></div>

        {{-- Sidebar --}}
        <aside
            class="fixed inset-y-0 left-0 z-50 flex w-72 shrink-0 flex-col bg-medical-900 text-white transition-transform duration-200 lg:static lg:translate-x-0"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        >
            <div class="flex items-center justify-between gap-2 border-b border-white/10 px-5 py-4">
                <a href="{{ route('admin.dashboard') }}">
                    <x-brand-logo :light="true" :compact="true" />
                </a>
                <button type="button" @click="sidebarOpen = false" class="rounded-lg p-1 text-sky-200 hover:bg-white/10 lg:hidden cursor-pointer" aria-label="Tutup sidebar">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <div class="px-5 py-3 border-b border-white/10 flex items-center justify-between gap-2">
                <span class="text-xs font-medium text-sky-200 truncate">{{ $user?->name }}</span>
                <span class="rounded-full px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider {{ $isAdmin ? 'bg-health-500/20 text-emerald-200 ring-1 ring-emerald-400/40' : 'bg-sky-500/20 text-sky-200 ring-1 ring-sky-400/40' }}">
                    {{ $user?->roleLabel() }}
                </span>
            </div>

            <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-6 text-sm" aria-label="Menu Dashboard">
                <div>
                    <p class="px-3 mb-2 text-[11px] font-bold uppercase tracking-wider text-sky-300/75">Utama</p>
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-semibold transition {{ request()->routeIs('admin.dashboard') ? 'bg-medical-600 text-white shadow-sm' : 'text-sky-100 hover:bg-white/10' }}">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/></svg>
                        Dashboard
                    </a>
                </div>

                <div class="space-y-1">
                    <p class="px-3 mb-2 text-[11px] font-bold uppercase tracking-wider text-sky-300/75">Konten &amp; Modul</p>
                    <a href="{{ route('admin.services.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-semibold transition {{ request()->routeIs('admin.services.*') ? 'bg-medical-600 text-white shadow-sm' : 'text-sky-100 hover:bg-white/10' }}">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Jadwal Layanan
                    </a>
                    <a href="{{ route('admin.articles.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-semibold transition {{ request()->routeIs('admin.articles.*') ? 'bg-medical-600 text-white shadow-sm' : 'text-sky-100 hover:bg-white/10' }}">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                        Artikel Kesehatan
                    </a>
                    <a href="{{ route('admin.announcements.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-semibold transition {{ request()->routeIs('admin.announcements.*') ? 'bg-medical-600 text-white shadow-sm' : 'text-sky-100 hover:bg-white/10' }}">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 110-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 01-1.44-4.282m3.102.069a18.03 18.03 0 01-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 018.835 2.535M10.34 6.66a23.847 23.847 0 008.835-2.535"/></svg>
                        Pengumuman
                    </a>
                    <a href="{{ route('admin.facilities.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-semibold transition {{ request()->routeIs('admin.facilities.*') ? 'bg-medical-600 text-white shadow-sm' : 'text-sky-100 hover:bg-white/10' }}">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21"/></svg>
                        Fasilitas
                    </a>
                </div>

                @if ($isAdmin)
                    <div class="space-y-1">
                        <p class="px-3 mb-2 text-[11px] font-bold uppercase tracking-wider text-sky-300/75">Sistem</p>
                        <a href="{{ route('admin.hero-slides.index') }}" class="flex items-center justify-between gap-2 rounded-xl px-3 py-2.5 font-semibold transition {{ request()->routeIs('admin.hero-slides.*') ? 'bg-medical-600 text-white shadow-sm' : 'text-sky-100 hover:bg-white/10' }}">
                            <span class="flex items-center gap-3">
                                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="2"/><path stroke-linecap="round" d="M7 15l3-3 3 3 4-4"/></svg>
                                Hero Slide
                            </span>
                            <span class="rounded bg-emerald-500/20 px-1.5 py-0.5 text-[10px] font-bold uppercase text-emerald-200">Admin</span>
                        </a>
                        <a href="{{ route('admin.media.index') }}" class="flex items-center justify-between gap-2 rounded-xl px-3 py-2.5 font-semibold transition {{ request()->routeIs('admin.media.*') ? 'bg-medical-600 text-white shadow-sm' : 'text-sky-100 hover:bg-white/10' }}">
                            <span class="flex items-center gap-3">
                                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 19.5h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5z"/></svg>
                                Manajemen Gambar
                            </span>
                            <span class="rounded bg-emerald-500/20 px-1.5 py-0.5 text-[10px] font-bold uppercase text-emerald-200">Admin</span>
                        </a>
                        <a href="{{ route('admin.users.index') }}" class="flex items-center justify-between gap-2 rounded-xl px-3 py-2.5 font-semibold transition {{ request()->routeIs('admin.users.*') ? 'bg-medical-600 text-white shadow-sm' : 'text-sky-100 hover:bg-white/10' }}">
                            <span class="flex items-center gap-3">
                                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
                                Manajemen Pengguna
                            </span>
                            <span class="rounded bg-emerald-500/20 px-1.5 py-0.5 text-[10px] font-bold uppercase text-emerald-200">Admin</span>
                        </a>
                    </div>
                @endif

                <div class="space-y-1 border-t border-white/10 pt-4">
                    <p class="px-3 mb-2 text-[11px] font-bold uppercase tracking-wider text-sky-300/75">Akun</p>
                    <a href="{{ route('admin.profile.edit') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-semibold transition {{ request()->routeIs('admin.profile.*') ? 'bg-medical-600 text-white shadow-sm' : 'text-sky-100 hover:bg-white/10' }}">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0012 15.75a7.488 7.488 0 00-5.982 2.975m11.963 0a9 9 0 10-11.963 0m11.963 0A8.966 8.966 0 0112 21a8.966 8.966 0 01-5.982-2.275M15 9.75a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        Profil Saya
                    </a>
                    <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-semibold text-sky-100 hover:bg-white/10 transition">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
                        Lihat Website
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 font-semibold text-rose-200 hover:bg-rose-500/20 hover:text-white transition cursor-pointer">
                            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75"/></svg>
                            Logout
                        </button>
                    </form>
                </div>
            </nav>
        </aside>

        {{-- Content Column --}}
        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-30 flex h-16 items-center justify-between gap-4 border-b border-slate-200 bg-white px-4 sm:px-6 lg:px-8">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" @click="sidebarOpen = true" class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50 lg:hidden cursor-pointer" aria-label="Buka menu">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <h1 class="truncate text-lg font-bold text-slate-900 sm:text-xl">@yield('page_title', 'Dashboard')</h1>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    <a href="{{ route('home') }}" class="hidden sm:inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                        Lihat Website
                    </a>
                    <a href="{{ route('admin.profile.edit') }}" class="flex items-center gap-2.5 rounded-xl px-2 py-1 hover:bg-slate-50 transition">
                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-gradient-to-br from-medical-700 to-health-600 text-xs font-bold text-white">
                            {{ strtoupper(substr($user?->name ?? 'A', 0, 2)) }}
                        </span>
                        <span class="hidden md:flex flex-col text-left leading-tight">
                            <span class="text-xs font-bold text-slate-900 max-w-40 truncate">{{ $user?->name }}</span>
                            <span class="text-[11px] font-medium text-slate-500">{{ $user?->roleLabel() }}</span>
                        </span>
                    </a>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-full overflow-x-clip">
                @if (session('success'))
                    <div x-data="{ show: true }" x-show="show" class="mb-5 flex items-center justify-between gap-3 rounded-xl bg-health-50 px-4 py-3 text-sm font-medium text-health-700 ring-1 ring-health-600/20">
                        <span>{{ session('success') }}</span>
                        <button type="button" @click="show = false" class="font-bold text-health-700 cursor-pointer" aria-label="Tutup">×</button>
                    </div>
                @endif

                @if (session('error'))
                    <div x-data="{ show: true }" x-show="show" class="mb-5 flex items-center justify-between gap-3 rounded-xl bg-rose-50 px-4 py-3 text-sm font-medium text-rose-700 ring-1 ring-rose-600/20">
                        <span>{{ session('error') }}</span>
                        <button type="button" @click="show = false" class="font-bold text-rose-700 cursor-pointer" aria-label="Tutup">×</button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
