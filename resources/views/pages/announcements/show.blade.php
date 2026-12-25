@extends('layouts.public')

@section('title', $announcement->title . ' — Pengumuman')

@section('content')
    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="grid gap-8 lg:grid-cols-12">
            <article class="lg:col-span-8 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-10">
                <nav class="text-xs font-semibold text-slate-500" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}" class="hover:text-medical-700">Beranda</a>
                    <span class="mx-2">/</span>
                    <a href="{{ route('announcements.index') }}" class="hover:text-medical-700">Pengumuman</a>
                </nav>

                <div class="mt-4 flex flex-wrap items-center gap-2 text-xs">
                    @if ($announcement->is_pinned)
                        <span class="rounded-full bg-medical-700 px-3 py-1 font-bold text-white">Pengumuman Penting</span>
                    @else
                        <span class="rounded-full bg-health-50 px-3 py-1 font-bold text-health-700">Informasi Resmi</span>
                    @endif
                    <span class="text-slate-500">{{ $announcement->published_at?->translatedFormat('d F Y') }}</span>
                </div>

                <h1 class="mt-4 text-2xl font-extrabold leading-tight text-slate-900 sm:text-3xl">{{ $announcement->title }}</h1>

                @if ($announcement->image_url)
                    <div class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-slate-50">
                        <img src="{{ $announcement->image_url }}" alt="{{ $announcement->title }}" class="w-full max-h-96 object-cover">
                    </div>
                @endif

                <div class="mt-6 space-y-4 text-sm sm:text-base leading-8 text-slate-700">
                    @foreach (preg_split('/\R{2,}/', trim($announcement->content)) as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>

                <div class="mt-8 border-t border-slate-100 pt-5">
                    <a href="{{ route('announcements.index') }}" class="text-sm font-bold text-medical-700 hover:underline">
                        ← Kembali ke Daftar Pengumuman
                    </a>
                </div>
            </article>

            <aside class="lg:col-span-4 space-y-4">
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="text-base font-bold text-slate-900">Pengumuman Lainnya</h2>
                    <ul class="mt-4 space-y-3">
                        @forelse ($latestAnnouncements as $other)
                            <li class="border-b border-slate-100 pb-3 last:border-0 last:pb-0">
                                <a href="{{ route('announcements.show', $other->slug) }}" class="block group">
                                    <p class="text-xs text-slate-500">{{ $other->published_at?->translatedFormat('d M Y') }}</p>
                                    <p class="mt-0.5 text-sm font-bold text-slate-800 group-hover:text-medical-700 transition">{{ $other->title }}</p>
                                </a>
                            </li>
                        @empty
                            <li class="text-sm text-slate-500">Belum ada pengumuman lain.</li>
                        @endforelse
                    </ul>
                </div>
            </aside>
        </div>
    </div>
@endsection
