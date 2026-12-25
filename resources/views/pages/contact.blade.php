@extends('layouts.public')

@section('title', 'Kontak — Portal Pusat Kesehatan Kampus')

@section('content')
    <section class="bg-gradient-to-br from-medical-50 via-white to-health-50 border-b border-slate-200/70">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <nav class="text-xs font-semibold text-slate-500" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-medical-700">Beranda</a>
                <span class="mx-2">/</span>
                <span class="text-medical-700">Kontak</span>
            </nav>
            <h1 class="mt-3 text-3xl font-extrabold text-slate-900 sm:text-4xl">Kontak &amp; Jam Operasional</h1>
            <p class="mt-3 max-w-2xl text-base text-slate-600">
                Hubungi kami untuk informasi layanan kesehatan, konfirmasi jadwal dokter, atau penanganan darurat P3K di lingkungan kampus.
            </p>
        </div>
    </section>

    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-medical-50 text-medical-700">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-6-5.686-6-10a6 6 0 1112 0c0 4.314-6 10-6 10z"/><circle cx="12" cy="11" r="2"/></svg>
                </span>
                <h2 class="mt-4 text-base font-bold text-slate-900">Alamat</h2>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ config('site.address') }}, {{ config('site.city') }}</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-health-50 text-health-700">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>
                </span>
                <h2 class="mt-4 text-base font-bold text-slate-900">Telepon</h2>
                <p class="mt-2 text-sm text-slate-600">Resepsionis: <strong class="text-slate-900">{{ config('site.phone') }}</strong></p>
                <p class="mt-1 text-sm text-rose-700">Darurat P3K: <strong>{{ config('site.emergency_phone') }}</strong></p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-sky-50 text-sky-700">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                </span>
                <h2 class="mt-4 text-base font-bold text-slate-900">Email Resmi</h2>
                <p class="mt-2 text-sm text-medical-700 font-semibold break-all">{{ config('site.email') }}</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
                <h2 class="mt-4 text-base font-bold text-slate-900">Siaga Darurat</h2>
                <p class="mt-2 text-sm text-slate-600">Penanganan pertama cedera ringan dan evakuasi di area kampus dilayani selama jam operasional aktif.</p>
            </div>
        </div>

        <div class="mt-8 grid gap-6 lg:grid-cols-12">
            <div class="lg:col-span-6 rounded-3xl border border-slate-200 bg-white p-6 sm:p-8 shadow-sm">
                <h2 class="text-xl font-extrabold text-slate-900">Jam Operasional Pelayanan</h2>
                <ul class="mt-5 divide-y divide-slate-100 text-sm">
                    @foreach (config('site.hours', []) as $row)
                        <li class="flex flex-wrap items-center justify-between gap-2 py-3.5">
                            <span class="font-semibold text-slate-700">{{ $row['day'] }}</span>
                            <span class="rounded-full bg-medical-50 px-3 py-1 text-xs font-bold text-medical-700">{{ $row['time'] }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="lg:col-span-6 rounded-3xl border border-medical-100 bg-gradient-to-br from-medical-50 to-health-50 p-6 sm:p-8 flex flex-col justify-between gap-6">
                <div>
                    <h2 class="text-xl font-extrabold text-slate-900">Panduan Kunjungan Cepat</h2>
                    <ol class="mt-4 space-y-3 text-sm text-slate-700 list-decimal list-inside leading-relaxed">
                        <li>Periksa ketersediaan jadwal dokter atau petugas pada halaman <a href="{{ route('services.index') }}" class="font-bold text-medical-700 underline">Layanan Kesehatan</a>.</li>
                        <li>Datang ke Gedung Layanan Kesehatan Kampus Lantai 1 dan registrasi di meja resepsionis.</li>
                        <li>Tunjukkan kartu identitas mahasiswa atau kartu pegawai aktif.</li>
                        <li>Untuk kondisi darurat, segera hubungi nomor P3K <strong>{{ config('site.emergency_phone') }}</strong>.</li>
                    </ol>
                </div>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('services.index') }}" class="rounded-xl bg-medical-700 px-5 py-2.5 text-sm font-bold text-white hover:bg-medical-600 transition">
                        Cek Jadwal Layanan
                    </a>
                    <a href="{{ route('facilities.index') }}" class="rounded-xl border border-health-600 bg-white px-5 py-2.5 text-sm font-bold text-health-700 hover:bg-health-50 transition">
                        Lihat Fasilitas
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
