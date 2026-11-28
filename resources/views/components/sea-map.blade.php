@php
    // Approximate equirectangular projection of Southeast Asia (lon 94–128°E, lat 23°N–10°S).
    $project = fn (float $lon, float $lat) => [round(($lon - 94) * 16 + 14, 1), round((23 - $lat) * 16.5 + 20, 1)];
    [$ox, $oy] = $project(120.33, 15.9);

    $cities = [
        ['Manila', 121.0, 14.6, 'right'],
        ['Cebu', 123.9, 10.3, 'right'],
        ['Davao', 125.6, 7.1, 'right'],
        ['Singapore', 103.8, 1.35, 'left'],
        ['Kuala Lumpur', 101.7, 3.1, 'left'],
        ['Jakarta', 106.8, -6.2, 'left'],
        ['Bangkok', 100.5, 13.75, 'left'],
        ['Ho Chi Minh City', 106.7, 10.8, 'right'],
        ['Hanoi', 105.8, 21.0, 'left'],
        ['Bandar Seri Begawan', 114.9, 4.9, 'right'],
        ['Phnom Penh', 104.9, 11.6, 'left'],
        ['Yangon', 96.2, 16.8, 'right'],
        ['Vientiane', 102.6, 17.97, 'left'],
        ['Dili', 125.6, -8.6, 'left'],
    ];

    $nodes = collect($cities)->map(function (array $city) use ($project, $ox, $oy) {
        [$x, $y] = $project($city[1], $city[2]);
        $mx = ($ox + $x) / 2;
        $my = ($oy + $y) / 2;
        $dx = $x - $ox;
        $dy = $y - $oy;
        $cx = round($mx - $dy * 0.22, 1);
        $cy = round($my + $dx * 0.22 - 30, 1);

        return ['name' => $city[0], 'x' => $x, 'y' => $y, 'side' => $city[3], 'arc' => "M{$ox} {$oy} Q{$cx} {$cy} {$x} {$y}"];
    });
@endphp
<figure {{ $attributes->class(['relative']) }}>
    <svg viewBox="0 0 620 580" class="h-auto w-full" role="img" aria-labelledby="sea-map-title sea-map-desc" data-smil>
        <title id="sea-map-title">John Tugare serves clients across Southeast Asia from Pangasinan, Philippines</title>
        <desc id="sea-map-desc">Map connecting Pangasinan, Philippines to Manila, Cebu, Davao, Singapore, Kuala Lumpur, Jakarta, Bangkok, Ho Chi Minh City, Hanoi, Bandar Seri Begawan, Phnom Penh, Yangon, Vientiane and Dili.</desc>
        <defs>
            <pattern id="sea-dots" width="14" height="14" patternUnits="userSpaceOnUse">
                <circle cx="2" cy="2" r="1.1" fill="#141629" fill-opacity=".08" />
            </pattern>
            <radialGradient id="sea-fade" cx="62%" cy="40%" r="70%">
                <stop offset="0" stop-color="#fff" />
                <stop offset="1" stop-color="#fff" stop-opacity="0" />
            </radialGradient>
            <mask id="sea-mask"><rect width="620" height="580" fill="url(#sea-fade)" /></mask>
            <linearGradient id="arc-grad" x1="0" x2="1">
                <stop offset="0" stop-color="#d4a90a" />
                <stop offset="1" stop-color="#4a7c2a" stop-opacity=".85" />
            </linearGradient>
        </defs>

        <rect width="620" height="580" fill="url(#sea-dots)" mask="url(#sea-mask)" />

        <g fill="none" stroke="url(#arc-grad)" stroke-width="1.4" stroke-linecap="round">
            @foreach ($nodes as $node)
                <path class="map-arc" d="{{ $node['arc'] }}" style="animation-delay: -{{ $loop->index * 0.17 }}s" opacity=".75" />
            @endforeach
        </g>

        @foreach ($nodes as $node)
            <g class="map-node">
                <circle class="ring" cx="{{ $node['x'] }}" cy="{{ $node['y'] }}" r="5" fill="none" stroke="#86b556" stroke-opacity=".6" style="--d: {{ $loop->index * 0.19 }}s" />
                <circle cx="{{ $node['x'] }}" cy="{{ $node['y'] }}" r="3.4" fill="#86b556" />
                <text x="{{ $node['side'] === 'left' ? $node['x'] - 9 : $node['x'] + 9 }}" y="{{ $node['y'] + 4 }}" text-anchor="{{ $node['side'] === 'left' ? 'end' : 'start' }}" fill="#3a3f60" font-size="11.5" font-weight="700" font-family="inherit">{{ $node['name'] }}</text>
            </g>
        @endforeach

        {{-- A data packet travelling the Singapore route --}}
        <circle r="3.2" fill="#141629">
            <animateMotion dur="3.4s" repeatCount="indefinite" path="{{ $nodes[3]['arc'] }}" />
        </circle>
        <circle r="3.2" fill="#141629">
            <animateMotion dur="4.2s" begin="1.2s" repeatCount="indefinite" path="{{ $nodes[6]['arc'] }}" />
        </circle>

        <g>
            <circle cx="{{ $ox }}" cy="{{ $oy }}" r="10" fill="none" stroke="#f1c40f" class="ring" style="transform-box: fill-box; transform-origin: center; animation: pulse-ring 2.2s cubic-bezier(.16,1,.3,1) infinite" />
            <circle cx="{{ $ox }}" cy="{{ $oy }}" r="9" fill="#f1c40f" />
            <circle cx="{{ $ox }}" cy="{{ $oy }}" r="3.5" fill="#121427" />
            <rect x="{{ $ox + 16 }}" y="{{ $oy - 28 }}" width="152" height="40" rx="8" fill="#f1c40f" />
            <text x="{{ $ox + 28 }}" y="{{ $oy - 12 }}" fill="#0b0d1a" font-size="12" font-weight="900" letter-spacing="1.5">PANGASINAN, PH</text>
            <text x="{{ $ox + 28 }}" y="{{ $oy + 3 }}" fill="#0b0d1a" font-size="10.5" font-weight="700">John Tugare · GMT+8</text>
        </g>
    </svg>
</figure>
