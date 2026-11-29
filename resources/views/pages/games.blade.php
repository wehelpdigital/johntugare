@php
    use App\Support\Schema;

    $game = config('profile.game');
    $studio = config('profile.ventures.games');
    $pageTitle = 'Game Development — John Tugare & Dragon Scale Games (Salpakan Tactics!)';
    $pageDescription = 'John Tugare is a Filipino game developer and founder of Dragon Scale Games, the indie studio behind Salpakan Tactics! — the Filipino board game classic rebuilt in 3D, free to play in your browser.';

    $schema = [
        Schema::page('WebPage', $pageTitle, $pageDescription, route('games'), ['about' => [['@id' => Schema::id('person')], ['@id' => Schema::id('dragon-scale-games')]], 'mainEntity' => ['@id' => Schema::id('salpakan-tactics')]]),
        Schema::videoGame(),
        Schema::breadcrumbs([['Game Development', route('games')]]),
    ];

    if ($faqs->isNotEmpty()) {
        $schema[] = Schema::faqPage($faqs, route('games'));
    }

    $facts = [
        ['Free', 'To play in your browser'],
        ['3D', 'A Filipino classic, rebuilt'],
        ['1v1', 'Play the AI or anyone online'],
    ];

    $reasons = [
        ['users', 'Play together', 'With friends at home, or with anyone in the world — one match is all it takes.'],
        ['flag', 'Keep classics alive', 'Salpakan is a Filipino classic. Rebuilding it brings it to a new generation.'],
        ['shield', 'Fair play, always', 'Every match is free. You can buy how your board looks — never a way to win.'],
        ['target', 'Learn by playing', 'Strategy, bluffing and reading your rival — skills that stick.'],
    ];

    $craft = [
        ['cpu', 'Game AI', 'An AI opponent you can play right away — the same thinking I bring to custom AI for businesses.'],
        ['globe', 'Plays anywhere', 'Phone, tablet and PC in the browser, with Android and Steam on the way.'],
        ['trophy', 'Built to come back to', 'Ranked seasons, guilds and leaderboards down to your city and province.'],
        ['shield', 'Safe by design', 'Chat filters, reporting and blocking from day one; player data is never sold.'],
    ];

    // Board: 6 x 4 cells; a few pieces hop to show play.
    $pieces = [
        2 => ['GEN', '#ff6b98', '0s', 'calc(131.6% + 6px)', '0px'],
        9 => ['SPY', '#ff6b98', '1.2s', '0px', 'calc(-131.6% - 6px)'],
        15 => ['?', '#b3b7cf', '2.4s', 'calc(-131.6% - 6px)', '0px'],
        20 => ['?', '#b3b7cf', '3.6s', '0px', 'calc(-131.6% - 6px)'],
    ];
@endphp

