{{-- Animated microphone for the Resource Speaker hero: it pops in, tilts as it "speaks", and sound waves ripple out. --}}
<svg {{ $attributes->merge(['class' => 'mic-hero', 'viewBox' => '0 0 64 64', 'aria-hidden' => 'true', 'focusable' => 'false']) }} xmlns="http://www.w3.org/2000/svg">
    <g class="mic-in">
        <g class="mic-waves" fill="none" stroke-linecap="round" stroke-width="3">
            <path class="mic-wave w1" d="M44 20a12 12 0 0 1 0 16" stroke="#8b7bff"/>
            <path class="mic-wave w2" d="M49 15a19 19 0 0 1 0 26" stroke="#f7871d"/>
            <path class="mic-wave w3" d="M54 10a26 26 0 0 1 0 36" stroke="#f1c40f"/>
            <path class="mic-wave w1" d="M20 20a12 12 0 0 0 0 16" stroke="#8b7bff"/>
            <path class="mic-wave w2" d="M15 15a19 19 0 0 0 0 26" stroke="#f7871d"/>
            <path class="mic-wave w3" d="M10 10a26 26 0 0 0 0 36" stroke="#f1c40f"/>
        </g>
        <g class="mic-body">
            <rect x="24.5" y="8" width="15" height="26" rx="7.5" fill="#141629"/>
            <g stroke="#8b7bff" stroke-width="1.6" stroke-linecap="round" opacity=".85">
                <path d="M28 15h8M28 19.5h8M28 24h8"/>
            </g>
            <path d="M20.5 26a11.5 11.5 0 0 0 23 0" fill="none" stroke="#141629" stroke-width="3.2" stroke-linecap="round"/>
            <path d="M32 37.5V47" stroke="#141629" stroke-width="3.2" stroke-linecap="round"/>
            <rect x="23" y="46.5" width="18" height="4.5" rx="2.25" fill="#141629"/>
        </g>
    </g>
</svg>
