@extends('layouts.admin')

@section('title', 'Dashboard Statistik')
@section('page_title', 'Dashboard Statistik')

@section('content')
    @php
        $totalServices = max($stats['services_total'], 1);
        $activePct = (int) round(($stats['services_active'] / $totalServices) * 100);
        $inactivePct = 100 - $activePct;
        $maxCategory = max((int) ($categoryBreakdown->max('total') ?? 1), 1);
    @endphp

    <div class="space-y-6">
        {{-- 4 Stat Cards --}}
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between gap-3">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Total Jadwal Layanan</span>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-medical-50 text-medical-700">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </span>
                </div>
                <p class="mt-3 text-3xl font-extrabold text-slate-900">{{ $stats['services_total'] }}</p>
                <p class="mt-1 text-xs font-medium text-health-700">{{ $stats['services_active'] }} layanan aktif</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between gap-3">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Artikel Terbit</span>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-health-50 text-health-700">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12"/></svg>
                    </span>
                </div>
                <p class="mt-3 text-3xl font-extrabold text-slate-900">{{ $stats['articles_published'] }}</p>
                <p class="mt-1 text-xs font-medium text-slate-500">dari total {{ $stats['articles_total'] }} artikel ({{ $stats['articles_draft'] }} draft)</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between gap-3">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Pengumuman Aktif</span>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-sky-50 text-sky-700">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 110-9h.75c.704 0 1.402-.03 2.09-.09"/></svg>
                    </span>
                </div>
                <p class="mt-3 text-3xl font-extrabold text-slate-900">{{ $stats['announcements_published'] }}</p>
                <p class="mt-1 text-xs font-medium text-slate-500">{{ $stats['facilities_total'] }} fasilitas terdaftar</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between gap-3">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Total Pengguna</span>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0z"/></svg>
                    </span>
                </div>
                <p class="mt-3 text-3xl font-extrabold text-slate-900">{{ $stats['users_total'] }}</p>
                <p class="mt-1 text-xs font-medium text-slate-500">{{ auth()->user()?->isAdmin() ? 'Dikelola oleh Admin' : 'Akses manajemen khusus Admin' }}</p>
            </div>
        </div>

        {{-- Revisi 2: 2 Summary Panels --}}
        <div class="grid gap-6 lg:grid-cols-2">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm space-y-4">
                <h2 class="text-base font-bold text-slate-900">Status Layanan Aktif vs Tidak Aktif</h2>
                <div class="space-y-3">
                    <div>
                        <div class="flex items-center justify-between text-xs font-semibold mb-1">
                            <span class="text-health-700">Layanan Aktif</span>
                            <span class="text-slate-700">{{ $stats['services_active'] }} ({{ $activePct }}%)</span>
                        </div>
                        <div class="h-3 w-full rounded-full bg-slate-100 overflow-hidden">
                            <div class="h-full rounded-full bg-health-500" style="width: {{ $activePct }}%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex items-center justify-between text-xs font-semibold mb-1">
                            <span class="text-rose-700">Tidak Aktif</span>
                            <span class="text-slate-700">{{ $stats['services_inactive'] }} ({{ $inactivePct }}%)</span>
                        </div>
                        <div class="h-3 w-full rounded-full bg-slate-100 overflow-hidden">
                            <div class="h-full rounded-full bg-rose-400" style="width: {{ $inactivePct }}%"></div>
                        </div>
                    </div>
                </div>
                <p class="text-xs text-slate-500 pt-2 border-t border-slate-100">
                    Pastikan status layanan selalu mutakhir agar mahasiswa menerima jadwal praktik yang akurat.
                </p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm flex flex-col justify-between gap-4">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Artikel Berdasarkan Kategori</h2>
                    <div class="mt-4 space-y-3">
                        @forelse ($categoryBreakdown as $row)
                            @php $pct = (int) round(($row->total / $maxCategory) * 100); @endphp
                            <div>
                                <div class="flex items-center justify-between text-xs font-semibold mb-1">
                                    <span class="text-slate-700">{{ $row->category }}</span>
                                    <span class="text-medical-700">{{ $row->total }}</span>
                                </div>
                                <div class="h-2.5 w-full rounded-full bg-slate-100 overflow-hidden">
                                    <div class="h-full rounded-full bg-medical-600" style="width: {{ $pct }}%"></div>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-slate-500">Belum ada data artikel.</p>
                        @endforelse
                    </div>
                </div>

                {{-- Revisi 2: Mini Terbit vs Draft Summary --}}
                <div class="flex flex-wrap items-center gap-3 border-t border-slate-100 pt-3 text-xs font-semibold">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-health-50 px-3 py-1 text-health-700">
                        <span class="h-2 w-2 rounded-full bg-health-500"></span>
                        Terbit: {{ $stats['articles_published'] }}
                    </span>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1 text-amber-700">
                        <span class="h-2 w-2 rounded-full bg-amber-500"></span>
                        Draft: {{ $stats['articles_draft'] }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Latest Services Table --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-6 py-4">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Jadwal Layanan Terbaru</h2>
                    <p class="text-xs text-slate-500">Modul khusus Project 32 — <code>health_services</code></p>
                </div>
                <a href="{{ route('admin.services.create') }}" class="inline-flex items-center gap-1.5 rounded-xl bg-medical-700 px-4 py-2 text-xs font-bold text-white shadow-sm hover:bg-medical-600 transition">
                    + Tambah Layanan
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-medical-50 text-xs font-bold uppercase tracking-wider text-medical-900">
                        <tr>
                            <th class="px-5 py-3">Layanan</th>
                            <th class="px-5 py-3">Petugas</th>
                            <th class="px-5 py-3">Hari &amp; Jam</th>
                            <th class="px-5 py-3">Lokasi</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3">Terakhir Diperbarui</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($latestServices as $service)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3.5 font-bold text-slate-900">{{ $service->name }}</td>
                                <td class="px-5 py-3.5 text-slate-700">{{ $service->staff_name }}</td>
                                <td class="px-5 py-3.5 whitespace-nowrap text-slate-600">
                                    <p class="font-medium text-slate-800">{{ $service->service_day }}</p>
                                    <p class="text-xs">{{ $service->time_range }}</p>
                                </td>
                                <td class="px-5 py-3.5 text-slate-600">{{ $service->location }}</td>
                                <td class="px-5 py-3.5"><x-status-badge :status="$service->status" :pulse="$service->isActive()" /></td>
                                <td class="px-5 py-3.5 text-xs text-slate-500 whitespace-nowrap">{{ $service->updated_at?->diffForHumans() }}</td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                    <a href="{{ route('admin.services.edit', $service) }}" class="inline-flex rounded-lg bg-medical-50 px-2.5 py-1.5 text-xs font-semibold text-medical-700 hover:bg-medical-100 transition mr-1">Edit</a>
                                    <x-confirm-delete :action="route('admin.services.destroy', $service)" title="Hapus Jadwal Layanan" message="Yakin ingin menghapus layanan '{{ $service->name }}'?" />
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-5 py-8 text-center text-slate-500">Belum ada data jadwal layanan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Latest Articles List --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-6 py-4">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Artikel Kesehatan Terbaru</h2>
                    <p class="text-xs text-slate-500">Edukasi kesehatan — <code>health_articles</code></p>
                </div>
                <a href="{{ route('admin.articles.create') }}" class="inline-flex items-center gap-1.5 rounded-xl bg-health-600 px-4 py-2 text-xs font-bold text-white shadow-sm hover:bg-health-700 transition">
                    + Tulis Artikel
                </a>
            </div>
            <ul class="divide-y divide-slate-100">
                @forelse ($latestArticles as $article)
                    <li class="flex flex-col gap-3 px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-center gap-3.5 min-w-0">
                            <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="h-12 w-16 shrink-0 rounded-lg object-cover bg-slate-100 ring-1 ring-slate-200">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-bold text-slate-900">{{ $article->title }}</p>
                                <p class="text-xs text-slate-500 mt-0.5">{{ $article->category }} • {{ $article->published_at?->translatedFormat('d M Y') ?? 'Belum terbit' }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <x-status-badge :status="$article->status" />
                            <a href="{{ route('admin.articles.edit', $article) }}" class="rounded-lg bg-medical-50 px-3 py-1.5 text-xs font-semibold text-medical-700 hover:bg-medical-100">Edit</a>
                        </div>
                    </li>
                @empty
                    <li class="px-6 py-8 text-center text-sm text-slate-500">Belum ada artikel kesehatan.</li>
                @endforelse
            </ul>
        </div>
    </div>
@endsection
