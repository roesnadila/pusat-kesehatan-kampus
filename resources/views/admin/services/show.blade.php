@extends('layouts.admin')

@section('title', $service->name . ' — Detail Layanan')
@section('page_title', 'Detail Jadwal Layanan')

@section('content')
    <div class="mx-auto max-w-3xl space-y-5">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm space-y-4">
            <div class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-100 pb-4">
                <div>
                    <h2 class="text-xl font-extrabold text-slate-900">{{ $service->name }}</h2>
                    <p class="text-xs text-slate-500 mt-1">Slug: <code>{{ $service->slug }}</code></p>
                </div>
                <x-status-badge :status="$service->status" :pulse="$service->isActive()" />
            </div>

            <dl class="grid gap-4 sm:grid-cols-2 text-sm">
                <div>
                    <dt class="text-xs font-semibold uppercase text-slate-500">Petugas / Dokter</dt>
                    <dd class="mt-0.5 font-bold text-slate-900">{{ $service->staff_name }}</dd>
                    <dd class="text-xs text-slate-600">{{ $service->staff_role }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase text-slate-500">Hari &amp; Jam</dt>
                    <dd class="mt-0.5 font-bold text-slate-900">{{ $service->service_day }}</dd>
                    <dd class="text-xs text-medical-700 font-semibold">{{ $service->time_range }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase text-slate-500">Lokasi</dt>
                    <dd class="mt-0.5 font-semibold text-slate-800">{{ $service->location }}</dd>
                    <dd class="text-xs text-slate-500">{{ $service->extension }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase text-slate-500">Diinput Oleh</dt>
                    <dd class="mt-0.5 font-semibold text-slate-800">{{ $service->creator?->name ?? 'Sistem' }}</dd>
                    <dd class="text-xs text-slate-500">Diperbarui {{ $service->updated_at?->translatedFormat('d M Y H:i') }}</dd>
                </div>
            </dl>

            <div class="border-t border-slate-100 pt-4">
                <h3 class="text-xs font-semibold uppercase text-slate-500">Keterangan Layanan</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-700">{!! nl2br(e($service->description)) !!}</p>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-4">
                <a href="{{ route('admin.services.index') }}" class="text-sm font-semibold text-slate-600 hover:text-medical-700">← Kembali</a>
                <div class="flex items-center gap-2">
                    <a href="{{ route('services.show', $service->slug) }}" target="_blank" class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50">Lihat di Publik</a>
                    <a href="{{ route('admin.services.edit', $service) }}" class="rounded-xl bg-medical-700 px-4 py-2 text-xs font-bold text-white hover:bg-medical-600">Edit</a>
                    <x-confirm-delete :action="route('admin.services.destroy', $service)" title="Hapus Layanan" message="Yakin ingin menghapus layanan ini?" class="px-4 py-2" />
                </div>
            </div>
        </div>
    </div>
@endsection
