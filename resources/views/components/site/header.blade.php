@php
    $links = [
        ['About', route('about'), 'about'],
        ['AI Services', route('services.index'), 'services.*'],
        ['Games', route('games'), 'games'],
        ['Agriculture', route('agriculture'), 'agriculture'],
        ['Work', route('work.index'), 'work.*'],
        ['Insights', route('insights.index'), 'insights.*'],
    ];
@endphp
<header class="site-header" data-header>
    <div class="container-x flex h-[var(--header-h)] items-center justify-between gap-6">
        <a href="{{ route('home') }}" class="logo" aria-label="John Tugare — home">
            <span class="logo-mark" aria-hidden="true">JT</span>
            <span class="logo-word">JOHN <b>TUGARE</b></span>
        </a>

        <nav aria-label="Primary" class="hidden lg:block">
            <ul class="flex items-center gap-1">
                @foreach ($links as [$label, $url, $pattern])
                    <li>
                        <a href="{{ $url }}" class="nav-link" @if (request()->routeIs($pattern)) aria-current="page" @endif>{{ $label }}</a>
                    </li>
                @endforeach
            </ul>
        </nav>

        <div class="flex items-center gap-3">
            <a href="{{ route('contact') }}" class="btn btn-primary btn-sm hidden sm:inline-flex" data-magnetic="0.2">Let’s talk <x-icon name="arrow-up-right" /></a>
            <button type="button" class="menu-toggle lg:hidden" aria-expanded="false" aria-controls="mobile-menu" data-menu-toggle>
                <span class="sr-only">Open menu</span>
                <span class="burger" aria-hidden="true"><i></i><i></i></span>
            </button>
        </div>
    </div>

    <div id="mobile-menu" class="mobile-menu lg:hidden" data-mobile-menu hidden>
        <nav aria-label="Mobile">
            @foreach (array_merge([['Home', route('home'), 'home']], $links, [['FAQ', route('faq'), 'faq'], ['Contact', route('contact'), 'contact']]) as [$label, $url, $pattern])
                <a href="{{ $url }}" class="mobile-link" style="--i: {{ $loop->index }}" @if (request()->routeIs($pattern)) aria-current="page" @endif>
                    {{ $label }} <x-icon name="arrow-right" class="size-6 text-sun-500" />
                </a>
            @endforeach
        </nav>
        <div class="mt-auto pt-10">
            <p class="text-sm font-semibold text-ink-400">AI · Games · Agriculture — Pangasinan, Philippines</p>
            <div class="mt-5 flex flex-wrap gap-3">
                <a href="{{ route('contact') }}" class="btn btn-primary">DM me, let’s talk <x-icon name="arrow-up-right" /></a>
                <a href="{{ config('profile.social.linkedin') }}" class="btn btn-ghost" target="_blank" rel="noopener me"><x-icon name="linkedin" /> LinkedIn</a>
            </div>
        </div>
    </div>
</header>
