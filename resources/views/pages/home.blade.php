@extends('layouts.public')

@section('title', 'Beranda — Portal Pusat Kesehatan Kampus')

@section('content')
    {{-- 1. HERO SECTION (Alpine.js Slider from hero_slides) --}}
    @php
        $heroData = $slides->isNotEmpty()
            ? $slides->map(fn ($slide) => [
                'title' => $slide->title,
                'subtitle' => $slide->subtitle,
                'image' => $slide->image_url,
                'cta_label' => $slide->cta_label ?: 'Lihat Jadwal Layanan',
                'cta_url' => $slide->cta_url ?: route('services.index'),
            ])->values()
            : collect([[
                'title' => config('site.tagline'),
                'subtitle' => config('site.description'),
                'image' => asset('images/hero-klinik.jpg'),
                'cta_label' => 'Lihat Jadwal Layanan',
                'cta_url' => route('services.index'),
            ]]);
    @endphp

    <section
        class="relative overflow-hidden bg-gradient-to-br from-medical-50 via-white to-health-50 border-b border-slate-100"
        x-data="{
            current: 0,
            slides: @js($heroData),
            timer: null,
            start() {
                if (this.slides.length > 1) {
                    this.timer = setInterval(() => this.next(), 6500);
                }
            },
            next() { this.current = (this.current + 1) % this.slides.length; },
            prev() { this.current = (this.current - 1 + this.slides.length) % this.slides.length; },
            go(i) { this.current = i; }
        }"
        x-init="start()"
    >
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8 lg:py-20">
            <div class="grid items-center gap-10 lg:grid-cols-12">
                <div class="lg:col-span-6 space-y-6">
                    <span class="inline-flex items-center gap-2 rounded-full bg-health-50 px-3.5 py-1.5 text-xs font-bold text-health-700 ring-1 ring-health-600/20">
                        <span class="h-2 w-2 rounded-full bg-health-500 animate-gentle-ping"></span>
                        Buka Hari Ini • 08.00 – 16.00 WITA
                    </span>

                    <div class="min-h-[140px] sm:min-h-[160px]">
                        <template x-for="(slide, idx) in slides" :key="idx">
                            <div x-show="current === idx" x-transition.opacity.duration.400ms>
                                <h1 class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl lg:text-[44px] lg:leading-[1.15]" x-text="slide.title"></h1>
                                <p class="mt-4 text-base leading-relaxed text-slate-600 sm:text-lg" x-text="slide.subtitle"></p>
                            </div>
                        </template>
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                        <a
                            :href="slides[current].cta_url"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-medical-700 px-6 py-3.5 text-sm font-bold text-white shadow-sm hover:bg-medical-600 transition"
                        >
                            <span x-text="slides[current].cta_label"></span>
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                        </a>
                        <a
                            :href="slides[current].cta_url === '{{ route('articles.index') }}' || slides[current].cta_url === '/artikel' ? '{{ route('services.index') }}' : '{{ route('articles.index') }}'"
                            class="inline-flex items-center justify-center gap-2 rounded-xl border border-health-600 bg-white px-6 py-3.5 text-sm font-bold text-health-700 hover:bg-health-50 transition"
                            x-text="slides[current].cta_url === '{{ route('articles.index') }}' || slides[current].cta_url === '/artikel' ? 'Lihat Jadwal Layanan' : 'Baca Artikel Kesehatan'"
                        >
                        </a>
                    </div>

                    {{-- Quick Stats Row --}}
                    <div class="grid grid-cols-3 gap-3 pt-2 border-t border-slate-200/80">
                        <div>
                            <p class="text-xl font-extrabold text-medical-700 sm:text-2xl">{{ $stats['active_services'] }}</p>
                            <p class="text-xs font-medium text-slate-600">Layanan Aktif</p>
                        </div>
                        <div>
                            <p class="text-xl font-extrabold text-health-600 sm:text-2xl">{{ $stats['published_articles'] }}</p>
                            <p class="text-xs font-medium text-slate-600">Artikel Edukasi</p>
                        </div>
                        <div>
                            <p class="text-xl font-extrabold text-medical-900 sm:text-2xl">{{ $stats['active_facilities'] }}</p>
                            <p class="text-xs font-medium text-slate-600">Fasilitas Medis</p>
                        </div>
                    </div>

                    {{-- Slider Indicators --}}
                    <div x-show="slides.length > 1" class="flex items-center gap-2 pt-1">
                        <template x-for="(slide, idx) in slides" :key="'dot-' + idx">
                            <button
                                type="button"
                                @click="go(idx)"
                                :aria-label="'Slide ' + (idx + 1)"
                                class="h-2 rounded-full transition-all cursor-pointer"
                                :class="current === idx ? 'w-8 bg-medical-700' : 'w-2 bg-slate-300 hover:bg-slate-400'"
                            ></button>
                        </template>
                    </div>
                </div>

                <div class="lg:col-span-6 relative">
                    <div class="relative overflow-hidden rounded-3xl bg-white p-2 shadow-lg ring-1 ring-slate-200/80">
                        <div class="aspect-[16/10] w-full overflow-hidden rounded-2xl bg-slate-100">
                            <template x-for="(slide, idx) in slides" :key="'img-' + idx">
                                <img
                                    x-show="current === idx"
                                    x-transition.opacity.duration.500ms
                                    :src="slide.image"
                                    :alt="slide.title"
                                    class="h-full w-full object-cover"
                                >
                            </template>
                        </div>

                        <div class="mt-3 flex flex-wrap items-center justify-between gap-2 rounded-xl bg-medical-50/80 px-4 py-3">
                            <div class="flex items-center gap-2.5">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-health-600 text-white">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </span>
                                <div class="leading-tight">
                                    <p class="text-xs font-bold text-slate-900">Dokter Umum &amp; P3K Siaga</p>
                                    <p class="text-[11px] text-slate-600">Gedung Layanan Kesehatan Kampus Lt. 1</p>
                                </div>
                            </div>
                            <span class="rounded-full bg-white px-2.5 py-1 text-[11px] font-bold text-medical-700 ring-1 ring-medical-200">
                                Darurat: {{ config('site.emergency_phone') }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. SAMBUTAN KEPALA PUSAT KESEHATAN --}}
    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="grid items-center gap-8 rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm sm:p-10 lg:grid-cols-12">
            <div class="lg:col-span-4 flex justify-center">
                <div class="relative w-56 sm:w-64">
                    <div class="aspect-[4/5] overflow-hidden rounded-2xl bg-medical-50 ring-4 ring-medical-100/70 shadow-sm">
                        <img src="{{ asset(config('site.head.photo')) }}" alt="{{ config('site.head.name') }}" class="h-full w-full object-cover object-top">
                    </div>
                </div>
            </div>
            <div class="lg:col-span-8 space-y-4">
                <span class="inline-block rounded-full bg-medical-50 px-3 py-1 text-xs font-bold uppercase tracking-wider text-medical-700">
                    Sambutan Kepala
                </span>
                <h2 class="text-2xl font-extrabold text-slate-900 sm:text-3xl">
                    Berkomitmen Mendampingi Kesehatan Civitas Akademika
                </h2>
                <p class="text-base leading-relaxed text-slate-600 italic">
                    “{{ config('site.head.greeting') }}”
                </p>
                <div class="flex flex-wrap items-center justify-between gap-4 pt-3 border-t border-slate-100">
                    <div>
                        <p class="text-base font-bold text-slate-900">{{ config('site.head.name') }}</p>
                        <p class="text-sm font-medium text-health-700">{{ config('site.head.role') }}</p>
                    </div>
                    <a href="{{ route('profile') }}" class="inline-flex items-center gap-1.5 rounded-xl bg-medical-50 px-4 py-2.5 text-sm font-bold text-medical-700 hover:bg-medical-100 transition">
                        Selengkapnya tentang Profil →
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. LAYANAN KESEHATAN UNGGULAN --}}
    <section class="bg-slate-50 py-14 border-y border-slate-100">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-health-600">Pelayanan Kami</span>
                    <h2 class="mt-1 text-2xl font-extrabold text-slate-900 sm:text-3xl">Layanan Kesehatan Unggulan</h2>
                </div>
                <a href="{{ route('services.index') }}" class="text-sm font-bold text-medical-700 hover:text-medical-600 transition">
                    Lihat Semua Layanan →
                </a>
            </div>

            <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($featuredServices as $index => $service)
                    <a href="{{ route('services.show', $service->slug) }}" class="group flex flex-col rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm transition hover:-translate-y-0.5 hover:border-medical-200 hover:shadow-md">
                        <div class="flex items-center justify-between gap-2">
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl {{ $index % 2 === 0 ? 'bg-medical-50 text-medical-700' : 'bg-health-50 text-health-700' }}">
                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
                                </svg>
                            </span>
                            <x-status-badge :status="$service->status" :pulse="$service->isActive()" />
                        </div>
                        <h3 class="mt-4 text-lg font-bold text-slate-900 group-hover:text-medical-700 transition">{{ $service->name }}</h3>
                        <p class="mt-2 line-clamp-3 text-sm leading-relaxed text-slate-600 flex-1">{{ $service->description }}</p>
                        <p class="mt-4 text-xs font-semibold text-medical-700">{{ $service->service_day }} • {{ $service->time_range }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 4. JADWAL LAYANAN TERBARU (MODUL KHUSUS) --}}
    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-medical-700">Jadwal Terkini</span>
                <h2 class="mt-1 text-2xl font-extrabold text-slate-900 sm:text-3xl">Jadwal Layanan Kesehatan Terbaru</h2>
                <p class="mt-1 text-sm text-slate-600">Pantau ketersediaan praktik dokter, psikolog, perawat, dan lokasi pelayanan.</p>
            </div>
            <a href="{{ route('services.index') }}" class="inline-flex items-center justify-center rounded-xl bg-medical-700 px-4 py-2.5 text-sm font-bold text-white hover:bg-medical-600 transition shadow-sm">
                Lihat Semua Jadwal
            </a>
        </div>

        {{-- Desktop Table --}}
        <div class="mt-6 hidden overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm md:block">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-medical-50 text-xs font-bold uppercase tracking-wider text-medical-900">
                        <tr>
                            <th class="px-5 py-3.5">Layanan</th>
                            <th class="px-5 py-3.5">Petugas / Dokter</th>
                            <th class="px-5 py-3.5">Hari &amp; Jam</th>
                            <th class="px-5 py-3.5">Lokasi</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($latestServices as $service)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="px-5 py-4 font-bold text-slate-900">{{ $service->name }}</td>
                                <td class="px-5 py-4">
                                    <p class="font-semibold text-slate-800">{{ $service->staff_name }}</p>
                                    @if ($service->staff_role)
                                        <p class="text-xs text-slate-500">{{ $service->staff_role }}</p>
                                    @endif
                                </td>
                                <td class="px-5 py-4">
                                    <p class="font-medium text-slate-800">{{ $service->service_day }}</p>
                                    <p class="text-xs text-slate-500">{{ $service->time_range }}</p>
                                </td>
                                <td class="px-5 py-4 text-slate-700">{{ $service->location }}</td>
                                <td class="px-5 py-4">
                                    <x-status-badge :status="$service->status" :pulse="$service->isActive()" />
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <a href="{{ route('services.show', $service->slug) }}" class="inline-flex items-center rounded-lg border border-medical-200 bg-medical-50 px-3 py-1.5 text-xs font-bold text-medical-700 hover:bg-medical-100 transition">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-8 text-center text-slate-500">Belum ada jadwal layanan tersedia.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Mobile Cards (360px friendly) --}}
        <div class="mt-6 grid gap-3 md:hidden">
            @forelse ($latestServices as $service)
                <a href="{{ route('services.show', $service->slug) }}" class="block rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                    <div class="flex items-start justify-between gap-2">
                        <h3 class="font-bold text-slate-900">{{ $service->name }}</h3>
                        <x-status-badge :status="$service->status" :pulse="$service->isActive()" />
                    </div>
                    <p class="mt-1.5 text-xs font-medium text-slate-700">{{ $service->staff_name }}</p>
                    <p class="mt-1 text-xs text-slate-500">{{ $service->service_day }} • {{ $service->time_range }}</p>
                    <p class="mt-1 text-xs text-medical-700 font-medium">{{ $service->location }}</p>
                </a>
            @empty
                <p class="rounded-xl border border-slate-200 bg-white p-6 text-center text-sm text-slate-500">Belum ada jadwal layanan tersedia.</p>
            @endforelse
        </div>
    </section>

    {{-- 5. ARTIKEL KESEHATAN TERBARU (MODUL KHUSUS) --}}
    <section class="bg-gradient-to-b from-medical-50/50 to-white py-14 border-t border-slate-100">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-health-600">Edukasi Kesehatan</span>
                    <h2 class="mt-1 text-2xl font-extrabold text-slate-900 sm:text-3xl">Artikel Kesehatan Terbaru</h2>
                </div>
                <a href="{{ route('articles.index') }}" class="text-sm font-bold text-medical-700 hover:text-medical-600 transition">
                    Lihat Semua Artikel →
                </a>
            </div>

            <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @forelse ($latestArticles as $article)
                    <article class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                        <a href="{{ route('articles.show', $article->slug) }}" class="block aspect-[16/10] overflow-hidden bg-slate-100">
                            <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                        </a>
                        <div class="flex flex-1 flex-col p-5">
                            <div class="flex items-center justify-between gap-2 text-xs">
                                <span class="rounded-full bg-health-50 px-2.5 py-1 font-bold text-health-700">{{ $article->category }}</span>
                                <span class="text-slate-500">{{ $article->published_at?->translatedFormat('d M Y') }}</span>
                            </div>
                            <h3 class="mt-3 text-lg font-bold leading-snug text-slate-900 group-hover:text-medical-700 transition">
                                <a href="{{ route('articles.show', $article->slug) }}">{{ $article->title }}</a>
                            </h3>
                            <p class="mt-2 line-clamp-2 text-sm leading-relaxed text-slate-600 flex-1">{{ $article->excerpt }}</p>
                            <a href="{{ route('articles.show', $article->slug) }}" class="mt-4 inline-flex items-center text-sm font-bold text-medical-700 hover:text-medical-600">
                                Baca Selengkapnya →
                            </a>
                        </div>
                    </article>
                @empty
                    <p class="col-span-full text-center text-slate-500 py-8">Belum ada artikel kesehatan diterbitkan.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- 6. FASILITAS KESEHATAN --}}
    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-medical-700">Sarana &amp; Prasarana</span>
                <h2 class="mt-1 text-2xl font-extrabold text-slate-900 sm:text-3xl">Fasilitas Kesehatan Kampus</h2>
            </div>
            <a href="{{ route('facilities.index') }}" class="text-sm font-bold text-medical-700 hover:text-medical-600 transition">
                Lihat Semua Fasilitas →
            </a>
        </div>

        <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($facilities as $facility)
                <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
                    <div class="aspect-[4/3] overflow-hidden bg-slate-100">
                        <img src="{{ $facility->image_url }}" alt="{{ $facility->name }}" class="h-full w-full object-cover">
                    </div>
                    <div class="p-4">
                        <h3 class="text-base font-bold text-slate-900">{{ $facility->name }}</h3>
                        <p class="mt-1.5 line-clamp-2 text-xs leading-relaxed text-slate-600">{{ $facility->description }}</p>
                        @if ($facility->location)
                            <p class="mt-3 text-[11px] font-semibold text-medical-700">{{ $facility->location }}</p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- 7. PENGUMUMAN TERBARU --}}
    <section class="bg-slate-50 py-14 border-t border-slate-100">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-health-600">Informasi Resmi</span>
                    <h2 class="mt-1 text-2xl font-extrabold text-slate-900 sm:text-3xl">Pengumuman Terbaru</h2>
                </div>
                <a href="{{ route('announcements.index') }}" class="text-sm font-bold text-medical-700 hover:text-medical-600 transition">
                    Semua Pengumuman →
                </a>
            </div>

            <div class="mt-8 grid gap-5 md:grid-cols-3">
                @forelse ($announcements as $item)
                    <a href="{{ route('announcements.show', $item->slug) }}" class="group flex flex-col rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm transition hover:border-medical-200 hover:shadow-md">
                        <div class="flex items-center justify-between gap-2 text-xs">
                            @if ($item->is_pinned)
                                <span class="rounded-full bg-medical-100 px-2.5 py-0.5 font-bold text-medical-800">Penting</span>
                            @else
                                <span class="rounded-full bg-slate-100 px-2.5 py-0.5 font-semibold text-slate-600">Pengumuman</span>
                            @endif
                            <span class="text-slate-500">{{ $item->published_at?->translatedFormat('d M Y') }}</span>
                        </div>
                        <h3 class="mt-3 text-base font-bold text-slate-900 group-hover:text-medical-700 transition">{{ $item->title }}</h3>
                        <p class="mt-2 line-clamp-3 text-sm leading-relaxed text-slate-600 flex-1">{{ $item->summary ?: Str::limit(strip_tags($item->content), 120) }}</p>
                        <span class="mt-4 text-xs font-bold text-medical-700">Baca Pengumuman →</span>
                    </a>
                @empty
                    <p class="col-span-full text-center text-slate-500 py-6">Belum ada pengumuman terbaru.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- 8. CTA DARURAT --}}
    <section class="mx-auto max-w-7xl px-4 pt-14 sm:px-6 lg:px-8">
        <div class="flex flex-col items-start justify-between gap-6 rounded-3xl bg-gradient-to-r from-medical-700 to-health-600 p-6 text-white shadow-md sm:flex-row sm:items-center sm:p-10">
            <div class="max-w-2xl">
                <p class="text-xs font-bold uppercase tracking-wider text-emerald-100">Layanan Cepat &amp; Darurat</p>
                <h2 class="mt-1 text-2xl font-extrabold sm:text-3xl">Butuh Pertolongan Pertama di Area Kampus?</h2>
                <p class="mt-2 text-sm text-sky-50 leading-relaxed">
                    Hubungi layanan darurat P3K kami di <strong>{{ config('site.emergency_phone') }}</strong> atau kunjungi Ruang Tindakan &amp; P3K (Lantai 1).
                </p>
            </div>
            <a href="{{ route('contact') }}" class="shrink-0 rounded-xl bg-white px-6 py-3 text-sm font-bold text-medical-700 shadow-sm hover:bg-medical-50 transition">
                Hubungi Kami
            </a>
        </div>
    </section>
@endsection
