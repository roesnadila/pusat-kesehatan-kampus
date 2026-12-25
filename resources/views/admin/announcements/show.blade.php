@extends('layouts.admin')

@section('title', $announcement->title)
@section('page_title', 'Detail Pengumuman')

@section('content')
    <div class="mx-auto max-w-3xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm space-y-5 sm:p-8">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-2">
                @if ($announcement->is_pinned)
                    <span class="rounded-full bg-medical-700 px-3 py-1 text-xs font-bold text-white">Penting</span>
                @endif
                <span class="text-xs text-slate-500">{{ $announcement->published_at?->translatedFormat('d F Y H:i') }}</span>
            </div>
            <x-status-badge :status="$announcement->status" />
        </div>
        <h2 class="text-2xl font-extrabold text-slate-900">{{ $announcement->title }}</h2>
        @if ($announcement->image_url)
            <img src="{{ $announcement->image_url }}" alt="{{ $announcement->title }}" class="w-full max-h-80 rounded-2xl object-cover">
        @endif
        <div class="space-y-4 text-sm leading-7 text-slate-700">
            @foreach (preg_split('/\R{2,}/', trim($announcement->content)) as $paragraph)
                <p>{{ $paragraph }}</p>
            @endforeach
        </div>
        <div class="flex items-center justify-between border-t border-slate-100 pt-5">
            <a href="{{ route('admin.announcements.index') }}" class="text-sm font-semibold text-slate-600 hover:text-medical-700">← Kembali</a>
            <a href="{{ route('admin.announcements.edit', $announcement) }}" class="rounded-xl bg-medical-700 px-4 py-2 text-xs font-bold text-white hover:bg-medical-600">Edit</a>
        </div>
    </div>
@endsection
