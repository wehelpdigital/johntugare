@php($uid = 'anee-'.\Illuminate\Support\Str::random(6))
{{--
    Animated Anee.io mark (the two-leaf mark from anee.io): the tile pops in, the gold and green leaves sprout
    from the stem, then sway as if in a breeze while Anee's gold shimmer sweeps across them. Faster on hover.
--}}
<svg {{ $attributes->merge(['class' => 'anee-hero', 'viewBox' => '0 0 64 64', 'role' => 'img', 'aria-label' => 'Anee.io']) }} xmlns="http://www.w3.org/2000/svg">
    <defs>
        <path id="{{ $uid }}-l" d="M31.93 48.6 A23.41 23.41 0 0 0 3 19.4 A28.79 28.79 0 0 0 31.93 48.6 Z"/>
        <path id="{{ $uid }}-r" d="M32.07 48.6 A23.41 23.41 0 0 1 61 19.4 A28.79 28.79 0 0 1 32.07 48.6 Z"/>
        <linearGradient id="{{ $uid }}-shine" x1="0" y1="0" x2="1" y2="0">
            <stop offset="0" stop-color="#fff" stop-opacity="0"/>
            <stop offset=".5" stop-color="#fff" stop-opacity=".55"/>
            <stop offset="1" stop-color="#fff" stop-opacity="0"/>
        </linearGradient>
        <clipPath id="{{ $uid }}-tile"><rect width="64" height="64" rx="13"/></clipPath>
    </defs>

    <g class="anee-tile">
        <rect width="64" height="64" rx="13" fill="#2B3A1C"/>

        <g clip-path="url(#{{ $uid }}-tile)">
        <g class="anee-sprout anee-sprout-l">
            <g class="anee-sway anee-sway-l">
                <use href="#{{ $uid }}-l" fill="#E8BE1C" stroke="#2B3A1C" stroke-width="1.8" stroke-linejoin="round"/>
                <clipPath id="{{ $uid }}-cl"><use href="#{{ $uid }}-l"/></clipPath>
                <g clip-path="url(#{{ $uid }}-cl)"><path class="anee-shine" d="M-6 0H6L-8 64H-20Z" fill="url(#{{ $uid }}-shine)"/></g>
            </g>
        </g>

        <g class="anee-sprout anee-sprout-r">
            <g class="anee-sway anee-sway-r">
                <use href="#{{ $uid }}-r" fill="#87B84C" stroke="#2B3A1C" stroke-width="1.8" stroke-linejoin="round"/>
                <clipPath id="{{ $uid }}-cr"><use href="#{{ $uid }}-r"/></clipPath>
                <g clip-path="url(#{{ $uid }}-cr)"><path class="anee-shine" d="M-6 0H6L-8 64H-20Z" fill="url(#{{ $uid }}-shine)"/></g>
            </g>
        </g>
        </g>
    </g>
</svg>
