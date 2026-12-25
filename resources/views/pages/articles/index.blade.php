@extends('layouts.public')

@section('title', 'Artikel Kesehatan — Portal Pusat Kesehatan Kampus')

@section('content')
    <section class="bg-gradient-to-br from-medical-50 via-white to-health-50 border-b border-slate-200/70">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <nav class="text-xs font-semibold text-slate-500" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-medical-700">Beranda</a>
                <span class="mx-2">/</span>
                <span class="text-medical-700">Artikel Kesehatan</span>
            </nav>
            <h1 class="mt-3 text-3xl font-extrabold text-slate-900 sm:text-4xl">Artikel &amp; Edukasi Kesehatan</h1>
            <p class="mt-3 max-w-2xl text-base text-slate-600">
                Kumpulan panduan medis ringan, tips gizi seimbang, kesehatan mental, dan pertolongan pertama dari tenaga kesehatan kampus.
            </p>
        </div>
    </section>

    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 space-y-8">
        {{-- Search & Category Pills --}}
        <div class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <form method="GET" action="{{ route('articles.index') }}" class="flex flex-col gap-3 sm:flex-row">
                <input type="hidden" name="kategori" value="{{ $category }}">
                <input
                    type="search"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari judul artikel atau topik kesehatan..."
                    class="flex-1 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm focus:border-medical-600 focus:outline-none focus:ring-2 focus:ring-medical-600/20"
                >
                <div class="flex items-center gap-2">
                    <button type="submit" class="rounded-xl bg-medical-700 px-5 py-2.5 text-sm font-bold text-white hover:bg-medical-600 transition cursor-pointer">
                        Cari Artikel
                    </button>
                    @if ($search !== '' || $category !== '')
                        <a href="{{ route('articles.index') }}" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">Reset</a>
                    @endif
                </div>
            </form>

            <div class="flex flex-wrap gap-2">
                <a
                    href="{{ route('articles.index', array_filter(['q' => $search])) }}"
                    class="rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ $category === '' ? 'bg-health-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}"
                >
                    Semua
                </a>
                @foreach ($categories as $cat)
                    <a
                        href="{{ route('articles.index', array_filter(['q' => $search, 'kategori' => $cat])) }}"
                        class="rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ strcasecmp($category, $cat) === 0 ? 'bg-health-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}"
                    >
                        {{ $cat }}
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Featured Article --}}
        @if ($featured)
            <article class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm grid lg:grid-cols-12">
                <a href="{{ route('articles.show', $featured->slug) }}" class="lg:col-span-6 block aspect-[16/10] lg:aspect-auto bg-slate-100 overflow-hidden">
                    <img src="{{ $featured->image_url }}" alt="{{ $featured->title }}" class="h-full w-full object-cover hover:scale-105 transition duration-500">
                </a>
                <div class="lg:col-span-6 flex flex-col justify-center p-6 sm:p-8 lg:p-10">
                    <div class="flex flex-wrap items-center gap-2 text-xs">
                        <span class="rounded-full bg-health-50 px-3 py-1 font-bold text-health-700">{{ $featured->category }}</span>
                        <span class="rounded-full bg-medical-50 px-3 py-1 font-bold text-medical-700">Artikel Unggulan</span>
                    </div>
                    <h2 class="mt-4 text-2xl font-extrabold leading-tight text-slate-900 sm:text-3xl">
                        <a href="{{ route('articles.show', $featured->slug) }}" class="hover:text-medical-700 transition">{{ $featured->title }}</a>
                    </h2>
                    <p class="mt-3 text-sm sm:text-base leading-relaxed text-slate-600">{{ $featured->excerpt }}</p>
                    <p class="mt-4 text-xs font-medium text-slate-500">
                        {{ $featured->published_at?->translatedFormat('d F Y') }}
                        @if ($featured->author)
                            • {{ $featured->author->name }}
                        @endif
                    </p>
                    <div class="mt-6">
                        <a href="{{ route('articles.show', $featured->slug) }}" class="inline-flex items-center rounded-xl bg-medical-700 px-5 py-3 text-sm font-bold text-white hover:bg-medical-600 transition shadow-sm">
                            Baca Artikel →
                        </a>
                    </div>
                </div>
            </article>
        @endif

        {{-- Article Grid --}}
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($articles as $article)
                <article class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                    <a href="{{ route('articles.show', $article->slug) }}" class="block aspect-[16/10] overflow-hidden bg-slate-100">
                        <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                    </a>
                    <div class="flex flex-1 flex-col p-5">
                        <div class="flex items-center justify-between gap-2 text-xs">
                            <span class="rounded-full bg-medical-50 px-2.5 py-1 font-bold text-medical-700">{{ $article->category }}</span>
                            <span class="text-slate-500">{{ $article->published_at?->translatedFormat('d M Y') }}</span>
                        </div>
                        <h3 class="mt-3 text-lg font-bold leading-snug text-slate-900 group-hover:text-medical-700 transition">
                            <a href="{{ route('articles.show', $article->slug) }}">{{ $article->title }}</a>
                        </h3>
                        <p class="mt-2 line-clamp-2 text-sm leading-relaxed text-slate-600 flex-1">{{ $article->excerpt }}</p>
                        <a href="{{ route('articles.show', $article->slug) }}" class="mt-4 text-sm font-bold text-health-700 hover:text-health-600">
                            Baca Selengkapnya →
                        </a>
                    </div>
                </article>
            @empty
                @if (! $featured)
                    <div class="col-span-full rounded-2xl border border-slate-200 bg-white p-12 text-center text-slate-500">
                        Tidak ada artikel kesehatan yang sesuai dengan pencarian Anda.
                    </div>
                @endif
            @endforelse
        </div>

        <div>
            {{ $articles->links() }}
        </div>
    </div>
@endsection
