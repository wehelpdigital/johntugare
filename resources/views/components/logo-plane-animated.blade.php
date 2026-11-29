@php($uid = 'jtp-'.\Illuminate\Support\Str::random(6))
{{-- Animated paper plane for the home hero: it glides in along a dashed flight path, then hovers. --}}
<svg {{ $attributes->merge(['class' => 'plane-hero', 'viewBox' => '0 0 120 120', 'aria-hidden' => 'true', 'focusable' => 'false']) }} xmlns="http://www.w3.org/2000/svg">
    <defs><linearGradient id="{{ $uid }}-y" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#ffd84d"/><stop offset=".6" stop-color="#f6c218"/><stop offset="1" stop-color="#e2a400"/></linearGradient><linearGradient id="{{ $uid }}-o" x1="1" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#f9a548"/><stop offset=".55" stop-color="#f28c28"/><stop offset="1" stop-color="#c9600f"/></linearGradient><linearGradient id="{{ $uid }}-p" x1="1" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#ff7aa5"/><stop offset="1" stop-color="#d93a6c"/></linearGradient></defs>
    <linearGradient id="{{ $uid }}-t" x1="0" y1="1" x2="1" y2="0"><stop offset="0" stop-color="#7cc04a" stop-opacity="0"/><stop offset=".45" stop-color="#7cc04a"/><stop offset="1" stop-color="#f1c40f"/></linearGradient>
    <path class="plane-trail" d="M6 112C26 108 30 86 48 80S70 74 74 62" fill="none" stroke="url(#{{ $uid }}-t)" stroke-width="2.4" stroke-linecap="butt" stroke-dasharray="6 6"/>
    <g class="plane-fly">
        <g class="plane-float">
        <g transform="translate(46 4) scale(1.15)">
            <g transform="translate(32 32) scale(.95) translate(-32 -32) translate(1.5 -.5)">
            <path d="M3 28 60 5 37 59 30 43 21 51 25 36Z" fill="#0b0d1a" stroke="#0b0d1a" stroke-width="5" stroke-linejoin="round" transform="translate(-1.6 2.4)"/>
            <path d="M3 28 60 5 37 59 30 43 21 51 25 36Z" fill="#0b0d1a" stroke="#0b0d1a" stroke-width="5" stroke-linejoin="round"/>
            <path d="M3 28 60 5 25 36Z" fill="url(#{{ $uid }}-y)"/>
            <path d="M25 36 60 5 30 43Z" fill="url(#{{ $uid }}-p)"/>
            <path d="M30 43 60 5 37 59Z" fill="url(#{{ $uid }}-o)"/>
            <path d="M25 36 30 43 21 51Z" fill="#141629"/>
            </g>
        </g>
        </g>
    </g>
</svg>
