@extends('layouts.public')

@section('title', $article->title . ' — Artikel Kesehatan')

@section('content')
    @php
        $wordCount = str_word_count(strip_tags($article->content));
        $readingMinutes = max(1, (int) ceil($wordCount / 180));
        $articleUrl = route('articles.show', $article->slug);
        $whatsAppShareUrl = 'https://wa.me/?text=' . urlencode($article->title . ' — ' . $articleUrl);
    @endphp

    <article class="mx-auto max-w-4xl px-4 py-10 sm:px-6 lg:px-8">
        <nav class="text-xs font-semibold text-slate-500" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-medical-700">Beranda</a>
            <span class="mx-2">/</span>
            <a href="{{ route('articles.index') }}" class="hover:text-medical-700">Artikel Kesehatan</a>
            <span class="mx-2">/</span>
            <span class="text-medical-700 inline">{{ $article->category }}</span>
        </nav>

        {{-- Revisi 3: Metadata bar with reading time pill --}}
        <header class="mt-5 space-y-4">
            <div class="flex flex-wrap items-center gap-2.5 text-xs">
                <span class="rounded-full bg-health-50 px-3 py-1 font-bold text-health-700">{{ $article->category }}</span>
                <span class="inline-flex items-center gap-1 rounded-full bg-medical-50 px-3 py-1 font-semibold text-medical-700">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <circle cx="12" cy="12" r="9"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"/>
                    </svg>
                    {{ $readingMinutes }} menit baca
                </span>
                <span class="text-slate-500">{{ $article->published_at?->translatedFormat('d F Y') }}</span>
                @if ($article->author)
                    <span class="text-slate-500">• Oleh <strong class="text-slate-700">{{ $article->author->name }}</strong></span>
                @endif
            </div>
            <h1 class="text-3xl font-extrabold leading-tight text-slate-900 sm:text-4xl">{{ $article->title }}</h1>
            <p class="text-base sm:text-lg leading-relaxed text-slate-600">{{ $article->excerpt }}</p>
        </header>

        <div class="mt-6 overflow-hidden rounded-3xl border border-slate-200 bg-slate-100 shadow-sm">
            <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="aspect-[16/9] w-full object-cover">
        </div>

        <div class="mt-8 space-y-5 text-base leading-8 text-slate-700">
            @foreach (preg_split('/\R{2,}/', trim($article->content)) as $paragraph)
                <p>{{ $paragraph }}</p>
            @endforeach
        </div>

        {{-- Revisi 3: Highlighted Health Callout Box --}}
        <aside class="mt-8 rounded-2xl border border-health-100 border-l-4 border-l-health-600 bg-health-50/60 p-5 sm:p-6">
            <div class="flex items-start gap-3">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-health-600 text-white">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/>
                    </svg>
                </span>
                <div class="min-w-0 space-y-2 text-sm text-slate-700 leading-relaxed">
                    <h2 class="text-base font-bold text-slate-900">Butuh Konsultasi Lebih Lanjut dengan Tenaga Kesehatan?</h2>
                    <p>
                        Jika keluhan kesehatan fisik maupun psikologis berlangsung lebih dari beberapa hari atau mengganggu aktivitas perkuliahan, kunjungi Pusat Kesehatan Kampus pada jam operasional aktif atau hubungi nomor darurat P3K <strong>{{ config('site.emergency_phone') }}</strong>.
                    </p>
                </div>
            </div>
        </aside>

        {{-- Revisi 3: Share Article Action Bar --}}
        <div
            x-data="{
                copied: false,
                copyLink() {
                    if (navigator.clipboard) {
                        navigator.clipboard.writeText(@js($articleUrl)).then(() => {
                            this.copied = true;
                            setTimeout(() => this.copied = false, 2200);
                        });
                    }
                }
            }"
            class="mt-8 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-slate-200 bg-slate-50 px-5 py-3.5"
        >
            <span class="text-sm font-bold text-slate-700">Bagikan Artikel:</span>
            <div class="flex flex-wrap items-center gap-2.5">
                <button
                    type="button"
                    @click="copyLink()"
                    class="inline-flex items-center gap-1.5 rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-xs font-bold text-slate-700 hover:bg-slate-100 transition cursor-pointer"
                >
                    <svg class="h-4 w-4 text-medical-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244"/>
                    </svg>
                    <span x-text="copied ? 'Tautan Tersalin!' : 'Salin Tautan'"></span>
                </button>
                <a
                    href="{{ $whatsAppShareUrl }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center gap-1.5 rounded-xl bg-health-600 px-3.5 py-2 text-xs font-bold text-white hover:bg-health-700 transition"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 9.75a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375m-13.5 3.01c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.184-4.183a1.14 1.14 0 01.778-.332 48.294 48.294 0 005.83-.498c1.585-.233 2.708-1.626 2.708-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z"/>
                    </svg>
                    WhatsApp
                </a>
            </div>
        </div>

        <div class="mt-6 flex flex-wrap items-center justify-between gap-4 border-t border-slate-200 pt-6">
            <a href="{{ route('articles.index') }}" class="inline-flex items-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-50 transition">
                ← Kembali ke Daftar Artikel
            </a>
            <a href="{{ route('services.index') }}" class="inline-flex items-center rounded-xl bg-medical-700 px-4 py-2.5 text-sm font-bold text-white hover:bg-medical-600 transition">
                Lihat Jadwal Konsultasi
            </a>
        </div>
    </article>

    @if ($relatedArticles->isNotEmpty())
        <section class="border-t border-slate-100 bg-slate-50 py-12">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <h2 class="text-2xl font-extrabold text-slate-900">Artikel Terkait Lainnya</h2>
                <div class="mt-6 grid gap-6 md:grid-cols-3">
                    @foreach ($relatedArticles as $item)
                        <a href="{{ route('articles.show', $item->slug) }}" class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                            <div class="aspect-[16/10] overflow-hidden bg-slate-100">
                                <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="h-full w-full object-cover group-hover:scale-105 transition duration-500">
                            </div>
                            <div class="p-4">
                                <span class="text-[11px] font-bold text-health-700">{{ $item->category }}</span>
                                <h3 class="mt-1 font-bold text-slate-900 group-hover:text-medical-700 transition line-clamp-2">{{ $item->title }}</h3>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
