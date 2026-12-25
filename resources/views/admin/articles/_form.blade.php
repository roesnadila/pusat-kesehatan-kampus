@props(['article' => null, 'categories' => []])

@php
    $publishedVal = old('published_at', $article?->published_at?->format('Y-m-d\TH:i'));
@endphp

<div class="grid gap-5 md:grid-cols-2">
    <div class="md:col-span-2">
        <label for="title" class="block text-sm font-semibold text-slate-700">Judul Artikel <span class="text-rose-500">*</span></label>
        <input id="title" name="title" type="text" value="{{ old('title', $article?->title) }}" required class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-medical-600 focus:outline-none" placeholder="Masukkan judul artikel edukasi kesehatan">
        @error('title')<p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="slug" class="block text-sm font-semibold text-slate-700">Slug URL (opsional)</label>
        <input id="slug" name="slug" type="text" value="{{ old('slug', $article?->slug) }}" class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-medical-600 focus:outline-none" placeholder="Otomatis dari judul jika dikosongkan">
        @error('slug')<p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="category" class="block text-sm font-semibold text-slate-700">Kategori <span class="text-rose-500">*</span></label>
        <input id="category" name="category" list="article-categories" value="{{ old('category', $article?->category) }}" required class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-medical-600 focus:outline-none" placeholder="Pilih atau ketik kategori">
        <datalist id="article-categories">
            @foreach ($categories as $cat)
                <option value="{{ $cat }}"></option>
            @endforeach
        </datalist>
        @error('category')<p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="status" class="block text-sm font-semibold text-slate-700">Status <span class="text-rose-500">*</span></label>
        <select id="status" name="status" required class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-medical-600 focus:outline-none">
            <option value="published" @selected(old('status', $article?->status ?? 'published') === 'published')>Terbit (Publik)</option>
            <option value="draft" @selected(old('status', $article?->status) === 'draft')>Draft (Tersembunyi)</option>
        </select>
        @error('status')<p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="published_at" class="block text-sm font-semibold text-slate-700">Tanggal Publikasi</label>
        <input id="published_at" name="published_at" type="datetime-local" value="{{ $publishedVal }}" class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-medical-600 focus:outline-none">
        @error('published_at')<p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
    </div>

    <div class="md:col-span-2">
        <label for="excerpt" class="block text-sm font-semibold text-slate-700">Ringkasan (Excerpt) <span class="text-rose-500">*</span></label>
        <textarea id="excerpt" name="excerpt" rows="2" maxlength="500" required class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-medical-600 focus:outline-none" placeholder="Ringkasan singkat 1–2 kalimat yang tampil pada kartu artikel">{{ old('excerpt', $article?->excerpt) }}</textarea>
        @error('excerpt')<p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
    </div>

    <div class="md:col-span-2">
        <label for="content" class="block text-sm font-semibold text-slate-700">Isi Artikel <span class="text-rose-500">*</span></label>
        <textarea id="content" name="content" rows="9" required class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm leading-relaxed focus:border-medical-600 focus:outline-none" placeholder="Tulis isi artikel kesehatan lengkap (pisahkan paragraf dengan baris kosong)...">{{ old('content', $article?->content) }}</textarea>
        @error('content')<p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
    </div>

    <div class="md:col-span-2">
        <x-image-upload
            name="image"
            label="Gambar Utama Artikel"
            :current-url="$article?->image ? $article->image_url : null"
            :allow-remove="(bool) ($article?->image)"
        />
    </div>
</div>
