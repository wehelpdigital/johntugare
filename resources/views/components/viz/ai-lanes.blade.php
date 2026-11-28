@props(['compact' => false])
{{-- "Why AI matters": the same inquiry handled without AI and with a custom AI agent. --}}
@php
    $w = $compact ? 360 : 760;
    $h = $compact ? 300 : 290;
    $xs = $compact ? [38, 136, 234, 326] : [80, 300, 520, 690];
    $r = $compact ? 17 : 22;
    $icon = $compact ? 16 : 20;
    $lanes = [
        ['y' => $compact ? 92 : 95, 'label' => 'Without AI', 'color' => '#5a5f82', 'line' => '#c7cad9', 'dash' => 'viz-dash-slow', 'dur' => '9s', 'packets' => [0],
            'nodes' => [['Inquiry', 'message'], [$compact ? 'Waiting' : 'Waiting hours…', 'clock'], [$compact ? 'Reply' : 'Manual reply', 'pencil'], [$compact ? 'Gone cold' : 'Lead goes cold', 'x']]],
        ['y' => $compact ? 222 : 220, 'label' => 'With custom AI', 'color' => '#8a6a00', 'line' => '#f1c40f', 'dash' => 'viz-dash', 'dur' => '2.6s', 'packets' => [0, 0.85, 1.7],
            'nodes' => [['Inquiry', 'message'], ['AI agent', 'bot'], [$compact ? 'CRM' : 'CRM updated', 'layers'], ['Booked', 'check']]],
    ];
@endphp
<svg viewBox="0 0 {{ $w }} {{ $h }}" role="img" aria-label="Without AI an inquiry waits hours for a manual reply and the lead goes cold; with a custom AI agent it is answered instantly, logged in the CRM and booked." {{ $attributes }}>
    @foreach ($lanes as $i => $lane)
        <text x="{{ $xs[0] - $r }}" y="{{ $lane['y'] - ($compact ? 40 : 48) }}" class="viz-lane-label" fill="{{ $lane['color'] }}">{{ $lane['label'] }}</text>
        <path id="lane-{{ $compact ? 'c' : 'w' }}-{{ $i }}" d="M{{ $xs[0] }} {{ $lane['y'] }}H{{ $xs[3] }}" stroke="{{ $lane['line'] }}" stroke-width="2" class="{{ $lane['dash'] }}" fill="none" />
        @foreach ($lane['packets'] as $begin)
            <circle r="{{ $compact ? 4 : 5 }}" fill="{{ $i ? '#f1c40f' : '#868baa' }}">
                <animateMotion dur="{{ $lane['dur'] }}" begin="{{ $begin }}s" repeatCount="indefinite" keyPoints="0;1" keyTimes="0;1" calcMode="linear">
                    <mpath href="#lane-{{ $compact ? 'c' : 'w' }}-{{ $i }}" />
                </animateMotion>
            </circle>
        @endforeach
        @foreach ($lane['nodes'] as $n => [$label, $iconName])
            @php
                $y = $lane['y'];
                $x = $xs[$n];
                $isEnd = $n === 3;
                $stroke = $i ? ($isEnd ? '#6b9f3d' : '#f1c40f') : ($isEnd ? '#d26a63' : '#a3a8c2');
                $fill = $i && $n === 1 ? '#f1c40f' : '#ffffff';
                $iconColor = $i && $n === 1 ? '#0b0d1a' : ($i ? ($isEnd ? '#3d6823' : '#8a6a00') : ($isEnd ? '#b42318' : '#5a5f82'));
            @endphp
            <g @class(['viz-pop' => $i && ($n === 1 || $isEnd)]) style="animation-delay: {{ $n * 0.4 }}s">
                @if ($i && $n === 1)
                    <circle cx="{{ $x }}" cy="{{ $y }}" r="{{ $r + 8 }}" fill="#f1c40f" opacity=".14" />
                @endif
                <circle cx="{{ $x }}" cy="{{ $y }}" r="{{ $r }}" fill="{{ $fill }}" stroke="{{ $stroke }}" stroke-width="2" />
                <g @class(['viz-spin' => ! $i && $n === 1])>
                    <x-icon :name="$iconName" x="{{ $x - $icon / 2 }}" y="{{ $y - $icon / 2 }}" width="{{ $icon }}" height="{{ $icon }}" style="color: {{ $iconColor }}; width: {{ $icon }}px; height: {{ $icon }}px" stroke="2.2" />
                </g>
            </g>
            <text x="{{ $x }}" y="{{ $y + $r + ($compact ? 18 : 22) }}" text-anchor="middle" class="viz-node-text" @if ($compact) style="font-size: 10.5px" @endif fill="{{ $i ? '#141629' : '#5a5f82' }}">{{ $label }}</text>
        @endforeach
    @endforeach
</svg>
