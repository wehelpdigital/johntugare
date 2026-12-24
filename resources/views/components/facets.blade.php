@props(['corner' => 'tr'])
{{--
    A low-poly shard cluster from the "facets" wallpaper, anchored to one corner (tr, tl, bl or br).
    Shards assemble into place when the cluster scrolls into view and drift with the pointer
    (--fx/--fy are set by app.js on [data-facets]). Colours come from --fc1a…--fc5b so each pillar
    page can lead with its own accent (see pillars.css); role 0 is the navy "depth" shard.
--}}
@php
    $uid = 'fx-'.\Illuminate\Support\Str::random(6);
    $isTop = in_array($corner, ['tr', 'tl'], true);
    $mirror = in_array($corner, ['tl', 'br'], true);

    if ($isTop) {
        [$w, $h] = [640, 520];
        $p = ['A' => [640, 0], 'B' => [0, 0], 'C' => [340, 170], 'D' => [640, 520], 'E' => [530, 310], 'F' => [190, 300], 'G' => [400, 470]];
        $cornerPoint = [640, 0];
        // [points, colour role, opacity, gradient direction]
        $shards = [['ABC', 1, .95, 'tr'], ['ACE', 2, .92, 'tr'], ['AED', 3, .92, 'tr'], ['CFE', 4, .74, 'tl'], ['EFG', 0, .9, 'tl'], ['EGD', 2, .38, 'bl'], ['BFC', 4, .4, 'tl']];
        $outline = [[150, 330], [36, 468], [262, 496]];
    } else {
        [$w, $h] = [700, 580];
        $p = ['a' => [0, 580], 'b' => [700, 580], 'c' => [330, 380], 'd' => [0, 0], 'e' => [130, 240], 'f' => [500, 250], 'g' => [270, 60]];
        $cornerPoint = [0, 580];
        $shards = [['abc', 4, .92, 'bl'], ['ace', 0, .95, 'tl'], ['aed', 2, .85, 'bl'], ['cfe', 1, .92, 'tl'], ['efg', 5, .88, 'tl'], ['bfc', 4, .34, 'tl']];
        $outline = [[560, 200], [684, 84], [462, 58]];
    }

    $flipX = fn (array $pt): array => $mirror ? [$w - $pt[0], $pt[1]] : $pt;
    $cornerPoint = $flipX($cornerPoint);

    $palette = [
        0 => ['#2e3366', '#171a36'],
        1 => ['var(--fc1a, #ffd84d)', 'var(--fc1b, #e2a400)'],
        2 => ['var(--fc2a, #ff7aa5)', 'var(--fc2b, #d93a6c)'],
        3 => ['var(--fc3a, #f9a548)', 'var(--fc3b, #c9600f)'],
        4 => ['var(--fc4a, #a597ff)', 'var(--fc4b, #5b3fd0)'],
        5 => ['var(--fc5a, #a6d86e)', 'var(--fc5b, #5f9632)'],
    ];
    $directions = ['tr' => [1, 0, 0, 1], 'tl' => [0, 0, 1, 1], 'bl' => [0, 1, 1, 0], 'br' => [1, 1, 0, 0]];
    $mirrorDirection = ['tr' => 'tl', 'tl' => 'tr', 'bl' => 'br', 'br' => 'bl'];

    $items = [];
    foreach ($shards as $i => [$keys, $role, $opacity, $direction]) {
        $points = array_map(fn (string $key): array => $flipX($p[$key]), str_split($keys));
        $cx = array_sum(array_column($points, 0)) / 3;
        $cy = array_sum(array_column($points, 1)) / 3;
        $distance = hypot($cx - $cornerPoint[0], $cy - $cornerPoint[1]);
        $items[] = [
            'points' => implode(' ', array_map(fn (array $pt): string => $pt[0].','.$pt[1], $points)),
            'role' => $role,
            'opacity' => $opacity,
            'direction' => $directions[$mirror ? $mirrorDirection[$direction] : $direction],
            // Assembly: each shard starts pushed out along its corner ray, turned and shrunk.
            'ox' => round(($cx - $cornerPoint[0]) * 0.5),
            'oy' => round(($cy - $cornerPoint[1]) * 0.5),
            'or' => ($i % 2 ? -1 : 1) * (14 + $i * 6),
            // Parallax depth: shards further from the corner travel further; every third leans back.
            'd' => round(($i % 3 === 2 ? -1 : 1) * (4 + $distance / 38), 1),
        ];
    }
    $outlinePoints = implode(' ', array_map(fn (array $pt): string => implode(',', $flipX($pt)), $outline));
    $align = ['tr' => 'xMaxYMin', 'tl' => 'xMinYMin', 'bl' => 'xMinYMax', 'br' => 'xMaxYMax'][$corner] ?? 'xMaxYMin';
@endphp
<svg {{ $attributes->class(['facets', 'facets-'.$corner]) }} viewBox="0 0 {{ $w }} {{ $h }}" preserveAspectRatio="{{ $align }} meet" data-facets data-inview aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg">
    <defs>
        @foreach ($items as $i => $item)
            <linearGradient id="{{ $uid }}-{{ $i }}" x1="{{ $item['direction'][0] }}" y1="{{ $item['direction'][1] }}" x2="{{ $item['direction'][2] }}" y2="{{ $item['direction'][3] }}">
                <stop offset="0" style="stop-color: {{ $palette[$item['role']][0] }}" />
                <stop offset="1" style="stop-color: {{ $palette[$item['role']][1] }}" />
            </linearGradient>
        @endforeach
    </defs>
    <polygon class="facet facet-line" points="{{ $outlinePoints }}" style="--i: {{ count($items) }}; --d: 22; --ox: 0px; --oy: 0px; --or: 30deg" />
    @foreach ($items as $i => $item)
        <polygon class="facet" points="{{ $item['points'] }}" fill="url(#{{ $uid }}-{{ $i }})" fill-opacity="{{ $item['opacity'] }}" style="--i: {{ $i }}; --d: {{ $item['d'] }}; --ox: {{ $item['ox'] }}px; --oy: {{ $item['oy'] }}px; --or: {{ $item['or'] }}deg" />
    @endforeach
</svg>
