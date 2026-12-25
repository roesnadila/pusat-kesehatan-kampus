@extends('layouts.admin')

@section('title', 'Manajemen Fasilitas')
@section('page_title', 'Manajemen Fasilitas')

@section('content')
    <div class="space-y-5">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-sm text-slate-600">Kelola foto, lokasi, kapasitas, dan deskripsi fasilitas kesehatan kampus.</p>
            <a href="{{ route('admin.facilities.create') }}" class="inline-flex items-center justify-center rounded-xl bg-medical-700 px-4 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-medical-600 transition">
                + Tambah Fasilitas
            </a>
        </div>

        <form method="GET" action="{{ route('admin.facilities.index') }}" class="flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:flex-row">
            <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama fasilitas atau lokasi..." class="flex-1 rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-medical-600 focus:outline-none">
            <button type="submit" class="rounded-xl bg-medical-700 px-5 py-2 text-sm font-bold text-white hover:bg-medical-600 cursor-pointer">Cari</button>
            @if ($search !== '')
                <a href="{{ route('admin.facilities.index') }}" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600">Reset</a>
            @endif
        </form>

        <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($facilities as $facility)
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm flex flex-col">
                    <img src="{{ $facility->image_url }}" alt="{{ $facility->name }}" class="aspect-[16/10] w-full object-cover bg-slate-100">
                    <div class="flex flex-1 flex-col p-5 space-y-2">
                        <div class="flex items-start justify-between gap-2">
                            <h2 class="text-base font-bold text-slate-900">{{ $facility->name }}</h2>
                            <x-status-badge :status="$facility->is_active" />
                        </div>
                        <p class="text-xs text-slate-600 line-clamp-2 flex-1">{{ $facility->description }}</p>
                        <p class="text-xs font-medium text-medical-700">{{ $facility->location }} {{ $facility->capacity ? '• '.$facility->capacity : '' }}</p>
                        <div class="flex items-center justify-between border-t border-slate-100 pt-3 mt-2">
                            <span class="text-[11px] text-slate-400">Urutan: {{ $facility->sort_order }}</span>
                            <div class="space-x-1">
                                <a href="{{ route('admin.facilities.edit', $facility) }}" class="inline-flex rounded-lg bg-medical-50 px-2.5 py-1.5 text-xs font-semibold text-medical-700 hover:bg-medical-100">Edit</a>
                                <x-confirm-delete :action="route('admin.facilities.destroy', $facility)" title="Hapus Fasilitas" message="Yakin ingin menghapus fasilitas '{{ $facility->name }}'?" />
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full rounded-2xl border border-slate-200 bg-white p-12 text-center text-slate-500">Belum ada data fasilitas.</div>
            @endforelse
        </div>

        <div>{{ $facilities->links() }}</div>
    </div>
@endsection
