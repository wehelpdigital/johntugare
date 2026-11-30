@php
    $pillars = config('profile.pillars');
    $short = ['ai' => 'AI', 'marketing' => 'Marketing', 'games' => 'Games', 'agriculture' => 'AgTech', 'speaking' => 'Speaking'];
    $links = [];
    foreach ($pillars as $key => $pillar) {
        $links[] = [$short[$key] ?? $pillar['label'], route($pillar['route']), $pillar['route'], $pillar['label']];
    }
    $links[] = ['About', route('about'), 'about', 'About John'];
    $links[] = ['Work', route('work.index'), 'work.*', 'Work'];
    $links[] = ['Insights', route('insights.index'), 'insights.*', 'Insights'];
@endphp
<header class="site-header" data-header>
    <div class="container-x flex h-[var(--header-h)] items-center justify-between gap-4">
        <a href="{{ route('home') }}" class="logo group" aria-label="John Tugare — home">
            <x-logo-mark class="size-9" />
            <span class="leading-none">
                <span class="logo-word block">John Tugare</span>
                <span class="mt-1 hidden text-[0.6rem] font-semibold uppercase tracking-[0.18em] text-ink-500 xl:block">AI · Marketing · Games · AgTech · Speaking</span>
            </span>
        </a>

        <nav aria-label="Primary" class="hidden lg:block">
            <ul class="flex items-center">
                @foreach ($links as [$label, $url, $pattern, $title])
                    <li>
                        <a href="{{ $url }}" class="nav-link" title="{{ $title }}" @if (request()->routeIs($pattern)) aria-current="page" @endif>{{ $label }}</a>
                    </li>
                    @if ($loop->iteration === count($pillars))
                        <li class="mx-1.5 h-4 w-px bg-ink-950/10" aria-hidden="true"></li>
                    @endif
                @endforeach
            </ul>
        </nav>

        <div class="flex items-center gap-3">
            <a href="{{ route('work-with-me') }}" class="btn btn-primary btn-sm hidden sm:inline-flex">Work with me <x-icon name="arrow-up-right" /></a>
            <button type="button" class="menu-toggle lg:hidden" aria-expanded="false" aria-controls="mobile-menu" data-menu-toggle>
                <span class="sr-only">Open menu</span>
                <span class="burger" aria-hidden="true"><i></i><i></i></span>
            </button>
        </div>
    </div>

    <div id="mobile-menu" class="mobile-menu lg:hidden" data-mobile-menu hidden>
        <nav aria-label="Mobile">
            @foreach (array_merge($links, [['Work with me', route('work-with-me'), 'work-with-me', 'Work with John'], ['FAQ', route('faq'), 'faq', 'FAQ'], ['Contact', route('contact'), 'contact', 'Contact']]) as [$label, $url, $pattern, $title])
                <a href="{{ $url }}" class="mobile-link" style="--i: {{ $loop->index }}" @if (request()->routeIs($pattern)) aria-current="page" @endif>
                    {{ $title }} <x-icon name="arrow-right" class="size-5 text-sun-700" />
                </a>
            @endforeach
        </nav>
        <div class="mt-auto pt-8">
            <a href="{{ route('contact') }}" class="btn btn-primary w-full">Start a project <x-icon name="arrow-right" /></a>
        </div>
    </div>
</header>