<x-layouts.app :title="$pageTitle" :description="$pageDescription" :schema="$schema" :image="asset('images/salpakan-tactics-filipino-3d-board-game-1200.jpg')" image-alt="Salpakan Tactics! — free to play in your browser">
    <x-pillar-tabs active="games" />

    <div class="accent-pink">
        {{-- ======================================================== HERO --}}
        <x-pillar-hero
            id="games-title"
            kicker="John Tugare · Game Developer · Dragon Scale Games"
            badge="Game development"
            badge-icon="gamepad"
            lead="I run Dragon Scale Games, an indie studio from the Philippines making friendly games you can pick up in a minute and play for years — starting with a Filipino classic."
            :facts="$facts"
        >
            Games made to be <span class="hl-bar">played together.</span>

            <x-slot:mark>
                <x-brand.dragonscale-mark-animated class="w-full" />
            </x-slot:mark>

            <x-slot:actions>
                <a href="{{ $game['play_url'] }}" class="btn btn-accent btn-lg" target="_blank" rel="noopener"><x-icon name="play" /> Play Salpakan Tactics!</a>
                <a href="{{ $studio['url'] }}" class="btn btn-ghost btn-lg" target="_blank" rel="noopener">Dragon Scale Games <x-icon name="external" /></a>
            </x-slot:actions>

            <x-slot:media>
                <figure class="hero-media">
                    <x-picture name="salpakan-tactics-filipino-3d-board-game" :widths="[640, 1200]" sizes="(min-width: 1024px) 28rem, 92vw" alt="Salpakan Tactics! — the Filipino classic, now in 3D" width="1200" height="630" :eager="true" img-class="aspect-[4/3] w-full object-cover" />
                    <figcaption class="hero-caption">
                        <span>
                            <span class="block text-sm font-bold text-ink-950">Salpakan Tactics!</span>
                            <span class="block text-xs text-ink-500">Free 3D Filipino board game · in your browser</span>
                        </span>
                        <span class="badge-accent shrink-0"><span class="dot-live"></span> Out now</span>
                    </figcaption>
                </figure>
            </x-slot:media>
        </x-pillar-hero>

        {{-- ============================================== WHY IT MATTERS --}}
        <section class="section section-alt" aria-labelledby="games-why-title">
            <div class="container-x">
                <x-section-heading id="games-why-title" eyebrow="Why it matters" lead="Good games are shared moments — across a table, across the country or across the world. That is what Dragon Scale Games is built for.">
                    Play brings people <span class="hl-bar">together.</span>
                </x-section-heading>

                <div class="mt-8 grid items-center gap-6 lg:grid-cols-[0.85fr_1.15fr]">
                    <figure class="viz p-4 sm:p-5" data-reveal>
                        <div class="dsg-board" aria-hidden="true">
                            @for ($i = 0; $i < 24; $i++)
                                <span class="dsg-cell">
                                    @isset($pieces[$i])
                                        @php([$rank, $color, $delay, $dx, $dy] = $pieces[$i])
                                        <span class="dsg-piece-in" style="--c: {{ $color }}; --delay: {{ $delay }}; --dx: {{ $dx }}; --dy: {{ $dy }}">{{ $rank }}</span>
                                    @endisset
                                </span>
                            @endfor
                        </div>
                        <figcaption class="mt-3 text-center text-xs text-ink-500">Hidden ranks. Bold bluffs. One flag to capture.</figcaption>
                    </figure>
                    <div class="grid gap-3 sm:grid-cols-2">
                        @foreach ($reasons as [$icon, $title, $text])
                            <article class="group card card-hover flex gap-4 p-5 sm:block" data-reveal style="--d: {{ $loop->index * 70 }}ms">
                                <span class="icon-badge"><x-icon :name="$icon" class="size-5" /></span>
                                <div>
                                    <h3 class="h-card sm:mt-4">{{ $title }}</h3>
                                    <p class="mt-1.5 text-sm leading-relaxed text-ink-600">{{ $text }}</p>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        {{-- ===================================================== SPOTLIGHT --}}
        <section class="section" aria-label="Salpakan Tactics!">
            <div class="container-x">
                <x-brand.dragonscale-card data-reveal />
                <div class="mt-6 grid gap-4 md:grid-cols-3">
                    @foreach ([
                        ['salpakan-tactics-gameplay-match', 'A match against the AI General, with power-up cards and a 30-second clock', 'Play the AI or anyone online'],
                        ['salpakan-tactics-arena-philippine-myths', 'Diwata’s Grove, an arena inspired by Philippine myths', 'Diwata’s Grove · Philippines'],
                        ['salpakan-tactics-arena-japan', 'Shrine Path, an arena inspired by Japan', 'Shrine Path · Japan'],
                    ] as [$image, $alt, $caption])
                        <figure @class(['card overflow-hidden', 'max-sm:hidden' => ! $loop->first]) data-reveal style="--d: {{ $loop->index * 70 }}ms">
                            <x-picture :name="$image" :widths="[640, 960]" sizes="(min-width: 768px) 33vw, 100vw" :alt="$alt" width="960" height="540" img-class="aspect-video w-full object-cover" />
                            <figcaption class="px-4 py-3 text-sm font-semibold text-ink-600">{{ $caption }}</figcaption>
                        </figure>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ========================================================= CRAFT --}}
        <section class="section section-alt" aria-labelledby="craft-title">
            <div class="container-x">
                <x-section-heading id="craft-title" eyebrow="How I make games" lead="The same engineering discipline I use for client software — with players at the centre.">
                    Engineering, but <span class="hl-bar">fun.</span>
                </x-section-heading>
                <div class="mt-7 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($craft as [$icon, $title, $text])
                        <article class="group card card-hover flex gap-4 p-5 sm:block" data-reveal style="--d: {{ $loop->index * 70 }}ms">
                            <span class="icon-badge"><x-icon :name="$icon" class="size-5" /></span>
                            <div>
                                <h3 class="h-card sm:mt-4">{{ $title }}</h3>
                                <p class="mt-1.5 text-sm leading-relaxed text-ink-600">{{ $text }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
                <div class="card mt-4 flex items-center gap-4 p-5" data-reveal>
                    <span class="icon-badge"><x-icon name="spark" class="size-5" /></span>
                    <p><span class="block font-bold text-ink-950">Our next game is in the forge</span><span class="text-sm text-ink-600">Something new is being made at Dragon Scale Games.</span></p>
                </div>
            </div>
        </section>

        {{-- =========================================================== FAQ --}}
        @if ($faqs->isNotEmpty())
            <section class="section" aria-labelledby="games-faq-title">
                <div class="container-x grid gap-8 lg:grid-cols-[0.75fr_1.25fr] lg:gap-12">
                    <x-section-heading id="games-faq-title" eyebrow="FAQ" lead="John Tugare, Dragon Scale Games and Salpakan Tactics!">
                        Games, <span class="hl-bar">answered</span>
                    </x-section-heading>
                    <x-faq-list :faqs="$faqs" />
                </div>
            </section>
        @endif

        <x-cta-band title="Want to build something people love to use?" lead="Games taught me to build software people actually enjoy. Let’s bring that to your product." />
    </div>
</x-layouts.app>
