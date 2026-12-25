@props(['status', 'label' => null, 'pulse' => false])

@php
    $isPositive = in_array($status, ['active', 'published', true, 1, '1'], true);
    $text = $label ?? match ($status) {
        'active' => 'Aktif',
        'inactive' => 'Tidak Aktif',
        'published' => 'Terbit',
        'draft' => 'Draft',
        default => $isPositive ? 'Aktif' : 'Nonaktif',
    };
@endphp

@if ($isPositive)
    <span class="inline-flex items-center gap-1.5 rounded-full bg-health-50 px-2.5 py-1 text-xs font-semibold text-health-700 ring-1 ring-inset ring-health-600/20 whitespace-nowrap">
        <span class="h-1.5 w-1.5 rounded-full bg-health-500 {{ $pulse ? 'animate-gentle-ping' : '' }}"></span>
        {{ $text }}
    </span>
@elseif ($status === 'draft')
    <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700 ring-1 ring-inset ring-amber-600/20 whitespace-nowrap">
        <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
        {{ $text }}
    </span>
@else
    <span class="inline-flex items-center gap-1.5 rounded-full bg-rose-50 px-2.5 py-1 text-xs font-semibold text-rose-700 ring-1 ring-inset ring-rose-600/20 whitespace-nowrap">
        <span class="h-1.5 w-1.5 rounded-full bg-rose-500"></span>
        {{ $text }}
    </span>
@endif
