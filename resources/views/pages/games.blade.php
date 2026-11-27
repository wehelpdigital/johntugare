@php
    use App\Support\Schema;

    $game = config('profile.game');
    $studio = config('profile.ventures.games');
    $pageTitle = 'Game Developer — John Tugare & Dragon Scale Games (Salpakan Tactics!)';
    $pageDescription = 'John Tugare is a Filipino game developer and founder of Dragon Scale Games, the indie studio behind Salpakan Tactics! — the Filipino board game classic rebuilt in 3D, free to play in your browser.';

    $schema = [
        Schema::page('WebPage', $pageTitle, $pageDescription, route('games'), ['about' => [['@id' => Schema::id('person')], ['@id' => Schema::id('dragon-scale-games')]], 'mainEntity' => ['@id' => Schema::id('salpakan-tactics')]]),
        Schema::videoGame(),
        Schema::breadcrumbs([['Games', route('games')]]),
    ];

    if ($faqs->isNotEmpty()) {
        $schema[] = Schema::faqPage($faqs, route('games'));
    }

    $craft = [
        ['cpu', 'Game AI', 'An AI opponent you can play right away — the same thinking I bring to custom AI for businesses.'],
        ['users', 'Built to play together', 'Online matches, guilds, ranked seasons and leaderboards down to your city and province.'],
        ['shield', 'Fair & safe', 'Purchases change how your board looks, never a way to win. Chat filters, reporting and blocking from day one.'],
        ['globe', 'Plays anywhere', 'Phone, tablet and PC in the browser — no download — with Android and Steam on the way.'],
    ];
@endphp

