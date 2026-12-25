@props(['light' => false, 'compact' => false])

<div class="inline-flex items-center gap-2.5">
    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $light ? 'bg-white/15 ring-1 ring-white/25 text-white' : 'bg-gradient-to-br from-medical-700 to-health-600 text-white shadow-sm' }}">
        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M12 3v18"/>
            <path d="M3 12h18"/>
            <rect x="4" y="4" width="16" height="16" rx="4" stroke-opacity="0.35"/>
        </svg>
    </span>
    <span class="flex flex-col leading-tight">
        <span class="{{ $compact ? 'text-sm' : 'text-base' }} font-extrabold tracking-tight {{ $light ? 'text-white' : 'text-slate-900' }}">
            Pusat Kesehatan
        </span>
        <span class="text-[11px] font-semibold uppercase tracking-wider {{ $light ? 'text-sky-200' : 'text-medical-700' }}">
            Kampus • Portal Resmi
        </span>
    </span>
</div>
