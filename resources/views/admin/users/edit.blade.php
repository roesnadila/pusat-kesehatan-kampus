@extends('layouts.admin')

@section('title', 'Edit Pengguna')
@section('page_title', 'Edit Pengguna & Role')

@section('content')
    <div class="mx-auto max-w-3xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-6">
            @csrf
            @method('PUT')
            @include('admin.users._form', ['user' => $user])
            <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-5">
                <a href="{{ route('admin.users.index') }}" class="rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-700">Batal</a>
                <button type="submit" class="rounded-xl bg-medical-700 px-6 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-medical-600 cursor-pointer">Perbarui Pengguna</button>
            </div>
        </form>
    </div>
@endsection
