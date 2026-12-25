@extends('layouts.admin')

@section('title', 'Manajemen Hero Slide')
@section('page_title', 'Manajemen Hero Slide')

@section('content')
    <div class="space-y-5">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-2">
                <span class="rounded-full bg-health-50 px-2.5 py-0.5 text-[11px] font-bold uppercase text-health-700 ring-1 ring-health-200">Khusus Admin</span>
                <p class="text-sm text-slate-600">Kelola banner slider utama pada halaman Beranda.</p>
            </div>
            <a href="{{ route('admin.hero-slides.create') }}" class="inline-flex items-center justify-center rounded-xl bg-medical-700 px-4 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-medical-600 transition">
                + Tambah Slide
            </a>
        </div>

        <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($slides as $slide)
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm flex flex-col">
                    <img src="{{ $slide->image_url }}" alt="{{ $slide->title }}" class="aspect-[16/9] w-full object-cover bg-slate-100">
                    <div class="flex flex-1 flex-col p-5 space-y-2">
                        <div class="flex items-start justify-between gap-2">
                            <span class="text-xs font-bold text-medical-700">Urutan #{{ $slide->sort_order }}</span>
                            <x-status-badge :status="$slide->is_active" />
                        </div>
                        <h2 class="text-base font-bold text-slate-900 line-clamp-2">{{ $slide->title }}</h2>
                        <p class="text-xs text-slate-600 line-clamp-2 flex-1">{{ $slide->subtitle }}</p>
                        <div class="flex items-center justify-end gap-1.5 border-t border-slate-100 pt-3 mt-2">
                            <a href="{{ route('admin.hero-slides.edit', $slide) }}" class="rounded-lg bg-medical-50 px-3 py-1.5 text-xs font-semibold text-medical-700 hover:bg-medical-100">Edit</a>
                            <x-confirm-delete :action="route('admin.hero-slides.destroy', $slide)" title="Hapus Slide" message="Yakin ingin menghapus hero slide ini?" />
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full rounded-2xl border border-slate-200 bg-white p-12 text-center text-slate-500">Belum ada hero slide.</div>
            @endforelse
        </div>

        <div>{{ $slides->links() }}</div>
    </div>
@endsection
