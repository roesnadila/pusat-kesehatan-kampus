@props(['action', 'title' => 'Konfirmasi Hapus', 'message' => 'Data yang dihapus tidak dapat dikembalikan. Yakin ingin melanjutkan?', 'buttonText' => 'Hapus', 'label' => 'Hapus'])

<div x-data="{ open: false }" class="inline-block">
    <button
        type="button"
        @click="open = true"
        {{ $attributes->merge(['class' => 'inline-flex items-center gap-1 rounded-lg px-2.5 py-1.5 text-xs font-semibold text-rose-700 bg-rose-50 hover:bg-rose-100 ring-1 ring-inset ring-rose-200 transition cursor-pointer']) }}
    >
        {{ $slot->isEmpty() ? $buttonText : $slot }}
    </button>

    <div
        x-show="open"
        x-cloak
        x-transition.opacity
        class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4 backdrop-blur-xs"
        @keydown.escape.window="open = false"
        role="dialog"
        aria-modal="true"
    >
        <div
            @click.outside="open = false"
            x-transition
            class="w-full max-w-md rounded-2xl bg-white p-6 text-left shadow-xl ring-1 ring-slate-200"
        >
            <div class="flex items-start gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-rose-100 text-rose-600">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.008M10.34 3.94l-7.5 13A1.5 1.5 0 004.14 19h15.72a1.5 1.5 0 001.3-2.25l-7.5-13a1.5 1.5 0 00-2.6 0z"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <h3 class="text-base font-bold text-slate-900">{{ $title }}</h3>
                    <p class="mt-1 text-sm text-slate-600 leading-relaxed">{{ $message }}</p>
                </div>
            </div>

            <div class="mt-6 flex items-center justify-end gap-2.5">
                <button
                    type="button"
                    @click="open = false"
                    class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition cursor-pointer"
                >
                    Batal
                </button>
                <form method="POST" action="{{ $action }}">
                    @csrf
                    @method('DELETE')
                    <button
                        type="submit"
                        class="rounded-xl bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-700 transition shadow-sm cursor-pointer"
                    >
                        Ya, {{ $label }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
