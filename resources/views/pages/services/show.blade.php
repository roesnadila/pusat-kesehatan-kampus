@extends('layouts.public')

@section('title', $service->name . ' — Jadwal Layanan Kesehatan')

@section('content')
    <section class="bg-gradient-to-br from-medical-50 via-white to-health-50 border-b border-slate-200/70">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
            <nav class="text-xs font-semibold text-slate-500" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-medical-700">Beranda</a>
                <span class="mx-2">/</span>
                <a href="{{ route('services.index') }}" class="hover:text-medical-700">Layanan Kesehatan</a>
                <span class="mx-2">/</span>
                <span class="text-medical-700">{{ $service->name }}</span>
            </nav>

            <div class="mt-4 flex flex-wrap items-center gap-3">
                <x-status-badge :status="$service->status" :pulse="$service->isActive()" />
                <span class="text-xs font-semibold text-slate-500">Diperbarui {{ $service->updated_at?->translatedFormat('d M Y, H:i') }}</span>
            </div>
            <h1 class="mt-3 text-3xl font-extrabold text-slate-900 sm:text-4xl">{{ $service->name }}</h1>
        </div>
    </section>

    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="grid gap-8 lg:grid-cols-12">
            <div class="lg:col-span-8 space-y-6">
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                    <h2 class="text-xl font-bold text-slate-900">Keterangan Layanan</h2>
                    <div class="mt-4 space-y-4 text-sm sm:text-base leading-relaxed text-slate-700">
                        {!! nl2br(e($service->description)) !!}
                    </div>
                </div>

                <div class="rounded-2xl border border-medical-100 bg-medical-50/70 p-6">
                    <h2 class="text-base font-bold text-medical-900">Catatan Kunjungan</h2>
                    <ul class="mt-3 space-y-2 text-sm text-slate-700 list-disc list-inside">
                        <li>Bawa kartu identitas mahasiswa atau kartu pegawai kampus saat mendaftar.</li>
                        <li>Datang minimal 15 menit sebelum jam layanan berakhir untuk pemeriksaan awal.</li>
                        <li>Untuk keadaan darurat di luar jam reguler, hubungi layanan P3K {{ config('site.emergency_phone') }}.</li>
                    </ul>
                </div>

                <a href="{{ route('services.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-medical-700 hover:text-medical-600">
                    ← Kembali ke Daftar Jadwal Layanan
                </a>
            </div>

            <aside class="lg:col-span-4 space-y-6">
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm space-y-4">
                    <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3">Informasi Jadwal</h2>
                    <dl class="space-y-3.5 text-sm">
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Tenaga Kesehatan</dt>
                            <dd class="mt-0.5 font-bold text-slate-900">{{ $service->staff_name }}</dd>
                            @if ($service->staff_role)
                                <dd class="text-xs text-slate-600">{{ $service->staff_role }}</dd>
                            @endif
                        </div>
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Hari Pelayanan</dt>
                            <dd class="mt-0.5 font-semibold text-slate-800">{{ $service->service_day }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Jam Operasional</dt>
                            <dd class="mt-0.5 font-semibold text-medical-700">{{ $service->time_range }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Lokasi Ruangan</dt>
                            <dd class="mt-0.5 font-semibold text-slate-800">{{ $service->location }}</dd>
                            @if ($service->extension)
                                <dd class="text-xs text-slate-500">{{ $service->extension }}</dd>
                            @endif
                        </div>
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Status Layanan</dt>
                            <dd class="mt-1">
                                <x-status-badge :status="$service->status" :pulse="$service->isActive()" />
                            </dd>
                        </div>
                    </dl>
                </div>

                @if ($relatedServices->isNotEmpty())
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <h2 class="text-base font-bold text-slate-900">Layanan Terkait</h2>
                        <ul class="mt-4 space-y-3">
                            @foreach ($relatedServices as $related)
                                <li>
                                    <a href="{{ route('services.show', $related->slug) }}" class="block rounded-xl border border-slate-100 bg-slate-50 p-3 hover:border-medical-200 hover:bg-medical-50 transition">
                                        <p class="text-sm font-bold text-slate-900">{{ $related->name }}</p>
                                        <p class="text-xs text-slate-600 mt-0.5">{{ $related->service_day }} • {{ $related->time_range }}</p>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </aside>
        </div>
    </div>
@endsection
