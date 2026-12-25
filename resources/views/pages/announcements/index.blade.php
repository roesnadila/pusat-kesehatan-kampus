@extends('layouts.public')

@section('title', 'Pengumuman — Portal Pusat Kesehatan Kampus')

@section('content')
    <section class="bg-gradient-to-br from-medical-50 via-white to-health-50 border-b border-slate-200/70">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <nav class="text-xs font-semibold text-slate-500" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-medical-700">Beranda</a>
                <span class="mx-2">/</span>
                <span class="text-medical-700">Pengumuman</span>
            </nav>
            <h1 class="mt-3 text-3xl font-extrabold text-slate-900 sm:text-4xl">Pengumuman Resmi</h1>
            <p class="mt-3 max-w-2xl text-base text-slate-600">
                Informasi terbaru terkait perubahan jadwal pelayanan, kegiatan skrining kesehatan, vaksinasi, dan layanan kampus.
            </p>
        </div>
    </section>

    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 space-y-6">
        <form method="GET" action="{{ route('announcements.index') }}" class="flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:flex-row">
            <input
                type="search"
                name="q"
                value="{{ $search }}"
                placeholder="Cari pengumuman..."
                class="flex-1 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm focus:border-medical-600 focus:outline-none focus:ring-2 focus:ring-medical-600/20"
            >
            <div class="flex items-center gap-2">
                <button type="submit" class="rounded-xl bg-medical-700 px-5 py-2.5 text-sm font-bold text-white hover:bg-medical-600 transition cursor-pointer">
                    Cari
                </button>
                @if ($search !== '')
                    <a href="{{ route('announcements.index') }}" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">Reset</a>
                @endif
            </div>
        </form>

        <div class="space-y-4">
            @forelse ($announcements as $item)
                <a href="{{ route('announcements.show', $item->slug) }}" class="group block rounded-2xl border {{ $item->is_pinned ? 'border-medical-200 bg-medical-50/40' : 'border-slate-200 bg-white' }} p-6 shadow-sm transition hover:border-medical-300 hover:shadow-md">
                    <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                        <div class="flex items-center gap-2">
                            @if ($item->is_pinned)
                                <span class="rounded-full bg-medical-700 px-2.5 py-0.5 font-bold text-white">Penting</span>
                            @else
                                <span class="rounded-full bg-health-50 px-2.5 py-0.5 font-bold text-health-700">Informasi</span>
                            @endif
                            <span class="text-slate-500">{{ $item->published_at?->translatedFormat('d F Y') }}</span>
                        </div>
                        <span class="font-bold text-medical-700 group-hover:underline">Baca selengkapnya →</span>
                    </div>
                    <h2 class="mt-3 text-xl font-bold text-slate-900 group-hover:text-medical-700 transition">{{ $item->title }}</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $item->summary ?: Str::limit(strip_tags($item->content), 180) }}</p>
                </a>
            @empty
                <div class="rounded-2xl border border-slate-200 bg-white p-12 text-center text-slate-500">
                    Tidak ada pengumuman yang ditemukan.
                </div>
            @endforelse
        </div>

        <div>
            {{ $announcements->links() }}
        </div>
    </div>
@endsection
