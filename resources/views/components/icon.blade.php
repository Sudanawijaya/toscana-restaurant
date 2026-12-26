@props(['name'])
@php
    $paths = [
        'home' => '<path d="M4 11 12 4l8 7v9h-5.5v-5.5h-5V20H4z"/>',
        'menu' => '<path d="M7 3v7a2.5 2.5 0 0 0 5 0V3M9.5 3v18M17 21v-7h-2.5V8c0-3 1.2-5 2.5-5z"/>',
        'calendar' => '<path d="M4 6h16v14H4zM4 10.5h16M8.5 3.5V8M15.5 3.5V8"/>',
        'user' => '<circle cx="12" cy="8" r="4"/><path d="M4.5 20.5c.6-4 3.6-6 7.5-6s6.9 2 7.5 6"/>',
        'pin' => '<path d="M12 21s-7-6-7-11.5a7 7 0 0 1 14 0C19 15 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>',
        'clock' => '<circle cx="12" cy="12" r="8.5"/><path d="M12 7v5.2l3.5 2"/>',
        'phone' => '<path d="M5 4h4l1.5 5-2.2 1.5a12 12 0 0 0 5.2 5.2L15 13.500l5 1.500v4c0 .6-.4 1-1 1C11 20 4 13 4 5c0-.6.4-1 1-1z"/>',
        'chat' => '<path d="M4 5h16v11.5h-8L7 20.500v-4H4z"/>',
        'search' => '<circle cx="10.500" cy="10.500" r="6"/><path d="m15 15 5 5"/>',
        'bars' => '<path d="M4 7h16M4 12h16M4 17h16"/>',
    ];
@endphp
<svg {{ $attributes->merge(['class' => 'icon']) }} viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $paths[$name] !!}</svg>
