@extends('layouts.admin')

@section('title', 'Edit Fasilitas')
@section('page_title', 'Edit Fasilitas')

@section('content')
    <div class="mx-auto max-w-4xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        <form method="POST" action="{{ route('admin.facilities.update', $facility) }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')
            @include('admin.facilities._form', ['facility' => $facility])
            <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-5">
                <a href="{{ route('admin.facilities.index') }}" class="rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
                <button type="submit" class="rounded-xl bg-medical-700 px-6 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-medical-600 cursor-pointer">Perbarui Fasilitas</button>
            </div>
        </form>
    </div>
@endsection
