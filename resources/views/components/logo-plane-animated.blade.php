@php($uid = 'jtp-'.\Illuminate\Support\Str::random(6))
{{-- Animated paper plane for the home hero: it glides in along a dashed flight path, then hovers. --}}
<svg {{ $attributes->merge(['class' => 'plane-hero', 'viewBox' => '0 0 120 120', 'aria-hidden' => 'true', 'focusable' => 'false']) }} xmlns="http://www.w3.org/2000/svg">
    <defs><linearGradient id="{{ $uid }}-y" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#ffd84d"/><stop offset=".6" stop-color="#f6c218"/><stop offset="1" stop-color="#e2a400"/></linearGradient><linearGradient id="{{ $uid }}-o" x1="1" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#f9a548"/><stop offset=".55" stop-color="#f28c28"/><stop offset="1" stop-color="#c9600f"/></linearGradient><linearGradient id="{{ $uid }}-p" x1="1" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#ff7aa5"/><stop offset="1" stop-color="#d93a6c"/></linearGradient><filter id="{{ $uid }}-s" x="-30%" y="-30%" width="160%" height="160%"><feGaussianBlur stdDeviation="2.2"/></filter></defs>
    <linearGradient id="{{ $uid }}-t" x1="0" y1="1" x2="1" y2="0"><stop offset="0" stop-color="#7cc04a" stop-opacity="0"/><stop offset=".45" stop-color="#7cc04a"/><stop offset="1" stop-color="#f1c40f"/></linearGradient>
    <path class="plane-trail" d="M6 112C26 108 30 86 48 80S70 74 74 62" fill="none" stroke="url(#{{ $uid }}-t)" stroke-width="2.6" stroke-linecap="round" stroke-dasharray="1 7"/>
    <g class="plane-fly">
        <g class="plane-float">
        <g transform="translate(46 4) scale(1.15)">
            <path d="M3 28 60 5 37 59 30 43 21 51 25 36Z" fill="#141629" opacity=".28" transform="translate(-2.5 3.5)" filter="url(#{{ $uid }}-s)"/>
            <path d="M3 28 60 5 25 36Z" fill="url(#{{ $uid }}-y)"/>
            <path d="M25 36 60 5 30 43Z" fill="url(#{{ $uid }}-p)"/>
            <path d="M30 43 60 5 37 59Z" fill="url(#{{ $uid }}-o)"/>
            <path d="M25 36 30 43 21 51Z" fill="#141629"/>
            <g fill="none" stroke="#0b0d1a" stroke-opacity=".55" stroke-width="1" stroke-linejoin="round"><path d="M25 36 60 5"/><path d="M30 43 60 5"/><path d="M25 36 30 43"/></g>
            <path d="M3 28 60 5 37 59 30 43 21 51 25 36Z" fill="none" stroke="#0b0d1a" stroke-width="2.2" stroke-linejoin="round"/>
        </g>
        </g>
    </g>
    <circle class="plane-spark" cx="112" cy="14" r="2.4" fill="#ff5c8f"/>
    <circle class="plane-spark" cx="104" cy="4" r="1.6" fill="#7cc04a" style="animation-delay: .6s"/>
</svg>
