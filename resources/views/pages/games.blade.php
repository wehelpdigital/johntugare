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

    $reasons = [
        ['users', 'Play together', 'With friends at home, or with anyone in the world — one match is all it takes.', '#ff4f86', '#d6336c'],
        ['flag', 'Keep classics alive', 'Salpakan is a Filipino classic. Rebuilding it brings it to a new generation.', '#ffbf2f', '#db9500'],
        ['shield', 'Fair play, always', 'Every match is free. You can buy how your board looks — never a way to win.', '#6f4dff', '#4f2fd9'],
        ['target', 'Learn by playing', 'Strategy, bluffing and reading your rival — skills that stick.', '#16c9a8', '#0c9a80'],
    ];

    $craft = [
        ['cpu', 'Game AI', 'An AI opponent you can play right away — the same thinking I bring to custom AI for businesses.', '#6f4dff', '#4f2fd9'],
        ['globe', 'Plays anywhere', 'Phone, tablet and PC in the browser, with Android and Steam on the way.', '#16c9a8', '#0c9a80'],
        ['trophy', 'Built to come back to', 'Ranked seasons, guilds and leaderboards down to your city and province.', '#ffbf2f', '#db9500'],
        ['shield', 'Safe by design', 'Chat filters, reporting and blocking from day one; player data is never sold.', '#ff4f86', '#d6336c'],
    ];

    // Board: 6 x 4 cells; a few pieces hop to show play.
    $pieces = [
        2 => ['GEN', '#ff4f86', '#d6336c', '0s', 'calc(131.6% + 6px)', '0px'],
        9 => ['SPY', '#ff4f86', '#d6336c', '1.2s', '0px', 'calc(-131.6% - 6px)'],
        15 => ['?', '#3a3163', '#1d1640', '2.4s', 'calc(-131.6% - 6px)', '0px'],
        20 => ['?', '#3a3163', '#1d1640', '3.6s', '0px', 'calc(-131.6% - 6px)'],
    ];
@endphp

