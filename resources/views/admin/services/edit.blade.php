@extends('layouts.admin')

@section('title', 'Edit Jadwal Layanan')
@section('page_title', 'Edit Jadwal Layanan')

@section('content')
    <div class="mx-auto max-w-4xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        <form method="POST" action="{{ route('admin.services.update', $service) }}" class="space-y-6">
            @csrf
            @method('PUT')
            @include('admin.services._form', ['service' => $service])
            <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-5">
                <a href="{{ route('admin.services.index') }}" class="rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
                <button type="submit" class="rounded-xl bg-medical-700 px-6 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-medical-600 cursor-pointer">Perbarui Layanan</button>
            </div>
        </form>
    </div>
@endsection
