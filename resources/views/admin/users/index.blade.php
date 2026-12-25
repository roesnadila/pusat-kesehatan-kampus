@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')
@section('page_title', 'Manajemen Pengguna & Role')

@section('content')
    <div class="space-y-5">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-2">
                <span class="rounded-full bg-health-50 px-2.5 py-0.5 text-[11px] font-bold uppercase text-health-700 ring-1 ring-health-200">Khusus Admin</span>
                <p class="text-sm text-slate-600">Kelola akun dan hak akses (role <code>admin</code> / <code>editor</code>).</p>
            </div>
            <a href="{{ route('admin.users.create') }}" class="inline-flex items-center justify-center rounded-xl bg-medical-700 px-4 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-medical-600 transition">
                + Tambah Pengguna
            </a>
        </div>

        <form method="GET" action="{{ route('admin.users.index') }}" class="grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm md:grid-cols-12">
            <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama atau email pengguna..." class="md:col-span-7 rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-medical-600 focus:outline-none">
            <select name="role" class="md:col-span-3 rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-medical-600 focus:outline-none">
                <option value="">Semua Role</option>
                <option value="admin" @selected($role === 'admin')>Admin</option>
                <option value="editor" @selected($role === 'editor')>Editor</option>
            </select>
            <div class="flex items-center gap-2 md:col-span-2">
                <button type="submit" class="flex-1 rounded-xl bg-medical-700 px-3 py-2 text-sm font-bold text-white hover:bg-medical-600 cursor-pointer">Filter</button>
                <a href="{{ route('admin.users.index') }}" class="text-xs font-semibold text-slate-600 hover:text-medical-700">Reset</a>
            </div>
        </form>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-medical-50 text-xs font-bold uppercase tracking-wider text-medical-900">
                        <tr>
                            <th class="px-5 py-3.5">Pengguna</th>
                            <th class="px-5 py-3.5">Role</th>
                            <th class="px-5 py-3.5">Telepon</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($users as $account)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-4">
                                    <p class="font-bold text-slate-900">{{ $account->name }} @if ($account->id === auth()->id()) <span class="text-[11px] font-medium text-medical-700">(Anda)</span> @endif</p>
                                    <p class="text-xs text-slate-500">{{ $account->email }}</p>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $account->isAdmin() ? 'bg-medical-100 text-medical-800' : 'bg-sky-50 text-sky-700' }}">
                                        {{ $account->roleLabel() }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-xs text-slate-600">{{ $account->phone ?: '-' }}</td>
                                <td class="px-5 py-4"><x-status-badge :status="$account->is_active" /></td>
                                <td class="px-5 py-4 text-right whitespace-nowrap space-x-1">
                                    <a href="{{ route('admin.users.edit', $account) }}" class="inline-flex rounded-lg bg-medical-50 px-2.5 py-1.5 text-xs font-semibold text-medical-700 hover:bg-medical-100">Edit</a>
                                    @if ($account->id !== auth()->id())
                                        <x-confirm-delete :action="route('admin.users.destroy', $account)" title="Hapus Pengguna" message="Yakin ingin menghapus akun '{{ $account->name }}'?" />
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-5 py-10 text-center text-slate-500">Tidak ada pengguna ditemukan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div>{{ $users->links() }}</div>
    </div>
@endsection
