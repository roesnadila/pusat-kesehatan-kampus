@extends('layouts.admin')

@section('title', $article->title)
@section('page_title', 'Pratinjau Artikel')

@section('content')
    <div class="mx-auto max-w-3xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm space-y-5 sm:p-8">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <span class="rounded-full bg-medical-50 px-3 py-1 text-xs font-bold text-medical-700">{{ $article->category }}</span>
            <x-status-badge :status="$article->status" />
        </div>
        <h2 class="text-2xl font-extrabold text-slate-900">{{ $article->title }}</h2>
        <p class="text-xs text-slate-500">Slug: <code>{{ $article->slug }}</code> • Penulis: {{ $article->author?->name ?? 'Sistem' }} • {{ $article->published_at?->translatedFormat('d F Y H:i') ?? 'Belum dipublikasikan' }}</p>
        <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="aspect-[16/9] w-full rounded-2xl object-cover bg-slate-100">
        <p class="text-sm font-medium text-slate-700 bg-slate-50 rounded-xl p-4">{{ $article->excerpt }}</p>
        <div class="space-y-4 text-sm leading-7 text-slate-700">
            @foreach (preg_split('/\R{2,}/', trim($article->content)) as $paragraph)
                <p>{{ $paragraph }}</p>
            @endforeach
        </div>
        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-5">
            <a href="{{ route('admin.articles.index') }}" class="text-sm font-semibold text-slate-600 hover:text-medical-700">← Kembali</a>
            <div class="flex items-center gap-2">
                @if ($article->isPublished())
                    <a href="{{ route('articles.show', $article->slug) }}" target="_blank" class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50">Lihat di Publik</a>
                @endif
                <a href="{{ route('admin.articles.edit', $article) }}" class="rounded-xl bg-health-600 px-4 py-2 text-xs font-bold text-white hover:bg-health-700">Edit</a>
            </div>
        </div>
    </div>
@endsection
