@props(['type' => 'warning', 'title' => ''])

@php
    $styles = match($type) {
        'danger' => 'border-rose-200 bg-rose-50 text-rose-900',
        'info' => 'border-cyan-200 bg-cyan-50 text-cyan-900',
        'success' => 'border-emerald-200 bg-emerald-50 text-emerald-900',
        default => 'border-amber-200 bg-amber-50 text-amber-900',
    };
    $iconColor = match($type) {
        'danger' => 'text-rose-600',
        'info' => 'text-cyan-600',
        'success' => 'text-emerald-600',
        default => 'text-amber-600',
    };
@endphp

<div class="flex items-start gap-3 rounded-xl border px-4 py-3 text-sm {{ $styles }}">
    <x-icon name="{{ $type === 'info' ? 'shield' : 'warning' }}" class="mt-0.5 h-4 w-4 shrink-0 {{ $iconColor }}" />
    <div class="leading-relaxed">
        @if($title)
            <span class="font-semibold">{{ $title }}</span>
        @endif
        <span class="text-xs sm:text-[13px] opacity-90 {{ $title ? 'ml-1' : '' }}">{{ $slot }}</span>
    </div>
</div>
