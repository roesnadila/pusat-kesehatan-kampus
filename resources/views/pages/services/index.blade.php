@extends('layouts.public')

@section('title', 'Jadwal & Layanan Kesehatan — Portal Pusat Kesehatan Kampus')

@section('content')
    <section class="bg-gradient-to-br from-medical-50 via-white to-health-50 border-b border-slate-200/70">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <nav class="text-xs font-semibold text-slate-500" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-medical-700">Beranda</a>
                <span class="mx-2">/</span>
                <span class="text-medical-700">Layanan Kesehatan</span>
            </nav>
            <h1 class="mt-3 text-3xl font-extrabold text-slate-900 sm:text-4xl">Jadwal &amp; Layanan Kesehatan</h1>
            <p class="mt-3 max-w-2xl text-base text-slate-600">
                Informasi resmi jenis layanan, nama dokter atau petugas kesehatan, hari dan jam pelayanan, lokasi ruangan, serta status keaktifan terbaru.
            </p>

            {{-- 3 Quick Stat Cards --}}
            <div class="mt-8 grid gap-4 sm:grid-cols-3">
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm flex items-center gap-4">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-medical-50 text-medical-700">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </span>
                    <div>
                        <p class="text-2xl font-extrabold text-slate-900">{{ $stats['total'] }}</p>
                        <p class="text-xs font-semibold text-slate-600">Total Jenis Layanan</p>
                    </div>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm flex items-center gap-4">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-health-50 text-health-700">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </span>
                    <div>
                        <p class="text-2xl font-extrabold text-health-700">{{ $stats['active'] }}</p>
                        <p class="text-xs font-semibold text-slate-600">Layanan Aktif</p>
                    </div>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm flex items-center gap-4">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-sky-50 text-sky-700">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0z"/></svg>
                    </span>
                    <div>
                        <p class="text-2xl font-extrabold text-slate-900">{{ $stats['staff'] }}</p>
                        <p class="text-xs font-semibold text-slate-600">Tenaga Kesehatan</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 space-y-6">
        {{-- Search & Filter Card (with Revisi 1 Quick Day Pills) --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm space-y-4">
            <form method="GET" action="{{ route('services.index') }}" class="grid gap-3 md:grid-cols-12">
                <div class="md:col-span-5">
                    <label for="q" class="sr-only">Cari layanan atau dokter</label>
                    <input
                        id="q"
                        type="search"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Cari nama layanan, dokter, atau lokasi..."
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm focus:border-medical-600 focus:outline-none focus:ring-2 focus:ring-medical-600/20"
                    >
                </div>
                <div class="md:col-span-3">
                    <label for="hari" class="sr-only">Hari pelayanan</label>
                    <select id="hari" name="hari" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-medical-600 focus:outline-none focus:ring-2 focus:ring-medical-600/20">
                        <option value="">Semua Hari</option>
                        @foreach ($days as $dayOption)
                            <option value="{{ $dayOption }}" @selected(strcasecmp($day, $dayOption) === 0)>{{ $dayOption }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label for="status" class="sr-only">Status layanan</label>
                    <select id="status" name="status" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-medical-600 focus:outline-none focus:ring-2 focus:ring-medical-600/20">
                        <option value="">Semua Status</option>
                        <option value="active" @selected($status === 'active')>Aktif</option>
                        <option value="inactive" @selected($status === 'inactive')>Tidak Aktif</option>
                    </select>
                </div>
                <div class="flex items-center gap-2 md:col-span-2">
                    <button type="submit" class="flex-1 rounded-xl bg-medical-700 px-4 py-2.5 text-sm font-bold text-white hover:bg-medical-600 transition cursor-pointer">
                        Filter
                    </button>
                    <a href="{{ route('services.index') }}" class="text-xs font-semibold text-slate-600 hover:text-medical-700 px-2">Reset</a>
                </div>
            </form>

            {{-- Revisi 1: Quick Day Filter Pills --}}
            <div class="flex flex-wrap items-center gap-2 border-t border-slate-100 pt-4">
                <a
                    href="{{ route('services.index', array_filter(['q' => $search, 'status' => $status])) }}"
                    class="rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ $day === '' ? 'bg-medical-700 text-white shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}"
                >
                    Semua Hari
                </a>
                @foreach ($days as $dayOption)
                    <a
                        href="{{ route('services.index', array_filter(['q' => $search, 'hari' => $dayOption, 'status' => $status])) }}"
                        class="rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ strcasecmp($day, $dayOption) === 0 ? 'bg-medical-700 text-white shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}"
                    >
                        {{ $dayOption }}
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Desktop Table (Revisi 1 high-contrast header #F0F9FF / #0C4A6E) --}}
        <div class="hidden overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm md:block">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-medical-50 text-xs font-bold uppercase tracking-wider text-medical-900 border-b border-medical-100">
                        <tr>
                            <th class="px-5 py-4">Layanan</th>
                            <th class="px-5 py-4">Petugas / Tenaga Kesehatan</th>
                            <th class="px-5 py-4">Hari &amp; Jam</th>
                            <th class="px-5 py-4">Lokasi Ruangan</th>
                            <th class="px-5 py-4">Status</th>
                            <th class="px-5 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($services as $service)
                            <tr class="hover:bg-slate-50/70 transition align-top">
                                <td class="px-5 py-4 max-w-xs">
                                    <p class="font-bold text-slate-900">{{ $service->name }}</p>
                                    <p class="mt-1 line-clamp-2 text-xs text-slate-600">{{ $service->description }}</p>
                                </td>
                                <td class="px-5 py-4">
                                    <p class="font-semibold text-slate-800">{{ $service->staff_name }}</p>
                                    @if ($service->staff_role)
                                        <p class="text-xs text-slate-500 mt-0.5">{{ $service->staff_role }}</p>
                                    @endif
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <p class="font-semibold text-slate-800">{{ $service->service_day }}</p>
                                    <p class="text-xs text-slate-500 mt-0.5">{{ $service->time_range }}</p>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex items-start gap-1.5">
                                        <svg class="h-4 w-4 shrink-0 text-medical-700 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-6-5.686-6-10a6 6 0 1112 0c0 4.314-6 10-6 10z"/>
                                            <circle cx="12" cy="11" r="2"/>
                                        </svg>
                                        <div>
                                            <p class="font-medium text-slate-800">{{ $service->location }}</p>
                                            @if ($service->extension)
                                                <p class="text-[11px] text-slate-500">{{ $service->extension }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4">
                                    <x-status-badge :status="$service->status" :pulse="$service->isActive()" />
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <a href="{{ route('services.show', $service->slug) }}" class="inline-flex items-center rounded-lg border border-medical-200 bg-white px-3.5 py-1.5 text-xs font-bold text-medical-700 hover:bg-medical-50 transition">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-12 text-center text-slate-500">
                                    Tidak ditemukan jadwal layanan yang sesuai dengan pencarian atau filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Mobile Cards --}}
        <div class="grid gap-4 md:hidden">
            @forelse ($services as $service)
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm space-y-2.5">
                    <div class="flex items-start justify-between gap-2">
                        <h2 class="text-base font-bold text-slate-900">{{ $service->name }}</h2>
                        <x-status-badge :status="$service->status" :pulse="$service->isActive()" />
                    </div>
                    <p class="text-xs text-slate-600 line-clamp-2">{{ $service->description }}</p>
                    <div class="space-y-1 text-xs text-slate-700 pt-1 border-t border-slate-100">
                        <p><strong class="text-slate-900">Petugas:</strong> {{ $service->staff_name }}</p>
                        <p><strong class="text-slate-900">Jadwal:</strong> {{ $service->service_day }} ({{ $service->time_range }})</p>
                        <p><strong class="text-slate-900">Lokasi:</strong> {{ $service->location }} {{ $service->extension ? '• '.$service->extension : '' }}</p>
                    </div>
                    <a href="{{ route('services.show', $service->slug) }}" class="inline-flex w-full items-center justify-center rounded-xl border border-medical-200 bg-medical-50 px-3 py-2 text-xs font-bold text-medical-700">
                        Lihat Detail Layanan
                    </a>
                </div>
            @empty
                <div class="rounded-2xl border border-slate-200 bg-white p-8 text-center text-sm text-slate-500">
                    Tidak ditemukan jadwal layanan yang sesuai filter.
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        <div class="pt-2">
            {{ $services->links() }}
        </div>

        {{-- Emergency Banner --}}
        <div class="rounded-2xl border border-health-200 bg-gradient-to-r from-medical-50 to-health-50 p-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-base font-bold text-slate-900">Layanan Darurat P3K Kampus</h2>
                <p class="mt-1 text-sm text-slate-600">
                    Untuk kondisi darurat medis di area kampus, segera hubungi <strong>{{ config('site.emergency_phone') }}</strong> atau menuju Ruang Tindakan &amp; P3K (Lantai 1).
                </p>
            </div>
            <a href="{{ route('contact') }}" class="shrink-0 rounded-xl bg-health-600 px-5 py-2.5 text-sm font-bold text-white hover:bg-health-700 transition">
                Info Kontak
            </a>
        </div>
    </div>
@endsection
