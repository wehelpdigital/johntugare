@props(['preset' => 'hero'])
{{--
    Small floating shards, outline triangles and dot grids — the scattered details of the facets
    wallpaper. They sit in the page margins (mostly xl+) so they never cross body text.
    Each bit: [type, colour, size, position style, extra classes, depth].
--}}
@php
    $presets = [
        'hero' => [
            ['shard', 'ember', '2.6rem', 'left: max(0.75rem, calc(50% - 690px)); top: 16%', 'hidden xl:block', 14],
            ['shard', 'pink', '1.5rem', 'left: calc(50% + 50px); top: 7%', 'hidden lg:block', -10],
            ['line', 'white', '6rem', 'left: max(-1rem, calc(50% - 740px)); top: 46%', 'hidden xl:block', 8],
            ['dots', 'white', '5.9rem', 'left: max(0.5rem, calc(50% - 712px)); bottom: 9%', 'hidden xl:block', 4],
            ['shard', 'sun', '1.1rem', 'left: 1rem; top: 1.55rem', 'sm:hidden', 6],
            ['shard', 'pink', '0.8rem', 'left: 2.6rem; top: 2.5rem', 'sm:hidden', -6],
        ],
        'page' => [
            ['shard', 'ember', '2.2rem', 'left: max(0.75rem, calc(50% - 690px)); top: 40%', 'hidden xl:block', 12],
            ['line', 'white', '5rem', 'left: max(-1rem, calc(50% - 740px)); top: 66%', 'hidden xl:block', 8],
        ],
    ];
    $bits = $presets[$preset] ?? [];
    $shapes = [
        'shard' => '58,0 100,100 0,72',
        'line' => '92,4 4,46 70,96',
    ];
    $colours = [
        'sun' => ['#ffd84d', '#e2a400'],
        'pink' => ['#ff7aa5', '#d93a6c'],
        'ember' => ['#f9a548', '#c9600f'],
        'violet' => ['#a597ff', '#5b3fd0'],
        'leaf' => ['#a6d86e', '#5f9632'],
    ];
    $uid = 'fb-'.\Illuminate\Support\Str::random(6);
@endphp
<div {{ $attributes->class(['facet-bits']) }} data-facets aria-hidden="true">
    @foreach ($bits as $i => [$type, $colour, $size, $position, $classes, $depth])
        <span class="facet-bit {{ $classes }}" style="{{ $position }}; width: {{ $size }}; --d: {{ $depth }}; --float: {{ 7 + $i * 1.3 }}s; --r: {{ ($i % 2 ? -1 : 1) * (8 + $i * 9) }}deg">
            @if ($type === 'dots')
                <svg viewBox="0 0 94 72" focusable="false">
                    <g fill="#fff" fill-opacity=".17">
                        @foreach (range(0, 19) as $dot)
                            <circle cx="{{ 3 + intdiv($dot, 4) * 22 }}" cy="{{ 3 + ($dot % 4) * 22 }}" r="1.7" />
                        @endforeach
                    </g>
                </svg>
            @elseif ($type === 'line')
                <svg viewBox="0 0 100 100" focusable="false"><polygon points="{{ $shapes['line'] }}" fill="none" stroke="#fff" stroke-opacity=".16" stroke-width="1.6" stroke-linejoin="round" vector-effect="non-scaling-stroke" /></svg>
            @else
                <svg viewBox="0 0 100 100" focusable="false">
                    <defs><linearGradient id="{{ $uid }}-{{ $i }}" x1="1" y1="0" x2="0" y2="1"><stop offset="0" stop-color="{{ $colours[$colour][0] }}" /><stop offset="1" stop-color="{{ $colours[$colour][1] }}" /></linearGradient></defs>
                    <polygon points="{{ $shapes['shard'] }}" fill="url(#{{ $uid }}-{{ $i }})" fill-opacity=".92" />
                </svg>
            @endif
        </span>
    @endforeach
</div>
