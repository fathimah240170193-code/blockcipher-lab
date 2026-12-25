@props(['type' => 'warning', 'title' => ''])

@php
    $styles = match($type) {
        'danger' => 'border-rose-500/35 bg-rose-950/35 text-rose-100',
        'info' => 'border-cyan-500/30 bg-cyan-950/30 text-cyan-100',
        'success' => 'border-emerald-500/30 bg-emerald-950/30 text-emerald-100',
        default => 'border-amber-500/35 bg-amber-950/30 text-amber-100',
    };
    $iconColor = match($type) {
        'danger' => 'text-rose-400',
        'info' => 'text-cyan-400',
        'success' => 'text-emerald-400',
        default => 'text-amber-400',
    };
@endphp

<div class="flex items-start gap-3 rounded-xl border px-4 py-3.5 text-sm {{ $styles }}">
    <x-icon name="{{ $type === 'info' ? 'shield' : 'warning' }}" class="mt-0.5 h-5 w-5 shrink-0 {{ $iconColor }}" />
    <div class="leading-relaxed">
        @if($title)
            <p class="font-semibold">{{ $title }}</p>
        @endif
        <div class="text-xs opacity-90 sm:text-[13px] {{ $title ? 'mt-0.5' : '' }}">
            {{ $slot }}
        </div>
    </div>
</div>
