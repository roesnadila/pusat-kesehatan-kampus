@extends('layouts.admin')

@section('title', $facility->name)
@section('page_title', 'Detail Fasilitas')

@section('content')
    <div class="mx-auto max-w-3xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm space-y-5 sm:p-8">
        <div class="flex items-center justify-between gap-2">
            <h2 class="text-xl font-extrabold text-slate-900">{{ $facility->name }}</h2>
            <x-status-badge :status="$facility->is_active" />
        </div>
        <img src="{{ $facility->image_url }}" alt="{{ $facility->name }}" class="aspect-[16/9] w-full rounded-2xl object-cover">
        <p class="text-sm text-slate-700 leading-relaxed">{{ $facility->description }}</p>
        <p class="text-xs font-semibold text-medical-700">{{ $facility->location }} • {{ $facility->capacity }}</p>
        <div class="flex items-center justify-between border-t border-slate-100 pt-4">
            <a href="{{ route('admin.facilities.index') }}" class="text-sm font-semibold text-slate-600 hover:text-medical-700">← Kembali</a>
            <a href="{{ route('admin.facilities.edit', $facility) }}" class="rounded-xl bg-medical-700 px-4 py-2 text-xs font-bold text-white">Edit</a>
        </div>
    </div>
@endsection
