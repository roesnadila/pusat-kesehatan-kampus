@extends('layouts.admin')

@section('title', '403 — Akses Ditolak')
@section('page_title', 'Akses Ditolak (403 Forbidden)')

@section('content')
    <div class="mx-auto max-w-lg rounded-2xl border border-rose-200 bg-white p-8 text-center shadow-sm">
        <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-rose-50 text-rose-600 ring-1 ring-rose-200">
            <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
            </svg>
        </div>
        <span class="inline-block rounded-full bg-rose-100 px-3 py-1 text-xs font-bold uppercase tracking-wider text-rose-700">
            HTTP 403 Forbidden
        </span>
        <h2 class="mt-4 text-2xl font-extrabold text-slate-900">Anda Tidak Memiliki Hak Akses</h2>
        <p class="mt-2 text-sm text-slate-600 leading-relaxed">
            {{ $exception->getMessage() ?: 'Halaman ini hanya dapat diakses oleh pengguna dengan peran Administrator.' }}
        </p>
        <div class="mt-6 flex flex-wrap justify-center gap-3">
            <a href="{{ route('admin.dashboard') }}" class="rounded-xl bg-medical-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-medical-600 transition shadow-sm">
                Kembali ke Dashboard
            </a>
            <a href="{{ route('home') }}" class="rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                Ke Beranda Publik
            </a>
        </div>
    </div>
@endsection
