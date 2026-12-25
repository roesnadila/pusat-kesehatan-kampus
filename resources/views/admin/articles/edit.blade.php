@extends('layouts.admin')

@section('title', 'Edit Artikel Kesehatan')
@section('page_title', 'Edit Artikel Kesehatan')

@section('content')
    <div class="mx-auto max-w-4xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        <form method="POST" action="{{ route('admin.articles.update', $article) }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')
            @include('admin.articles._form', ['article' => $article, 'categories' => $categories])
            <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-5">
                <a href="{{ route('admin.articles.index') }}" class="rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
                <button type="submit" class="rounded-xl bg-health-600 px-6 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-health-700 cursor-pointer">Perbarui Artikel</button>
            </div>
        </form>
    </div>
@endsection
