@props(['slide' => null])

<div class="grid gap-5 md:grid-cols-2">
    <div class="md:col-span-2">
        <label for="title" class="block text-sm font-semibold text-slate-700">Judul Banner <span class="text-rose-500">*</span></label>
        <input id="title" name="title" type="text" value="{{ old('title', $slide?->title) }}" required class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-medical-600 focus:outline-none">
        @error('title')<p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
    </div>

    <div class="md:col-span-2">
        <label for="subtitle" class="block text-sm font-semibold text-slate-700">Subjudul</label>
        <textarea id="subtitle" name="subtitle" rows="3" class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-medical-600 focus:outline-none">{{ old('subtitle', $slide?->subtitle) }}</textarea>
    </div>

    <div>
        <label for="cta_label" class="block text-sm font-semibold text-slate-700">Label Tombol (CTA)</label>
        <input id="cta_label" name="cta_label" type="text" value="{{ old('cta_label', $slide?->cta_label ?? 'Lihat Jadwal Layanan') }}" class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-medical-600 focus:outline-none">
    </div>

    <div>
        <label for="cta_url" class="block text-sm font-semibold text-slate-700">Tautan Tombol</label>
        <input id="cta_url" name="cta_url" type="text" value="{{ old('cta_url', $slide?->cta_url ?? '/layanan') }}" class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-medical-600 focus:outline-none">
    </div>

    <div>
        <label for="sort_order" class="block text-sm font-semibold text-slate-700">Urutan Tampil</label>
        <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $slide?->sort_order ?? 1) }}" class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-medical-600 focus:outline-none">
    </div>

    <div class="flex items-end pb-2.5">
        <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700 cursor-pointer">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $slide?->is_active ?? true)) class="h-4 w-4 rounded border-slate-300 text-health-600">
            Tampilkan di Beranda
        </label>
    </div>

    <div class="md:col-span-2">
        <x-image-upload
            name="image"
            label="Gambar Banner Hero"
            :current-url="$slide?->image ? $slide->image_url : null"
        />
    </div>
</div>
