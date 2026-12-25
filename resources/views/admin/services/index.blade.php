@extends('layouts.admin')

@section('title', 'Manajemen Jadwal Layanan')
@section('page_title', 'Manajemen Jadwal Layanan')

@section('content')
    <div class="space-y-5">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-sm text-slate-600">Kelola daftar jenis layanan kesehatan, tenaga kesehatan, hari, jam, lokasi, dan status aktif.</p>
            <a href="{{ route('admin.services.create') }}" class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-medical-700 px-4 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-medical-600 transition">
                + Tambah Layanan
            </a>
        </div>

        <form method="GET" action="{{ route('admin.services.index') }}" class="grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm md:grid-cols-12">
            <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama layanan, petugas, atau lokasi..." class="md:col-span-5 rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-medical-600 focus:outline-none">
            <select name="hari" class="md:col-span-3 rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-medical-600 focus:outline-none">
                <option value="">Semua Hari</option>
                @foreach ($days as $dayOption)
                    <option value="{{ $dayOption }}" @selected(strcasecmp($day, $dayOption) === 0)>{{ $dayOption }}</option>
                @endforeach
            </select>
            <select name="status" class="md:col-span-2 rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-medical-600 focus:outline-none">
                <option value="">Semua Status</option>
                <option value="active" @selected($status === 'active')>Aktif</option>
                <option value="inactive" @selected($status === 'inactive')>Tidak Aktif</option>
            </select>
            <div class="flex items-center gap-2 md:col-span-2">
                <button type="submit" class="flex-1 rounded-xl bg-medical-700 px-3 py-2 text-sm font-bold text-white hover:bg-medical-600 cursor-pointer">Filter</button>
                <a href="{{ route('admin.services.index') }}" class="text-xs font-semibold text-slate-600 hover:text-medical-700">Reset</a>
            </div>
        </form>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-medical-50 text-xs font-bold uppercase tracking-wider text-medical-900">
                        <tr>
                            <th class="px-5 py-3.5">Layanan</th>
                            <th class="px-5 py-3.5">Petugas</th>
                            <th class="px-5 py-3.5">Hari &amp; Jam</th>
                            <th class="px-5 py-3.5">Lokasi</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($services as $service)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-4">
                                    <a href="{{ route('admin.services.show', $service) }}" class="font-bold text-slate-900 hover:text-medical-700">{{ $service->name }}</a>
                                    <p class="text-[11px] text-slate-400">/{{ $service->slug }}</p>
                                </td>
                                <td class="px-5 py-4">
                                    <p class="font-medium text-slate-800">{{ $service->staff_name }}</p>
                                    <p class="text-xs text-slate-500">{{ $service->staff_role }}</p>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <p class="font-medium text-slate-800">{{ $service->service_day }}</p>
                                    <p class="text-xs text-slate-500">{{ $service->time_range }}</p>
                                </td>
                                <td class="px-5 py-4 text-slate-700">
                                    {{ $service->location }}
                                    @if ($service->extension)
                                        <span class="block text-xs text-slate-400">{{ $service->extension }}</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4"><x-status-badge :status="$service->status" :pulse="$service->isActive()" /></td>
                                <td class="px-5 py-4 text-right whitespace-nowrap space-x-1">
                                    <a href="{{ route('admin.services.show', $service) }}" class="inline-flex rounded-lg bg-slate-100 px-2.5 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-200">Lihat</a>
                                    <a href="{{ route('admin.services.edit', $service) }}" class="inline-flex rounded-lg bg-medical-50 px-2.5 py-1.5 text-xs font-semibold text-medical-700 hover:bg-medical-100">Edit</a>
                                    <x-confirm-delete :action="route('admin.services.destroy', $service)" title="Hapus Layanan" message="Yakin ingin menghapus jadwal '{{ $service->name }}'?" />
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-5 py-10 text-center text-slate-500">Belum ada data jadwal layanan yang sesuai.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div>{{ $services->links() }}</div>
    </div>
@endsection
