@extends('layouts.public')

@section('title', 'Profil — Portal Pusat Kesehatan Kampus')

@section('content')
    <section class="bg-gradient-to-br from-medical-50 via-white to-health-50 border-b border-slate-200/70">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <nav class="text-xs font-semibold text-slate-500" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-medical-700">Beranda</a>
                <span class="mx-2">/</span>
                <span class="text-medical-700">Profil</span>
            </nav>
            <h1 class="mt-3 text-3xl font-extrabold text-slate-900 sm:text-4xl">Profil Pusat Kesehatan Kampus</h1>
            <p class="mt-3 max-w-3xl text-base text-slate-600 leading-relaxed">
                Mengenal sejarah, visi dan misi, tujuan pelayanan, serta tim tenaga kesehatan yang siap mendampingi kesehatan mahasiswa dan civitas akademika.
            </p>
        </div>
    </section>

    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 space-y-12">
        {{-- Sejarah --}}
        <section class="grid gap-8 lg:grid-cols-12 items-center">
            <div class="lg:col-span-6 space-y-4">
                <span class="inline-block rounded-full bg-medical-50 px-3 py-1 text-xs font-bold uppercase tracking-wider text-medical-700">Sejarah</span>
                <h2 class="text-2xl font-extrabold text-slate-900 sm:text-3xl">Perjalanan Pelayanan Kesehatan Kampus</h2>
                <p class="text-sm sm:text-base leading-relaxed text-slate-600">
                    Pusat Kesehatan Kampus berdiri sebagai unit layanan kesehatan terpadu untuk menjawab kebutuhan pertolongan pertama, konsultasi medis dasar, serta promosi hidup sehat bagi seluruh mahasiswa, dosen, dan tenaga kependidikan.
                </p>
                <p class="text-sm sm:text-base leading-relaxed text-slate-600">
                    Berawal dari ruang P3K sederhana, kini Pusat Kesehatan Kampus berkembang menjadi fasilitas pelayanan modern yang memiliki {{ $serviceCount }} layanan aktif mencakup Poli Umum, Poli Gigi, Konseling Kesehatan Mental, Gizi Mahasiswa, hingga Apotek Mini kampus.
                </p>
            </div>
            <div class="lg:col-span-6">
                <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white p-2 shadow-sm">
                    <img src="{{ asset('images/hero-klinik.jpg') }}" alt="Gedung Pusat Kesehatan Kampus" class="aspect-[16/10] w-full rounded-2xl object-cover">
                </div>
            </div>
        </section>

        {{-- Visi & Misi --}}
        <section class="grid gap-6 md:grid-cols-2">
            <div class="rounded-3xl border border-medical-100 bg-medical-50/60 p-6 sm:p-8">
                <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-medical-700 text-white shadow-sm">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><circle cx="12" cy="12" r="3"/></svg>
                </span>
                <h2 class="mt-4 text-2xl font-extrabold text-slate-900">Visi</h2>
                <p class="mt-3 text-base leading-relaxed text-slate-700">
                    Menjadi Pusat Kesehatan Kampus yang unggul, ramah, terpercaya, dan responsif dalam mewujudkan lingkungan belajar yang sehat, aman, serta produktif bagi seluruh civitas akademika.
                </p>
            </div>

            <div class="rounded-3xl border border-health-100 bg-health-50/60 p-6 sm:p-8">
                <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-health-600 text-white shadow-sm">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
                <h2 class="mt-4 text-2xl font-extrabold text-slate-900">Misi</h2>
                <ul class="mt-3 space-y-2.5 text-sm sm:text-base text-slate-700 list-disc list-inside leading-relaxed">
                    <li>Menyediakan pelayanan kesehatan promotif, preventif, dan kuratif dasar yang berkualitas.</li>
                    <li>Menyampaikan informasi jadwal dokter dan tenaga kesehatan secara transparan dan mutakhir.</li>
                    <li>Menghadirkan edukasi kesehatan fisik dan mental melalui artikel berbasis bukti medis.</li>
                    <li>Memastikan kesiapsiagaan P3K dan sistem rujukan darurat kampus yang cepat.</li>
                </ul>
            </div>
        </section>

        {{-- Tujuan Pelayanan --}}
        <section>
            <h2 class="text-2xl font-extrabold text-slate-900">Tujuan Pelayanan</h2>
            <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ([
                    ['title' => 'Akses Mudah', 'desc' => 'Memudahkan mahasiswa mengetahui jadwal praktik dan ketersediaan layanan tanpa antre informasi.'],
                    ['title' => 'Deteksi Dini', 'desc' => 'Mendorong skrining kesehatan berkala untuk mencegah penyakit menular maupun kelelahan studi.'],
                    ['title' => 'Dukungan Mental', 'desc' => 'Menyediakan ruang aman bagi konseling kesehatan mental dan manajemen stres akademik.'],
                    ['title' => 'Edukasi Berkelanjutan', 'desc' => 'Menumbuhkan kesadaran gizi seimbang, kebersihan diri, dan tanggap darurat P3K.'],
                ] as $goal)
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <h3 class="text-base font-bold text-medical-700">{{ $goal['title'] }}</h3>
                        <p class="mt-2 text-sm text-slate-600 leading-relaxed">{{ $goal['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Struktur Organisasi --}}
        <section>
            <div class="mb-6">
                <span class="text-xs font-bold uppercase tracking-wider text-health-600">Tim Kami</span>
                <h2 class="mt-1 text-2xl font-extrabold text-slate-900">Struktur Organisasi &amp; Tenaga Kesehatan</h2>
            </div>

            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach (config('site.organization', []) as $member)
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm flex items-start gap-4">
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-medical-700 to-health-600 text-sm font-extrabold text-white">
                            {{ strtoupper(substr(preg_replace('/^(dr\.|drg\.|Ns\.|apt\.)\s*/i', '', $member['name']), 0, 2)) }}
                        </span>
                        <div class="min-w-0">
                            <h3 class="text-sm font-bold text-slate-900">{{ $member['name'] }}</h3>
                            <p class="text-xs font-semibold text-medical-700 mt-0.5">{{ $member['role'] }}</p>
                            <p class="text-xs text-slate-500 mt-1">{{ $member['unit'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </div>
@endsection
