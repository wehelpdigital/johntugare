{{-- The John Tugare "JT" mark: a J and a T capped by three slanted stripes (sun, ember, leaf). --}}
@php($gradientId = 'jt-tile-'.\Illuminate\Support\Str::random(6))
<svg {{ $attributes->merge(['class' => 'size-9', 'viewBox' => '0 0 64 64', 'aria-hidden' => 'true', 'focusable' => 'false']) }} xmlns="http://www.w3.org/2000/svg">
    <defs>
        <linearGradient id="{{ $gradientId }}" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0" stop-color="#2a2f55"/>
            <stop offset="1" stop-color="#101225"/>
        </linearGradient>
    </defs>
    <rect width="64" height="64" rx="16" fill="url(#{{ $gradientId }})"/>
    <rect x=".75" y=".75" width="62.5" height="62.5" rx="15.25" fill="none" stroke="#fff" stroke-opacity=".12" stroke-width="1.5"/>
    <path d="M10.5 12h15.5l-2.2 8.5H8.3Z" fill="#f1c40f"/>
    <path d="M28.6 12h14.6L41 20.5H26.4Z" fill="#ee8a1c"/>
    <path d="M45.8 12h11.7l-2.2 8.5H43.6Z" fill="#86b556"/>
    <g fill="none" stroke="#fff" stroke-width="8" stroke-linecap="round" stroke-linejoin="round">
        <path d="M19 24V39.5a8.5 8.5 0 0 1-8.5 8.5H10"/>
        <path d="M42 24V51"/>
    </g>
</svg>
