{{-- The John Tugare "JT" mark: bold italic JT on a gold tile, cut by the ember and leaf brand stripes. --}}
@php($id = 'jt-'.\Illuminate\Support\Str::random(6))
<svg {{ $attributes->merge(['class' => 'size-9', 'viewBox' => '0 0 64 64', 'aria-hidden' => 'true', 'focusable' => 'false']) }} xmlns="http://www.w3.org/2000/svg">
    <defs>
        <linearGradient id="{{ $id }}-gold" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0" stop-color="#ffe680"/>
            <stop offset=".45" stop-color="#f5c518"/>
            <stop offset="1" stop-color="#e08600"/>
        </linearGradient>
        <linearGradient id="{{ $id }}-shine" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="#fff" stop-opacity=".55"/>
            <stop offset="1" stop-color="#fff" stop-opacity="0"/>
        </linearGradient>
        <clipPath id="{{ $id }}-tile"><rect width="64" height="64" rx="15"/></clipPath>
    </defs>
    <g clip-path="url(#{{ $id }}-tile)">
        <rect width="64" height="64" fill="url(#{{ $id }}-gold)"/>
        <path d="M52 0H60L44 64H36Z" fill="#ee8a1c"/>
        <path d="M62.5 0H67L51 64H46.5Z" fill="#5f9334"/>
        <path d="M0 0H64V22C42 28 20 28 0 22Z" fill="url(#{{ $id }}-shine)" opacity=".35"/>
    </g>
    <g transform="translate(32 32) scale(.94) translate(-32.6 -31.5)">
        <g transform="translate(6.2 1.8) skewX(-9)" fill="#7a3d00" opacity=".38"><path d="M19 13H30V41L21 50H8V41H14L19 36Z"/><path d="M33 13H58V22H50.5V50H40.5V22H33Z"/></g>
        <g transform="translate(4.6 0) skewX(-9)" fill="#141629"><path d="M19 13H30V41L21 50H8V41H14L19 36Z"/><path d="M33 13H58V22H50.5V50H40.5V22H33Z"/></g>
    </g>
    <rect x=".75" y=".75" width="62.5" height="62.5" rx="14.25" fill="none" stroke="#fff" stroke-opacity=".35" stroke-width="1.5"/>
</svg>
