@extends('layouts.guest')

@section('title', 'Login Dashboard')

@section('content')
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        <div class="mb-6 text-center">
            <h1 class="text-2xl font-extrabold text-slate-900">Masuk ke Dashboard</h1>
            <p class="mt-1.5 text-sm text-slate-600">Kelola jadwal layanan, artikel edukasi, dan informasi Pusat Kesehatan Kampus.</p>
        </div>

        @if ($errors->any())
            <div class="mb-5 rounded-xl bg-rose-50 px-4 py-3 text-sm text-rose-700 ring-1 ring-rose-200">
                <p class="font-semibold">{{ $errors->first() }}</p>
            </div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-sm font-semibold text-slate-700">Alamat Email</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="email"
                    placeholder="nama@puskesmas-kampus.test"
                    class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-medical-600 focus:outline-none focus:ring-2 focus:ring-medical-600/20"
                >
            </div>

            <div x-data="{ show: false }">
                <label for="password" class="block text-sm font-semibold text-slate-700">Password</label>
                <div class="relative mt-1.5">
                    <input
                        id="password"
                        :type="show ? 'text' : 'password'"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="Masukkan password"
                        class="block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 pr-11 text-sm text-slate-900 placeholder:text-slate-400 focus:border-medical-600 focus:outline-none focus:ring-2 focus:ring-medical-600/20"
                    >
                    <button
                        type="button"
                        @click="show = !show"
                        class="absolute inset-y-0 right-0 flex items-center px-3 text-slate-500 hover:text-slate-700 cursor-pointer"
                        aria-label="Tampilkan atau sembunyikan password"
                    >
                        <svg x-show="!show" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <svg x-show="show" x-cloak class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-between pt-1">
                <label class="inline-flex items-center gap-2 text-sm text-slate-600 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-medical-700 focus:ring-medical-600">
                    Ingat saya
                </label>
            </div>

            <button
                type="submit"
                class="w-full rounded-xl bg-medical-700 px-4 py-3 text-sm font-bold text-white shadow-sm hover:bg-medical-600 transition cursor-pointer"
            >
                Masuk ke Dashboard
            </button>
        </form>

        <div class="mt-6 rounded-xl bg-medical-50 p-3.5 text-xs text-medical-900 ring-1 ring-medical-100">
            <p class="font-semibold">Akses Terbatas Admin &amp; Editor</p>
            <p class="mt-1 text-slate-600 leading-relaxed">
                Gunakan akun resmi Admin atau Editor yang telah diberikan. Pengguna dengan role Editor tidak diizinkan mengakses manajemen pengguna (HTTP 403 Forbidden).
            </p>
        </div>
    </div>
@endsection
