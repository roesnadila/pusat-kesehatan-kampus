@props(['name' => 'image', 'label' => 'Gambar', 'currentUrl' => null, 'allowRemove' => false, 'hint' => 'Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.'])

<div
    x-data="{
        previewUrl: @js($currentUrl),
        fileName: '',
        handleFile(event) {
            const file = event.target.files[0];
            if (!file) return;
            this.fileName = file.name;
            const reader = new FileReader();
            reader.onload = (e) => { this.previewUrl = e.target.result; };
            reader.readAsDataURL(file);
        }
    }"
    class="space-y-2.5"
>
    <label for="{{ $name }}" class="block text-sm font-semibold text-slate-700">{{ $label }}</label>

    <div class="flex flex-col gap-4 rounded-xl border border-dashed border-slate-300 bg-slate-50 p-4 sm:flex-row sm:items-center">
        <div class="h-24 w-36 shrink-0 overflow-hidden rounded-lg bg-white ring-1 ring-slate-200 flex items-center justify-center">
            <template x-if="previewUrl">
                <img :src="previewUrl" alt="Preview gambar" class="h-full w-full object-cover">
            </template>
            <template x-if="!previewUrl">
                <div class="text-center text-xs text-slate-400 px-2">
                    <svg class="mx-auto mb-1 h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25z"/>
                    </svg>
                    Belum ada foto
                </div>
            </template>
        </div>

        <div class="min-w-0 flex-1 space-y-2">
            <input
                type="file"
                id="{{ $name }}"
                name="{{ $name }}"
                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                @change="handleFile($event)"
                class="block w-full text-sm text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-medical-700 file:px-3.5 file:py-2 file:text-xs file:font-semibold file:text-white hover:file:bg-medical-600 file:cursor-pointer"
            >
            <p class="text-xs text-slate-500">{{ $hint }}</p>
            <p x-show="fileName" x-cloak class="text-xs font-medium text-health-700" x-text="'File dipilih: ' + fileName"></p>

            @if ($allowRemove && $currentUrl)
                <label class="inline-flex items-center gap-2 text-xs font-medium text-rose-700 cursor-pointer pt-1">
                    <input type="checkbox" name="remove_image" value="1" class="rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                    Hapus gambar saat ini
                </label>
            @endif
        </div>
    </div>

    @error($name)
        <p class="text-xs font-medium text-rose-600">{{ $message }}</p>
    @enderror
</div>
