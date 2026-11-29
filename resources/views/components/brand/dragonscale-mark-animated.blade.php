@php($uid = 'dsg-'.\Illuminate\Support\Str::random(6))
{{--
    Animated Dragon Scale Games studio mark, matching dragonscalegames.digital: the dragon-headed game piece
    takes a short breath, tilts its head and breathes a burst of layered, flickering fire with a few embers
    every six seconds — and at once on hover.
--}}
<svg {{ $attributes->merge(['class' => 'dsg-hero', 'viewBox' => '0 0 88 64', 'role' => 'img', 'aria-label' => 'Dragon Scale Games']) }} xmlns="http://www.w3.org/2000/svg">
    <defs>
        <path id="{{ $uid }}-body" d="M19.4 48 C15.6 37.6 16.4 27 22.6 19.6 C25.8 15.2 30.8 11.8 36.8 11.4 C42.2 11 46.2 12.4 49.2 14.8 L56 18.8 C58.1 20 58 22.8 55.8 23.6 L47.2 26.6 C45.2 27.3 44.4 29.1 45.3 30.8 C47.6 35.4 49.4 41.6 48.6 48 Z"/>
        <path id="{{ $uid }}-hornA" d="M30.6 12.6 C27 8.8 23.4 6 17.6 3.8 C20.6 8.4 22.4 12.2 23.6 16.8 Z"/>
        <path id="{{ $uid }}-hornB" d="M37.2 11.5 C35.8 7.8 33.6 5 30.4 3 C31.4 6.8 31.8 9.8 31.8 12.4 Z"/>
        <path id="{{ $uid }}-spikes" d="M18.6 44.8 L11.8 41.4 L17.6 37.8 Z M17.4 35.8 L11.2 31.1 L18.4 28.8 Z M20.4 27 L15.4 21 L23.1 21.2 Z"/>
        <path id="{{ $uid }}-flame" d="M54 22.8 C58 18.5 64 15.6 71 15.8 C67.5 17.8 66.6 19.4 69.4 20.4 C73.5 18.8 78 18.8 82.5 20.6 C78 21.6 75.6 23 76.4 24.6 C79.4 24.8 82.4 26.2 84.6 28.6 C78.6 28.4 73.4 29.6 69.6 31.6 C70.4 29.6 69.2 28.4 66.2 28.8 C62 29.6 57.2 27.6 54 22.8 Z"/>
        <rect id="{{ $uid }}-collar" x="15.5" y="45.2" width="35" height="5.2" rx="2.6"/>
        <rect id="{{ $uid }}-base" x="9.5" y="50.6" width="47" height="7.4" rx="3.7"/>
        <clipPath id="{{ $uid }}-clip"><use href="#{{ $uid }}-body"/></clipPath>
    </defs>

    <g class="dsg-drop">
        <g class="dsg-dragon">
            <g class="dsg-fire">
                <use class="dsg-flame" href="#{{ $uid }}-flame" fill="#ff4f86"/>
                <g transform="translate(54 22.8) scale(.74) translate(-54 -22.8)"><use class="dsg-flame f2" href="#{{ $uid }}-flame" fill="#ff7a1f"/></g>
                <g transform="translate(54 22.8) scale(.5) translate(-54 -22.8)"><use class="dsg-flame f3" href="#{{ $uid }}-flame" fill="#ffbf2f"/></g>
                <g transform="translate(54 22.8) scale(.28) translate(-54 -22.8)"><use class="dsg-flame f4" href="#{{ $uid }}-flame" fill="#fff3b0"/></g>
            </g>
            <g class="dsg-embers" fill="#ffbf2f">
                <circle cx="66" cy="19" r="1.3"/><circle cx="73" cy="23" r="1"/><circle cx="69" cy="28" r="1.1" fill="#ff7a1f"/>
            </g>

            <g fill="#fff" stroke="#fff" stroke-width="5" stroke-linejoin="round">
                <use href="#{{ $uid }}-hornA"/><use href="#{{ $uid }}-hornB"/><use href="#{{ $uid }}-spikes"/><use href="#{{ $uid }}-body"/>
            </g>
            <use href="#{{ $uid }}-hornB" fill="#ffd36e"/>
            <use href="#{{ $uid }}-hornA" fill="#ffbf2f"/>
            <use href="#{{ $uid }}-spikes" fill="#ff4f86" stroke="#ff4f86" stroke-width="1.6" stroke-linejoin="round"/>
            <use href="#{{ $uid }}-body" fill="#13b39c"/>
            <g clip-path="url(#{{ $uid }}-clip)">
                <g fill="#33c8b3">
                    <path d="M24.6 29.5 a3.6 3.6 0 0 0 7.2 0 Z M31.8 29.5 a3.6 3.6 0 0 0 7.2 0 Z"/>
                    <path d="M21.2 36 a3.6 3.6 0 0 0 7.2 0 Z M28.4 36 a3.6 3.6 0 0 0 7.2 0 Z"/>
                    <path d="M24.6 42.5 a3.6 3.6 0 0 0 7.2 0 Z M31.8 42.5 a3.6 3.6 0 0 0 7.2 0 Z"/>
                </g>
                <path d="M44.6 28.6 C47.6 34.4 50 41 49.2 48 L40.4 48 C41.2 41.6 39.8 35.6 37.4 30.6 Z" fill="#b8f1e6"/>
                <g stroke="#33c8b3" stroke-width="1.5" stroke-linecap="round">
                    <path d="M39.4 34.2 L47.4 32.8"/><path d="M40.6 39 L48.8 38.2"/><path d="M41.2 43.8 L49.4 43.6"/>
                </g>
            </g>
            <circle cx="39.4" cy="18.2" r="3.5" fill="#fff"/>
            <circle cx="40.3" cy="18.6" r="2" fill="#1d1640"/>
            <circle cx="41" cy="17.8" r=".7" fill="#fff"/>
            <path d="M35.8 13.6 Q38.8 12.4 42.4 13.8" fill="none" stroke="#0a5a51" stroke-width="1.5" stroke-linecap="round"/>
            <ellipse cx="52.8" cy="20" rx="1.2" ry=".95" fill="#0a5a51"/>
            <path d="M54.6 22.4 L48.4 24.2 Q46.6 24.6 46.2 23.1" fill="none" stroke="#0a5a51" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M50.6 23.3 L52.2 22.9 L51.5 25.2 Z" fill="#fff"/>
        </g>

        <g fill="#fff" stroke="#fff" stroke-width="5" stroke-linejoin="round">
            <use href="#{{ $uid }}-collar"/><use href="#{{ $uid }}-base" transform="translate(0 2.6)"/><use href="#{{ $uid }}-base"/>
        </g>
        <use href="#{{ $uid }}-collar" transform="translate(0 1.6)" fill="#d99a00"/>
        <use href="#{{ $uid }}-collar" fill="#ffbf2f"/>
        <use href="#{{ $uid }}-base" transform="translate(0 2.6)" fill="#d99a00"/>
        <use href="#{{ $uid }}-base" fill="#ffbf2f"/>
        <path d="M13.5 53.2 H52.5" stroke="#ffd98a" stroke-width="1.8" stroke-linecap="round"/>
    </g>
</svg>