<x-layouts.app :title="$pageTitle" :description="$pageDescription" :schema="$schema" :image="asset('images/salpakan-tactics-filipino-3d-board-game-1200.jpg')" image-alt="Salpakan Tactics! logo over the 3D board — free to play in your browser">
    <x-page-hero eyebrow="Game developer · Dragon Scale Games" :crumbs="[['Games', null]]" lead="Dragon Scale started as my web development studio. Today it is also an indie game studio making bright, friendly games you can pick up in a minute and play for years — starting with a Filipino classic.">
        Games made to be played <span class="text-ember-400">together</span>
        <x-slot:actions>
            <a href="{{ $game['play_url'] }}" class="btn btn-ember btn-lg" target="_blank" rel="noopener" data-magnetic><x-icon name="play" /> Play Salpakan Tactics! free</a>
            <a href="{{ $studio['url'] }}" class="btn btn-ghost btn-lg" target="_blank" rel="noopener">Visit Dragon Scale Games <x-icon name="external" /></a>
        </x-slot:actions>
    </x-page-hero>

    {{-- Salpakan Tactics! --}}
    <section class="relative pb-12" aria-labelledby="game-title">
        <div class="container-x grid items-center gap-8 lg:grid-cols-[1.15fr_0.85fr]">
            <figure class="group card card-ember overflow-hidden" data-reveal="left">
                <x-picture name="salpakan-tactics-filipino-3d-board-game" :widths="[640, 1200]" sizes="(min-width: 1024px) 55vw, 100vw" alt="Salpakan Tactics! — the Filipino classic, now in 3D. Free to play, easy to learn, in your browser." width="1200" height="630" :eager="true" img-class="w-full transition-transform duration-1000 group-hover:scale-[1.03]" />
            </figure>
            <div data-reveal="right">
                <span class="chip chip-ember"><span class="dot-live"></span> Out now · Free to play</span>
                <h2 id="game-title" class="h-section mt-3">{{ $game['name'] }}</h2>
                <p class="mt-1 text-sm font-bold text-ember-300">{{ $game['tagline'] }} · {{ $game['genre'] }}</p>
                <p class="text-lead mt-3">{{ $game['description'] }}</p>
                <ul class="mt-5 grid gap-2 sm:grid-cols-2">
                    @foreach ($game['features'] as $feature)
                        <li class="flex gap-2 text-sm text-ink-200"><x-icon name="check" class="mt-0.5 size-4 shrink-0 text-ember-400" stroke="2.6" /> {{ $feature }}</li>
                    @endforeach
                </ul>
                <div class="mt-5 flex flex-wrap gap-2">
                    @foreach ($game['platforms'] as [$platform, $status])
                        <span @class(['chip', 'chip-ember' => $status === 'Play now'])>{{ $platform }} · {{ $status }}</span>
                    @endforeach
                </div>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ $game['play_url'] }}" class="btn btn-ember" target="_blank" rel="noopener"><x-icon name="play" /> Play in your browser</a>
                    <a href="{{ $game['url'] }}" class="btn btn-ghost" target="_blank" rel="noopener">Game page <x-icon name="external" /></a>
                </div>
            </div>
        </div>
    </section>

    {{-- Gallery --}}
    <section class="section section-alt" aria-labelledby="gallery-title">
        <div class="container-x">
            <x-section-heading id="gallery-title" eyebrow="Inside the game" lead="A bright 3D board, power-up cards, a clock, taunts — and arenas inspired by cultures around the world.">
                The battlefield classic, <span class="hl-ember">made new</span>
            </x-section-heading>
            <div class="mt-8 grid gap-4 md:grid-cols-3">
                @foreach ([
                    ['salpakan-tactics-gameplay-match', 'A match against the AI General, with power-up cards and a 30-second clock', 'Play the AI or anyone online'],
                    ['salpakan-tactics-arena-philippine-myths', 'Diwata’s Grove, an arena inspired by Philippine myths', 'Diwata’s Grove · Philippines'],
                    ['salpakan-tactics-arena-japan', 'Shrine Path, an arena inspired by Japan', 'Shrine Path · Japan'],
                ] as [$image, $alt, $caption])
                    <figure class="group card overflow-hidden" data-reveal style="--d: {{ $loop->index * 70 }}ms">
                        <x-picture :name="$image" :widths="[640, 960]" sizes="(min-width: 768px) 33vw, 100vw" :alt="$alt" width="960" height="540" img-class="aspect-video w-full object-cover transition-transform duration-1000 group-hover:scale-105" />
                        <figcaption class="px-4 py-3 text-xs font-bold text-ink-300">{{ $caption }}</figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Craft --}}
    <section class="section" aria-labelledby="craft-title">
        <div class="container-x grid gap-8 lg:grid-cols-[0.8fr_1.2fr] lg:gap-12">
            <div>
                <x-section-heading id="craft-title" eyebrow="How I make games" lead="Games use everything I know as an engineer — AI, real-time systems, payments, safety and performance — packed into something people simply enjoy.">
                    Engineering, but <span class="hl-ember">fun</span>
                </x-section-heading>
                <div class="card card-ember mt-6 p-5" data-reveal>
                    <p class="text-[0.68rem] font-extrabold uppercase tracking-[0.2em] text-ember-300">Our next game</p>
                    <p class="mt-1 text-lg font-black uppercase">In the forge</p>
                    <p class="mt-1 text-sm text-ink-300">Something new is being made at Dragon Scale Games.</p>
                </div>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                @foreach ($craft as [$icon, $title, $text])
                    <article class="group card card-hover p-5" data-reveal style="--d: {{ $loop->index * 70 }}ms" data-spotlight>
                        <span class="icon-badge icon-badge-ember"><x-icon :name="$icon" class="size-5" /></span>
                        <h3 class="h-card mt-4">{{ $title }}</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-ink-300">{{ $text }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    @if ($faqs->isNotEmpty())
        <section class="section section-alt" aria-labelledby="games-faq-title">
            <div class="container-x grid gap-8 lg:grid-cols-[0.75fr_1.25fr] lg:gap-12">
                <x-section-heading id="games-faq-title" eyebrow="FAQ">Games, <span class="hl-ember">answered</span></x-section-heading>
                <x-faq-list :faqs="$faqs" />
            </div>
        </section>
    @endif

    <x-cta-band title="Want to build something people love to use?" lead="Games taught me to build software people actually enjoy. Let’s bring that to your AI product, platform or app." />
</x-layouts.app>
