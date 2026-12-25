@extends('layouts.admin')

@section('title', 'Profil Saya')
@section('page_title', 'Profil Saya')

@section('content')
    <div class="mx-auto max-w-3xl space-y-6">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <div class="flex items-center gap-4 border-b border-slate-100 pb-5 mb-5">
                <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-medical-700 to-health-600 text-lg font-extrabold text-white">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </span>
                <div>
                    <h2 class="text-lg font-extrabold text-slate-900">{{ $user->name }}</h2>
                    <p class="text-xs font-semibold text-medical-700">Role: {{ $user->roleLabel() }}</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.profile.update') }}" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label for="name" class="block text-sm font-semibold text-slate-700">Nama Lengkap</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-medical-600 focus:outline-none">
                    @error('name')<p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700">Alamat Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-medical-600 focus:outline-none">
                    @error('email')<p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="phone" class="block text-sm font-semibold text-slate-700">Nomor Telepon</label>
                    <input id="phone" name="phone" type="text" value="{{ old('phone', $user->phone) }}" class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-medical-600 focus:outline-none">
                </div>
                <div class="pt-2">
                    <button type="submit" class="rounded-xl bg-medical-700 px-5 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-medical-600 cursor-pointer">Simpan Profil</button>
                </div>
            </form>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <h2 class="text-base font-bold text-slate-900 mb-4">Ganti Password</h2>
            <form method="POST" action="{{ route('admin.profile.password') }}" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label for="current_password" class="block text-sm font-semibold text-slate-700">Password Saat Ini</label>
                    <input id="current_password" name="current_password" type="password" required class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-medical-600 focus:outline-none">
                    @error('current_password')<p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-700">Password Baru</label>
                    <input id="password" name="password" type="password" required class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-medical-600 focus:outline-none">
                    @error('password')<p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-slate-700">Konfirmasi Password Baru</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-medical-600 focus:outline-none">
                </div>
                <div class="pt-2">
                    <button type="submit" class="rounded-xl bg-health-600 px-5 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-health-700 cursor-pointer">Perbarui Password</button>
                </div>
            </form>
        </div>
    </div>
@endsection
