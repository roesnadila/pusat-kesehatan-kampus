@props(['service' => null])

@php
    $startVal = old('start_time', $service ? substr((string) $service->start_time, 0, 5) : '08:00');
    $endVal = old('end_time', $service ? substr((string) $service->end_time, 0, 5) : '15:00');
@endphp

<div class="grid gap-5 md:grid-cols-2">
    <div class="md:col-span-2">
        <label for="name" class="block text-sm font-semibold text-slate-700">Nama Layanan <span class="text-rose-500">*</span></label>
        <input id="name" name="name" type="text" value="{{ old('name', $service?->name) }}" required class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-medical-600 focus:outline-none focus:ring-2 focus:ring-medical-600/20" placeholder="Contoh: Poli Umum">
        @error('name')<p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="slug" class="block text-sm font-semibold text-slate-700">Slug URL (opsional)</label>
        <input id="slug" name="slug" type="text" value="{{ old('slug', $service?->slug) }}" class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-medical-600 focus:outline-none focus:ring-2 focus:ring-medical-600/20" placeholder="Otomatis dari nama jika dikosongkan">
        @error('slug')<p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="status" class="block text-sm font-semibold text-slate-700">Status Layanan <span class="text-rose-500">*</span></label>
        <select id="status" name="status" required class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-medical-600 focus:outline-none">
            <option value="active" @selected(old('status', $service?->status ?? 'active') === 'active')>Aktif</option>
            <option value="inactive" @selected(old('status', $service?->status) === 'inactive')>Tidak Aktif</option>
        </select>
        @error('status')<p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="staff_name" class="block text-sm font-semibold text-slate-700">Nama Petugas / Dokter <span class="text-rose-500">*</span></label>
        <input id="staff_name" name="staff_name" type="text" value="{{ old('staff_name', $service?->staff_name) }}" required class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-medical-600 focus:outline-none" placeholder="Contoh: dr. Nadia Larasati, M.Kes.">
        @error('staff_name')<p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="staff_role" class="block text-sm font-semibold text-slate-700">Profesi / Jabatan</label>
        <input id="staff_role" name="staff_role" type="text" value="{{ old('staff_role', $service?->staff_role) }}" class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-medical-600 focus:outline-none" placeholder="Contoh: Dokter Umum">
        @error('staff_role')<p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="service_day" class="block text-sm font-semibold text-slate-700">Hari Pelayanan <span class="text-rose-500">*</span></label>
        <input id="service_day" name="service_day" type="text" value="{{ old('service_day', $service?->service_day) }}" required class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-medical-600 focus:outline-none" placeholder="Contoh: Senin – Jumat">
        @error('service_day')<p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
    </div>

    <div class="grid grid-cols-2 gap-3">
        <div>
            <label for="start_time" class="block text-sm font-semibold text-slate-700">Jam Mulai <span class="text-rose-500">*</span></label>
            <input id="start_time" name="start_time" type="time" value="{{ $startVal }}" required class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-medical-600 focus:outline-none">
            @error('start_time')<p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="end_time" class="block text-sm font-semibold text-slate-700">Jam Selesai <span class="text-rose-500">*</span></label>
            <input id="end_time" name="end_time" type="time" value="{{ $endVal }}" required class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-medical-600 focus:outline-none">
            @error('end_time')<p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
        </div>
    </div>

    <div>
        <label for="location" class="block text-sm font-semibold text-slate-700">Lokasi Ruangan <span class="text-rose-500">*</span></label>
        <input id="location" name="location" type="text" value="{{ old('location', $service?->location) }}" required class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-medical-600 focus:outline-none" placeholder="Contoh: Ruang Poli 1 (Lantai 1)">
        @error('location')<p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="extension" class="block text-sm font-semibold text-slate-700">Nomor Ekstensi (opsional)</label>
        <input id="extension" name="extension" type="text" value="{{ old('extension', $service?->extension) }}" class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-medical-600 focus:outline-none" placeholder="Contoh: Ext. 101">
        @error('extension')<p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
    </div>

    <div class="md:col-span-2">
        <label for="description" class="block text-sm font-semibold text-slate-700">Keterangan Layanan <span class="text-rose-500">*</span></label>
        <textarea id="description" name="description" rows="4" required class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-medical-600 focus:outline-none" placeholder="Jelaskan cakupan pemeriksaan, persyaratan, atau informasi penting layanan ini...">{{ old('description', $service?->description) }}</textarea>
        @error('description')<p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
    </div>
</div>
