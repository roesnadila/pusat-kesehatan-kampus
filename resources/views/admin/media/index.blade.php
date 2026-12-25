@extends('layouts.admin')

@section('title', 'Manajemen Gambar')
@section('page_title', 'Manajemen Gambar & Media')

@section('content')
    <div class="space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-medical-100 bg-medical-50/70 p-4 text-sm">
            <div class="flex items-center gap-2">
                <span class="rounded-full bg-health-600 px-2.5 py-0.5 text-[10px] font-bold uppercase text-white">Khusus Admin</span>
                <span class="text-slate-700">Disk media aktif: <strong class="text-medical-900">{{ strtoupper($diskName) }}</strong> ({{ $diskName === 's3' ? 'Supabase Storage' : 'Storage Lokal' }})</span>
            </div>
            <span class="text-xs font-semibold text-slate-600">Total gambar terhubung: {{ $items->count() }}</span>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @forelse ($items as $item)
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm flex flex-col">
                    <div class="aspect-[16/10] overflow-hidden bg-slate-100">
                        <img src="{{ $item['url'] }}" alt="{{ $item['title'] }}" class="h-full w-full object-cover">
                    </div>
                    <div class="flex flex-1 flex-col p-4 space-y-2">
                        <span class="inline-block w-fit rounded-full bg-medical-50 px-2 py-0.5 text-[10px] font-bold text-medical-700">{{ $item['module'] }}</span>
                        <h3 class="text-xs font-bold text-slate-900 line-clamp-2 flex-1">{{ $item['title'] }}</h3>
                        <p class="truncate text-[10px] text-slate-400" title="{{ $item['path'] }}">{{ $item['path'] }}</p>
                        <div class="flex items-center justify-between gap-2 border-t border-slate-100 pt-2.5 mt-1">
                            <a href="{{ $item['edit_url'] }}" class="text-xs font-semibold text-medical-700 hover:underline">Ubah di Konten</a>
                            @if ($item['managed'])
                                <form method="POST" action="{{ route('admin.media.destroy') }}" onsubmit="return confirm('Hapus file gambar unggahan dari storage?');">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="model" value="{{ $item['model'] }}">
                                    <input type="hidden" name="id" value="{{ $item['id'] }}">
                                    <button type="submit" class="rounded-lg bg-rose-50 px-2 py-1 text-[11px] font-semibold text-rose-700 hover:bg-rose-100 cursor-pointer">Hapus</button>
                                </form>
                            @else
                                <span class="rounded bg-slate-100 px-2 py-0.5 text-[10px] font-medium text-slate-500">Seed</span>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full rounded-2xl border border-slate-200 bg-white p-12 text-center text-slate-500">Belum ada gambar terdaftar.</div>
            @endforelse
        </div>
    </div>
@endsection
