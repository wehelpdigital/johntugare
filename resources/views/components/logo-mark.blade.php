@php($uid = 'jt-'.\Illuminate\Support\Str::random(6))
{{-- The John Tugare mark: a faceted paper plane (send, launch, reach) in sunflower, pink and ember with a
     dark tail fold and a soft shadow. Inspired by the paper plane on his LinkedIn banner. --}}
<svg {{ $attributes->merge(['class' => 'size-9', 'viewBox' => '0 0 64 64', 'aria-hidden' => 'true', 'focusable' => 'false']) }} xmlns="http://www.w3.org/2000/svg">
    <defs><linearGradient id="{{ $uid }}-y" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#ffd84d"/><stop offset=".6" stop-color="#f6c218"/><stop offset="1" stop-color="#e2a400"/></linearGradient><linearGradient id="{{ $uid }}-o" x1="1" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#f9a548"/><stop offset=".55" stop-color="#f28c28"/><stop offset="1" stop-color="#c9600f"/></linearGradient><linearGradient id="{{ $uid }}-p" x1="1" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#ff7aa5"/><stop offset="1" stop-color="#d93a6c"/></linearGradient></defs>
    <path d="M3 28 60 5 37 59 30 43 21 51 25 36Z" fill="#0b0d1a" opacity=".22" transform="translate(-2.2 3.2)" stroke="#0b0d1a" stroke-opacity=".22" stroke-width="2.4" stroke-linejoin="miter" stroke-miterlimit="3"/>
    <path d="M3 28 60 5 25 36Z" fill="url(#{{ $uid }}-y)"/>
    <path d="M25 36 60 5 30 43Z" fill="url(#{{ $uid }}-p)"/>
    <path d="M30 43 60 5 37 59Z" fill="url(#{{ $uid }}-o)"/>
    <path d="M25 36 30 43 21 51Z" fill="#141629"/>
    <g fill="none" stroke="#0b0d1a" stroke-opacity=".7" stroke-width="1.1" stroke-linecap="round" stroke-linejoin="miter"><path d="M25 36 60 5"/><path d="M30 43 60 5"/><path d="M25 36 30 43"/></g>
    <path d="M3 28 60 5 37 59 30 43 21 51 25 36Z" fill="none" stroke="#0b0d1a" stroke-width="2.4" stroke-linejoin="miter" stroke-miterlimit="3"/>
</svg>
