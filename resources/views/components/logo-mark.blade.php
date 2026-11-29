@php($stemId = 'jt-stem-'.\Illuminate\Support\Str::random(6))
{{-- The John Tugare mark: a sprout whose leaves form a T and whose stem curls into a J, rooted in a
     circuit node. Colours: AgTech green and AI sunflower leaves, a marketing-ember to games-pink stem. --}}
<svg {{ $attributes->merge(['class' => 'size-9', 'viewBox' => '0 0 64 64', 'aria-hidden' => 'true', 'focusable' => 'false']) }} xmlns="http://www.w3.org/2000/svg">
    <defs><linearGradient id="{{ $stemId }}" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#f28c28"/><stop offset="1" stop-color="#ff5c8f"/></linearGradient></defs>
    <rect width="64" height="64" rx="16" fill="#141629"/>
    <g transform="translate(32 33) scale(.8) translate(-32 -32)">
        <path d="M32 23C37.5 14.5 47 11.5 57.5 14C53 22 43 26.5 32 23Z" fill="#f1c40f"/>
        <path d="M32 23C26.5 14.5 17 11.5 6.5 14C11 22 21 26.5 32 23Z" fill="#7cc04a"/>
        <path d="M32 22V42A9.5 9.5 0 0 1 22.5 51.5H19.5" fill="none" stroke="url(#{{ $stemId }})" stroke-width="6.5" stroke-linecap="round"/>
        <circle cx="15" cy="51.5" r="4.2" fill="#141629" stroke="#ff5c8f" stroke-width="3.2"/>
    </g>
</svg>
