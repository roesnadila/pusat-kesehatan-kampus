@props(['announcement' => null])

<div class="grid gap-5 md:grid-cols-2">
    <div class="md:col-span-2">
        <label for="title" class="block text-sm font-semibold text-slate-700">Judul Pengumuman <span class="text-rose-500">*</span></label>
        <input id="title" name="title" type="text" value="{{ old('title', $announcement?->title) }}" required class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-medical-600 focus:outline-none">
        @error('title')<p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="slug" class="block text-sm font-semibold text-slate-700">Slug URL (opsional)</label>
        <input id="slug" name="slug" type="text" value="{{ old('slug', $announcement?->slug) }}" class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-medical-600 focus:outline-none" placeholder="Otomatis dari judul">
        @error('slug')<p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="status" class="block text-sm font-semibold text-slate-700">Status <span class="text-rose-500">*</span></label>
        <select id="status" name="status" required class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-medical-600 focus:outline-none">
            <option value="published" @selected(old('status', $announcement?->status ?? 'published') === 'published')>Terbit</option>
            <option value="draft" @selected(old('status', $announcement?->status) === 'draft')>Draft</option>
        </select>
        @error('status')<p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="published_at" class="block text-sm font-semibold text-slate-700">Tanggal Publikasi</label>
        <input id="published_at" name="published_at" type="datetime-local" value="{{ old('published_at', $announcement?->published_at?->format('Y-m-d\TH:i')) }}" class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-medical-600 focus:outline-none">
    </div>

    <div class="flex items-end pb-2">
        <label class="inline-flex items-center gap-2.5 text-sm font-semibold text-slate-700 cursor-pointer">
            <input type="checkbox" name="is_pinned" value="1" @checked(old('is_pinned', $announcement?->is_pinned)) class="h-4 w-4 rounded border-slate-300 text-medical-700 focus:ring-medical-600">
            Sematkan sebagai Pengumuman Penting
        </label>
    </div>

    <div class="md:col-span-2">
        <label for="summary" class="block text-sm font-semibold text-slate-700">Ringkasan Singkat</label>
        <textarea id="summary" name="summary" rows="2" maxlength="400" class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-medical-600 focus:outline-none">{{ old('summary', $announcement?->summary) }}</textarea>
    </div>

    <div class="md:col-span-2">
        <label for="content" class="block text-sm font-semibold text-slate-700">Isi Pengumuman <span class="text-rose-500">*</span></label>
        <textarea id="content" name="content" rows="7" required class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm leading-relaxed focus:border-medical-600 focus:outline-none">{{ old('content', $announcement?->content) }}</textarea>
        @error('content')<p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
    </div>

    <div class="md:col-span-2">
        <x-image-upload
            name="image"
            label="Gambar Lampiran (opsional)"
            :current-url="$announcement?->image_url"
            :allow-remove="(bool) ($announcement?->image)"
        />
    </div>
</div>
