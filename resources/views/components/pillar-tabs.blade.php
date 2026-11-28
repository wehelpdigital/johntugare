@props(['active' => 'ai'])
{{-- The four call-to-action tabs: one per pillar. AI Development is the default (home). --}}
<nav class="pillar-tabs-wrap" aria-label="What John does">
    <div class="container-x">
        <ul class="pillar-tabs">
            @foreach (config('profile.pillars') as $key => $pillar)
                <li>
                    <a href="{{ route($pillar['route']) }}" @class(['pillar-tab', 'pillar-tab--'.$pillar['color'], 'is-active' => $active === $key]) @if ($active === $key) aria-current="page" @endif>
                        <span class="pillar-tab-icon"><x-icon :name="$pillar['icon']" stroke="2.2" /></span>
                        <span class="min-w-0">
                            <span class="pillar-tab-label">{{ $pillar['label'] }}</span>
                            <span class="pillar-tab-desc">{{ $pillar['tab'] }}</span>
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</nav>