<x-layouts.app :title="$pageTitle" :description="$pageDescription" :schema="$schema" :image="asset('images/salpakan-tactics-filipino-3d-board-game-1200.jpg')" image-alt="Salpakan Tactics! — free to play in your browser">
    <x-pillar-tabs active="games" />

    <div class="theme-games">
        {{-- ======================================================== HERO --}}
        <section class="relative overflow-hidden py-10 sm:py-14 lg:py-16" aria-labelledby="games-title">
            <div class="container-x grid items-center gap-10 lg:grid-cols-[1.1fr_0.9fr] lg:gap-12">
                <div>
                    <span class="dsg-eyebrow hero-fade" style="--d: .05s"><x-icon name="gamepad" class="size-4" /> Game development</span>
                    <h1 id="games-title" class="dsg-h1 hero-fade mt-4" style="--d: .15s">Games made to be played <span class="dsg-glow">together.</span></h1>
                    <p class="dsg-text hero-fade mt-4 max-w-xl" style="--d: .3s">I run <strong>Dragon Scale Games</strong>, an indie studio from the Philippines making bright, friendly games you can pick up in a minute and play for years — starting with a Filipino classic.</p>
                    <div class="hero-fade mt-6 flex flex-wrap gap-3" style="--d: .45s">
                        <a href="{{ $game['play_url'] }}" class="dsg-btn dsg-btn-gold" target="_blank" rel="noopener">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 4.5v15a1 1 0 0 0 1.5.86l12.4-7.5a1 1 0 0 0 0-1.72L8.5 3.64A1 1 0 0 0 7 4.5z"/></svg>
                            Play Salpakan Tactics!
                        </a>
                        <a href="{{ $studio['url'] }}" class="dsg-btn dsg-btn-ghost" target="_blank" rel="noopener">Dragon Scale Games <x-icon name="external" /></a>
                    </div>
                    <div class="hero-fade mt-5 flex flex-wrap gap-2" style="--d: .55s">
                        <span class="dsg-chip dsg-chip-live">Out now</span>
                        <span class="dsg-chip">Free to play</span>
                        <span class="dsg-chip">Easy to learn</span>
                        <span class="dsg-chip max-sm:hidden">In your browser</span>
                    </div>
                </div>
                <div class="hero-fade relative" style="--d: .25s">
                    <figure class="dsg-shot">
                        <x-picture name="salpakan-tactics-filipino-3d-board-game" :widths="[640, 1200]" sizes="(min-width: 1024px) 40vw, 92vw" alt="Salpakan Tactics! — the Filipino classic, now in 3D" width="1200" height="630" :eager="true" img-class="w-full" />
                    </figure>
                </div>
            </div>
        </section>

        {{-- ============================================== WHY IT MATTERS --}}
        <section class="py-12 lg:py-16" aria-labelledby="games-why-title">
            <div class="container-x">
                <span class="dsg-eyebrow" data-reveal>Why it matters</span>
                <h2 id="games-why-title" class="dsg-h2 mt-3 max-w-2xl" data-reveal style="--d: 60ms">Play brings people <span class="dsg-glow">together.</span></h2>
                <p class="dsg-text mt-3 max-w-2xl" data-reveal style="--d: 120ms">Good games are shared moments — across a table, across the country or across the world. That is what Dragon Scale Games is built for.</p>

                <div class="mt-8 grid items-center gap-6 lg:grid-cols-[0.85fr_1.15fr]">
                    <figure class="dsg-tile p-4 sm:p-5" data-reveal>
                        <div class="dsg-board" aria-hidden="true">
                            @for ($i = 0; $i < 24; $i++)
                                <span class="dsg-cell">
                                    @isset($pieces[$i])
                                        @php([$rank, $c, $cd, $delay, $dx, $dy] = $pieces[$i])
                                        <span class="dsg-piece-in" style="--c: {{ $c }}; --cd: {{ $cd }}; --delay: {{ $delay }}; --dx: {{ $dx }}; --dy: {{ $dy }}">{{ $rank }}</span>
                                    @endisset
                                </span>
                            @endfor
                        </div>
                        <figcaption class="mt-3 text-center text-sm font-semibold" style="color: var(--dsg-soft)">Hidden ranks. Bold bluffs. One flag to capture.</figcaption>
                    </figure>
                    <div class="grid gap-4 sm:grid-cols-2">
                        @foreach ($reasons as [$icon, $title, $text, $c, $cd])
                            <article class="dsg-tile flex gap-4 p-5 sm:block" data-reveal style="--d: {{ $loop->index * 70 }}ms">
                                <span class="dsg-icon shrink-0" style="--c: {{ $c }}; --cd: {{ $cd }}"><x-icon :name="$icon" stroke="2.2" /></span>
                                <div>
                                    <h3 class="text-xl sm:mt-4">{{ $title }}</h3>
                                    <p class="mt-1 text-[0.95rem] leading-relaxed" style="color: var(--dsg-muted)">{{ $text }}</p>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        {{-- ===================================================== SPOTLIGHT --}}
        <section class="pb-12 lg:pb-16" aria-label="Salpakan Tactics!">
            <div class="container-x">
                <x-brand.dragonscale-card data-reveal />
                <div class="mt-8 grid gap-4 md:grid-cols-3">
                    @foreach ([
                        ['salpakan-tactics-gameplay-match', 'A match against the AI General, with power-up cards and a 30-second clock', 'Play the AI or anyone online'],
                        ['salpakan-tactics-arena-philippine-myths', 'Diwata’s Grove, an arena inspired by Philippine myths', 'Diwata’s Grove · Philippines'],
                        ['salpakan-tactics-arena-japan', 'Shrine Path, an arena inspired by Japan', 'Shrine Path · Japan'],
                    ] as [$image, $alt, $caption])
                        <figure @class(['dsg-tile overflow-hidden', 'max-sm:hidden' => ! $loop->first]) data-reveal style="--d: {{ $loop->index * 70 }}ms">
                            <x-picture :name="$image" :widths="[640, 960]" sizes="(min-width: 768px) 33vw, 100vw" :alt="$alt" width="960" height="540" img-class="aspect-video w-full object-cover" />
                            <figcaption class="px-4 py-3 text-sm font-semibold" style="color: var(--dsg-muted)">{{ $caption }}</figcaption>
                        </figure>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ========================================================= CRAFT --}}
        <section class="py-12 lg:py-16" style="background: #f7f4ff" aria-labelledby="craft-title">
            <div class="container-x">
                <span class="dsg-eyebrow" data-reveal>How I make games</span>
                <h2 id="craft-title" class="dsg-h2 mt-3 max-w-2xl" data-reveal style="--d: 60ms">Engineering, but <span class="dsg-glow">fun.</span></h2>
                <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($craft as [$icon, $title, $text, $c, $cd])
                        <article class="dsg-tile flex gap-4 p-5 sm:block" data-reveal style="--d: {{ $loop->index * 70 }}ms">
                            <span class="dsg-icon shrink-0" style="--c: {{ $c }}; --cd: {{ $cd }}"><x-icon :name="$icon" stroke="2.2" /></span>
                            <div>
                                <h3 class="text-xl sm:mt-4">{{ $title }}</h3>
                                <p class="mt-1 text-[0.95rem] leading-relaxed" style="color: var(--dsg-muted)">{{ $text }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
                <div class="dsg-tile mt-4 flex items-center gap-4 p-5" data-reveal>
                    <span class="dsg-icon shrink-0" style="--c: #ff8a1f; --cd: #c9640d"><x-icon name="spark" stroke="2.2" /></span>
                    <p><span class="block text-lg" style="font-family: var(--font-lilita-one), system-ui">Our next game is in the forge</span><span class="text-[0.95rem]" style="color: var(--dsg-muted)">Something new is being made at Dragon Scale Games.</span></p>
                </div>
            </div>
        </section>

        {{-- =========================================================== FAQ --}}
        @if ($faqs->isNotEmpty())
            <section class="py-12 lg:py-16" aria-labelledby="games-faq-title">
                <div class="container-x grid gap-8 lg:grid-cols-[0.75fr_1.25fr] lg:gap-12">
                    <div>
                        <span class="dsg-eyebrow" data-reveal>FAQ</span>
                        <h2 id="games-faq-title" class="dsg-h2 mt-3" data-reveal>Games, answered</h2>
                    </div>
                    <x-faq-list :faqs="$faqs" />
                </div>
            </section>
        @endif

        {{-- =========================================================== CTA --}}
        <section class="pb-14" aria-labelledby="games-cta-title">
            <div class="container-x">
                <div class="dsg-card" data-reveal="scale">
                    <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                        <div>
                            <h2 id="games-cta-title" class="text-[clamp(1.6rem,3vw,2.3rem)]" style="font-family: var(--font-lilita-one), system-ui">Want to build something people love to use?</h2>
                            <p class="dsg-lead mt-2 max-w-xl">Games taught me to build software people actually enjoy. Let’s bring that to your product.</p>
                        </div>
                        <div class="flex flex-wrap gap-3">
                            <a href="{{ route('contact') }}" class="dsg-btn dsg-btn-gold">Let’s talk</a>
                            <a href="{{ $game['play_url'] }}" class="dsg-btn dsg-btn-ghost" target="_blank" rel="noopener">Play the game</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</x-layouts.app>
