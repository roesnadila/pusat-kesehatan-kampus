@extends('layouts.admin')

@section('title', 'Manajemen Artikel Kesehatan')
@section('page_title', 'Manajemen Artikel Kesehatan')

@section('content')
    <div class="space-y-5">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-sm text-slate-600">Kelola artikel edukasi kesehatan, kategori, gambar, tanggal publikasi, dan status terbit.</p>
            <a href="{{ route('admin.articles.create') }}" class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-health-600 px-4 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-health-700 transition">
                + Tulis Artikel
            </a>
        </div>

        <form method="GET" action="{{ route('admin.articles.index') }}" class="grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm md:grid-cols-12">
            <input type="search" name="q" value="{{ $search }}" placeholder="Cari judul atau ringkasan artikel..." class="md:col-span-5 rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-medical-600 focus:outline-none">
            <select name="kategori" class="md:col-span-3 rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-medical-600 focus:outline-none">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat }}" @selected($category === $cat)>{{ $cat }}</option>
                @endforeach
            </select>
            <select name="status" class="md:col-span-2 rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-medical-600 focus:outline-none">
                <option value="">Semua Status</option>
                <option value="published" @selected($status === 'published')>Terbit</option>
                <option value="draft" @selected($status === 'draft')>Draft</option>
            </select>
            <div class="flex items-center gap-2 md:col-span-2">
                <button type="submit" class="flex-1 rounded-xl bg-medical-700 px-3 py-2 text-sm font-bold text-white hover:bg-medical-600 cursor-pointer">Filter</button>
                <a href="{{ route('admin.articles.index') }}" class="text-xs font-semibold text-slate-600 hover:text-medical-700">Reset</a>
            </div>
        </form>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-medical-50 text-xs font-bold uppercase tracking-wider text-medical-900">
                        <tr>
                            <th class="px-5 py-3.5">Artikel</th>
                            <th class="px-5 py-3.5">Kategori</th>
                            <th class="px-5 py-3.5">Publikasi</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($articles as $article)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3 min-w-[240px]">
                                        <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="h-12 w-16 shrink-0 rounded-lg object-cover ring-1 ring-slate-200">
                                        <div class="min-w-0">
                                            <a href="{{ route('admin.articles.show', $article) }}" class="font-bold text-slate-900 hover:text-medical-700 line-clamp-1">{{ $article->title }}</a>
                                            <p class="text-[11px] text-slate-400 truncate">/{{ $article->slug }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap"><span class="rounded-full bg-medical-50 px-2.5 py-1 text-xs font-semibold text-medical-700">{{ $article->category }}</span></td>
                                <td class="px-5 py-4 whitespace-nowrap text-xs text-slate-600">{{ $article->published_at?->translatedFormat('d M Y') ?? '-' }}</td>
                                <td class="px-5 py-4"><x-status-badge :status="$article->status" /></td>
                                <td class="px-5 py-4 text-right whitespace-nowrap space-x-1">
                                    <a href="{{ route('admin.articles.show', $article) }}" class="inline-flex rounded-lg bg-slate-100 px-2.5 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-200">Lihat</a>
                                    <a href="{{ route('admin.articles.edit', $article) }}" class="inline-flex rounded-lg bg-medical-50 px-2.5 py-1.5 text-xs font-semibold text-medical-700 hover:bg-medical-100">Edit</a>
                                    <x-confirm-delete :action="route('admin.articles.destroy', $article)" title="Hapus Artikel" message="Yakin ingin menghapus artikel '{{ $article->title }}' beserta file gambarnya?" />
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-5 py-10 text-center text-slate-500">Belum ada artikel kesehatan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div>{{ $articles->links() }}</div>
    </div>
@endsection
