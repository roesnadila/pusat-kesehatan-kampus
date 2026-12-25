@extends('layouts.public')

@section('title', 'Fasilitas Kesehatan — Portal Pusat Kesehatan Kampus')

@section('content')
    <section class="bg-gradient-to-br from-medical-50 via-white to-health-50 border-b border-slate-200/70">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <nav class="text-xs font-semibold text-slate-500" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-medical-700">Beranda</a>
                <span class="mx-2">/</span>
                <span class="text-medical-700">Fasilitas</span>
            </nav>
            <h1 class="mt-3 text-3xl font-extrabold text-slate-900 sm:text-4xl">Fasilitas Kesehatan Kampus</h1>
            <p class="mt-3 max-w-2xl text-base text-slate-600">
                Ruangan dan sarana pendukung pelayanan medis, tindakan P3K, konseling psikologis, dan apotek mini yang bersih dan nyaman.
            </p>
        </div>
    </section>

    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 space-y-8">
        <div class="grid gap-6 md:grid-cols-2">
            @forelse ($facilities as $facility)
                <article class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm flex flex-col">
                    <div class="aspect-[16/10] overflow-hidden bg-slate-100">
                        <img src="{{ $facility->image_url }}" alt="{{ $facility->name }}" class="h-full w-full object-cover">
                    </div>
                    <div class="flex flex-1 flex-col p-6">
                        <h2 class="text-xl font-bold text-slate-900">{{ $facility->name }}</h2>
                        <p class="mt-2.5 text-sm leading-relaxed text-slate-600 flex-1">{{ $facility->description }}</p>
                        <div class="mt-5 flex flex-wrap gap-3 border-t border-slate-100 pt-4 text-xs font-semibold">
                            @if ($facility->location)
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-medical-50 px-3 py-1 text-medical-700">
                                    {{ $facility->location }}
                                </span>
                            @endif
                            @if ($facility->capacity)
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-health-50 px-3 py-1 text-health-700">
                                    {{ $facility->capacity }}
                                </span>
                            @endif
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full rounded-2xl border border-slate-200 bg-white p-12 text-center text-slate-500">
                    Belum ada data fasilitas yang aktif saat ini.
                </div>
            @endforelse
        </div>

        <div>
            {{ $facilities->links() }}
        </div>
    </div>
@endsection
