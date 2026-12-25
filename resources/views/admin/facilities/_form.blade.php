@props(['facility' => null])

<div class="grid gap-5 md:grid-cols-2">
    <div class="md:col-span-2">
        <label for="name" class="block text-sm font-semibold text-slate-700">Nama Fasilitas <span class="text-rose-500">*</span></label>
        <input id="name" name="name" type="text" value="{{ old('name', $facility?->name) }}" required class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-medical-600 focus:outline-none">
        @error('name')<p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="slug" class="block text-sm font-semibold text-slate-700">Slug URL (opsional)</label>
        <input id="slug" name="slug" type="text" value="{{ old('slug', $facility?->slug) }}" class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-medical-600 focus:outline-none">
        @error('slug')<p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="location" class="block text-sm font-semibold text-slate-700">Lokasi Ruangan</label>
        <input id="location" name="location" type="text" value="{{ old('location', $facility?->location) }}" class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-medical-600 focus:outline-none" placeholder="Contoh: Lantai 1 — Ruang 101">
    </div>

    <div>
        <label for="capacity" class="block text-sm font-semibold text-slate-700">Kapasitas / Keterangan Unit</label>
        <input id="capacity" name="capacity" type="text" value="{{ old('capacity', $facility?->capacity) }}" class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-medical-600 focus:outline-none" placeholder="Contoh: 3 bed observasi">
    </div>

    <div class="grid grid-cols-2 gap-3 items-end">
        <div>
            <label for="sort_order" class="block text-sm font-semibold text-slate-700">Urutan Tampil</label>
            <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $facility?->sort_order ?? 0) }}" class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-medical-600 focus:outline-none">
        </div>
        <label class="inline-flex items-center gap-2 pb-2.5 text-sm font-semibold text-slate-700 cursor-pointer">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $facility?->is_active ?? true)) class="h-4 w-4 rounded border-slate-300 text-health-600 focus:ring-health-600">
            Tampil Aktif
        </label>
    </div>

    <div class="md:col-span-2">
        <label for="description" class="block text-sm font-semibold text-slate-700">Deskripsi Fasilitas <span class="text-rose-500">*</span></label>
        <textarea id="description" name="description" rows="4" required class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-medical-600 focus:outline-none">{{ old('description', $facility?->description) }}</textarea>
        @error('description')<p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
    </div>

    <div class="md:col-span-2">
        <x-image-upload
            name="image"
            label="Foto Fasilitas"
            :current-url="$facility?->image ? $facility->image_url : null"
            :allow-remove="(bool) ($facility?->image)"
        />
    </div>
</div>
