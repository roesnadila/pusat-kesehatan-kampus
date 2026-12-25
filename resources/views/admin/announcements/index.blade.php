@extends('layouts.admin')

@section('title', 'Manajemen Pengumuman')
@section('page_title', 'Manajemen Pengumuman')

@section('content')
    <div class="space-y-5">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-sm text-slate-600">Kelola berita singkat dan pengumuman resmi Pusat Kesehatan Kampus.</p>
            <a href="{{ route('admin.announcements.create') }}" class="inline-flex items-center justify-center rounded-xl bg-medical-700 px-4 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-medical-600 transition">
                + Tambah Pengumuman
            </a>
        </div>

        <form method="GET" action="{{ route('admin.announcements.index') }}" class="grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm md:grid-cols-12">
            <input type="search" name="q" value="{{ $search }}" placeholder="Cari judul atau isi pengumuman..." class="md:col-span-7 rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-medical-600 focus:outline-none">
            <select name="status" class="md:col-span-3 rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-medical-600 focus:outline-none">
                <option value="">Semua Status</option>
                <option value="published" @selected($status === 'published')>Terbit</option>
                <option value="draft" @selected($status === 'draft')>Draft</option>
            </select>
            <div class="flex items-center gap-2 md:col-span-2">
                <button type="submit" class="flex-1 rounded-xl bg-medical-700 px-3 py-2 text-sm font-bold text-white hover:bg-medical-600 cursor-pointer">Filter</button>
                <a href="{{ route('admin.announcements.index') }}" class="text-xs font-semibold text-slate-600 hover:text-medical-700">Reset</a>
            </div>
        </form>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-medical-50 text-xs font-bold uppercase tracking-wider text-medical-900">
                        <tr>
                            <th class="px-5 py-3.5">Judul</th>
                            <th class="px-5 py-3.5">Penanda</th>
                            <th class="px-5 py-3.5">Tanggal</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($announcements as $item)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-4">
                                    <a href="{{ route('admin.announcements.show', $item) }}" class="font-bold text-slate-900 hover:text-medical-700">{{ $item->title }}</a>
                                    <p class="text-[11px] text-slate-400">/{{ $item->slug }}</p>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    @if ($item->is_pinned)
                                        <span class="rounded-full bg-medical-100 px-2.5 py-0.5 text-xs font-bold text-medical-800">Penting</span>
                                    @else
                                        <span class="text-xs text-slate-500">Reguler</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap text-xs text-slate-600">{{ $item->published_at?->translatedFormat('d M Y') ?? '-' }}</td>
                                <td class="px-5 py-4"><x-status-badge :status="$item->status" /></td>
                                <td class="px-5 py-4 text-right whitespace-nowrap space-x-1">
                                    <a href="{{ route('admin.announcements.show', $item) }}" class="inline-flex rounded-lg bg-slate-100 px-2.5 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-200">Lihat</a>
                                    <a href="{{ route('admin.announcements.edit', $item) }}" class="inline-flex rounded-lg bg-medical-50 px-2.5 py-1.5 text-xs font-semibold text-medical-700 hover:bg-medical-100">Edit</a>
                                    <x-confirm-delete :action="route('admin.announcements.destroy', $item)" title="Hapus Pengumuman" message="Yakin ingin menghapus pengumuman ini?" />
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-5 py-10 text-center text-slate-500">Belum ada pengumuman.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div>{{ $announcements->links() }}</div>
    </div>
@endsection
