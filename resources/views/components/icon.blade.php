@props(['name', 'class' => 'h-5 w-5'])

@switch($name)
    @case('home')
        <svg class="{{ $class }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5M5.25 9.75V20.25h4.5v-5.25h4.5v5.25h4.5V9.75"/>
        </svg>
        @break
    @case('shield')
        <svg class="{{ $class }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7.5 3.75v5.25c0 4.5-3.15 7.95-7.5 9-4.35-1.05-7.5-4.5-7.5-9V6.75L12 3z"/>
            <path stroke-linecap="round" stroke-linejoin="round" d="M9.5 12l1.8 1.8 3.7-3.8"/>
        </svg>
        @break
    @case('lock')
        <svg class="{{ $class }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
            <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 10.5V7.5a4.5 4.5 0 019 0v3"/>
            <rect x="4.5" y="10.5" width="15" height="10" rx="2.25"/>
            <circle cx="12" cy="15.5" r="1.25"/>
        </svg>
        @break
    @case('layers')
        <svg class="{{ $class }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3.75l8.25 4.5L12 12.75 3.75 8.25 12 3.75z"/>
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12.75L12 17.25l8.25-4.5M3.75 16.5L12 21l8.25-4.5"/>
        </svg>
        @break
    @case('chart')
        <svg class="{{ $class }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5h15M7.5 16.5v-5.25M12 16.5V6.75M16.5 16.5v-8.25"/>
        </svg>
        @break
    @case('book')
        <svg class="{{ $class }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.75C10.5 5.625 8.25 5.25 4.5 5.25v12c3.75 0 6 .375 7.5 1.5m0-12c1.5-1.125 3.75-1.5 7.5-1.5v12c-3.75 0-6 .375-7.5 1.5m0-12v12"/>
        </svg>
        @break
    @case('academic')
        <svg class="{{ $class }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 9.75L12 5.25l9 4.5-9 4.5-9-4.5z"/>
            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 11.75v4.5c0 1.24 2.35 2.75 5.25 2.75s5.25-1.51 5.25-2.75v-4.5"/>
        </svg>
        @break
    @case('key')
        <svg class="{{ $class }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
            <circle cx="8" cy="12" r="4"/>
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 12h8.25M17.25 12v3M20.25 12v2.25"/>
        </svg>
        @break
    @case('copy')
        <svg class="{{ $class }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
            <rect x="8.25" y="8.25" width="11.25" height="11.25" rx="2"/>
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 8.25V6a1.5 1.5 0 00-1.5-1.5H6A1.5 1.5 0 004.5 6v8.25a1.5 1.5 0 001.5 1.5h2.25"/>
        </svg>
        @break
    @case('trash')
        <svg class="{{ $class }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 7.5h15M9.75 4.5h4.5M6.75 7.5l.75 11.25a1.5 1.5 0 001.5 1.5h6a1.5 1.5 0 001.5-1.5l.75-11.25"/>
        </svg>
        @break
    @case('warning')
        <svg class="{{ $class }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5l8.25 14.25H3.75L12 4.5z"/>
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 10.5v3.75M12 16.5h.01"/>
        </svg>
        @break
    @case('arrow-right')
        <svg class="{{ $class }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12h15m0 0l-5.25-5.25M19.5 12l-5.25 5.25"/>
        </svg>
        @break
    @default
        <svg class="{{ $class }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
            <circle cx="12" cy="12" r="8"/>
        </svg>
@endswitch
