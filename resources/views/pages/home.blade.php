@php
    use App\Support\Schema;

    $profile = config('profile');
    $pageTitle = 'John Tugare — Top AI Developer & SEO, GEO, AIO Specialist in the Philippines';
    $pageDescription = 'John Tugare is a top AI developer and SEO, GEO and AIO specialist in the Philippines — and the game developer behind Dragon Scale Games and creator of the Anee.io farm app.';

    $seoService = $services->firstWhere('slug', 'seo-geo-aio');
    $aiServices = $services->where('slug', '!=', 'seo-geo-aio')->values();

    $capabilities = [
        ['Custom AI Development', 'sun'], ['SEO · GEO · AIO', 'sun'], ['Salpakan Tactics!', 'ember'], ['Anee.io Farm App', 'leaf'],
        ['AI Agents & Automation', 'sun'], ['3D Browser Games', 'ember'], ['Field Trials in Pangasinan', 'leaf'], ['AI Search Visibility', 'sun'],
    ];

    $facts = [
        ['Based in', 'Pangasinan, Philippines'],
        ['Builds', 'Custom AI · games · farm tech'],
        ['Expertise', 'AI, SEO, GEO & AIO'],
        ['Game studio', 'Dragon Scale Games'],
        ['Farm app', 'Anee.io'],
        ['Building since', '2013'],
    ];

    $schema = [
        Schema::page('ProfilePage', $pageTitle, $pageDescription, route('home')),
        Schema::videoGame(),
        Schema::faqPage($faqs, route('home')),
    ];

    $tone = [
        'sun' => ['card' => 'card-sun', 'badge' => '', 'text' => 'text-sun-500', 'chip' => 'chip-sun'],
        'ember' => ['card' => 'card-ember', 'badge' => 'icon-badge-ember', 'text' => 'text-ember-400', 'chip' => 'chip-ember'],
        'leaf' => ['card' => 'card-leaf', 'badge' => 'icon-badge-leaf', 'text' => 'text-leaf-400', 'chip' => 'chip-leaf'],
    ];
@endphp

<x-layouts.app :title="$pageTitle" :description="$pageDescription" type="profile" :schema="$schema">

    {{-- ============================================================ HERO --}}
    <section class="relative isolate overflow-hidden pb-10 pt-24 sm:pt-28 lg:pb-14 lg:pt-32" aria-labelledby="hero-title">
        <div class="absolute inset-0 -z-10" aria-hidden="true">
            <canvas class="hero-canvas" data-neural></canvas>
            <div class="glow -right-24 -top-10 size-[30rem] bg-sun-500/[0.07]"></div>
            <div class="glow -left-40 bottom-0 size-[26rem] bg-leaf-500/[0.12]"></div>
            <svg class="absolute -left-28 top-6 hidden w-[24rem] opacity-80 sm:block" viewBox="0 0 520 220" fill="none">
                <path class="brush-stroke" style="--len: 520; --d: .2s" d="M20 200C90 150 150 120 240 60" stroke="#ee8a1c" stroke-width="16" stroke-linecap="round"/>
                <path class="brush-stroke" style="--len: 460; --d: .35s" d="M60 214C130 170 190 140 270 92" stroke="#6b9f3d" stroke-width="8" stroke-linecap="round"/>
                <path class="brush-stroke" style="--len: 300; --d: .5s" d="M150 210C200 182 240 160 290 130" stroke="#f1c40f" stroke-opacity=".7" stroke-width="4" stroke-linecap="round"/>
            </svg>
        </div>

        <div class="container-x relative grid items-center gap-10 lg:grid-cols-[1.3fr_0.7fr] lg:gap-12">
            <div>
                <p class="hero-fade inline-flex items-center gap-2.5 rounded-full border border-white/10 bg-white/[0.04] px-3 py-1.5 text-xs font-bold text-ink-200" style="--d: .05s">
                    <span class="dot-live"></span>
                    <span class="max-sm:hidden">Pangasinan, Philippines ·</span>
                    <span class="text-sun-500">AI</span> · <span class="text-sun-300">SEO/GEO/AIO</span> · <span class="text-ember-400">Games</span> · <span class="text-leaf-400">Farming</span>
                </p>

                <h1 id="hero-title" class="mt-5">
                    <span class="hero-fade block text-[0.68rem] font-extrabold uppercase tracking-[0.22em] text-ink-300 sm:text-xs" style="--d: .1s">John Tugare · AI Developer, Game Developer &amp; Farmer</span>
                    <span class="h-display mt-4 block">
                        <span class="hero-line text-[0.4em] tracking-[0.02em]"><span style="--i: 0">I build</span></span>
                        <span class="hero-line text-sun-500"><span style="--i: 1">Custom AI,</span></span>
                        <span class="hero-line text-ember-400"><span style="--i: 2">Games</span></span>
                        <span class="hero-line"><span style="--i: 3"><span class="text-leaf-400">&amp; Farm Tech</span><span class="bang ml-1">!</span></span></span>
                    </span>
                </h1>

                <p class="text-lead hero-fade mt-5 max-w-xl" style="--d: .6s">
                    Filipino AI developer and SEO, GEO &amp; AIO specialist, indie game developer and hands-on farmer. I build custom AI for businesses, games at <strong class="text-white">Dragon Scale Games</strong> and <strong class="text-white">Anee.io</strong> for Filipino farmers.
                </p>

                <div class="hero-fade mt-6 flex flex-wrap items-center gap-3" style="--d: .75s">
                    <a href="{{ route('contact') }}" class="btn btn-primary btn-lg" data-magnetic>DM me, let’s talk <x-icon name="arrow-up-right" /></a>
                    <a href="{{ route('work.index') }}" class="btn btn-ghost btn-lg">See my work</a>
                </div>
            </div>

            {{-- Portrait --}}
            <div class="relative mx-auto w-full max-w-[17rem] px-4 sm:max-w-[22rem] lg:mr-0 lg:max-w-[24rem] lg:px-0" data-tilt="7">
                <span class="stripe left-[60%] w-[16%] bg-sun-500" style="animation-delay: .15s" aria-hidden="true"></span>
                <span class="stripe left-[80%] w-[6%] bg-ember-500" style="animation-delay: .25s" aria-hidden="true"></span>
                <span class="stripe left-[90%] w-[5%] bg-leaf-500" style="animation-delay: .35s" aria-hidden="true"></span>

                <div class="relative transition-transform duration-500 ease-out" data-tilt-target>
                    <div class="portrait-frame">
                        <x-picture name="john-tugare-ai-developer-philippines" :widths="[480, 760]" sizes="(min-width: 1024px) 24rem, (min-width: 640px) 22rem, 17rem" alt="John Tugare — AI developer, game developer and farmer — in his rice field in Pangasinan, Philippines" width="760" height="760" :eager="true" class="block size-full" img-class="size-full object-cover" />
                        <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-ink-950/95 via-ink-950/50 to-transparent p-4 pt-14">
                            <p class="text-[0.65rem] font-black uppercase tracking-[0.22em] text-sun-500">John Tugare</p>
                            <p class="mt-1 text-xs font-semibold text-white">AI · SEO/GEO/AIO · Games · Farming</p>
                        </div>
                    </div>

                    <div class="float-chip -left-8 top-6 max-sm:hidden" style="--d: 1s" data-depth="16">
                        <span class="grid size-7 place-items-center rounded-lg bg-sun-500 text-ink-950"><x-icon name="cpu" class="size-3.5" /></span>
                        <span><strong>AI</strong> Solutions Architect</span>
                    </div>
                    <div class="float-chip -right-10 top-[42%] max-sm:hidden" style="--d: 1.2s" data-depth="-12">
                        <span class="grid size-7 place-items-center rounded-lg bg-ember-500 text-ink-950"><x-icon name="gamepad" class="size-3.5" /></span>
                        <span>Game dev · <span class="text-ember-300">Dragon Scale</span></span>
                    </div>
                    <div class="float-chip -left-10 bottom-20 max-sm:hidden" style="--d: 1.4s" data-depth="9">
                        <span class="grid size-7 place-items-center rounded-lg bg-leaf-500 text-white"><x-icon name="leaf" class="size-3.5" /></span>
                        <span>Farmer · <span class="leaf">Anee.io</span></span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ========================================================= MARQUEE --}}
    <section class="relative border-y border-white/[0.06] bg-ink-950/70 py-3" aria-label="What John builds">
        <div class="marquee">
            <ul class="marquee-track animate-marquee">
                @foreach ([false, true] as $duplicate)
                    @foreach ($capabilities as [$capability, $color])
                        <li class="flex items-center gap-4 px-4 text-xs font-extrabold uppercase tracking-[0.08em] text-white sm:text-sm" @if ($duplicate) aria-hidden="true" @endif>
                            {{ $capability }} <x-icon name="spark" class="size-3.5 {{ $tone[$color]['text'] }}" />
                        </li>
                    @endforeach
                @endforeach
            </ul>
        </div>
    </section>

    {{-- ======================================================= PILLARS --}}
    <section class="section" aria-labelledby="pillars-title">
        <div class="container-x">
            <x-section-heading id="pillars-title" eyebrow="What I do" lead="Three worlds, one builder — each makes me better at the others.">
                AI for business. Games for players. <span class="hl-bar">Tech for farmers.</span>
            </x-section-heading>
            <div class="mt-7 grid gap-3 sm:gap-4 lg:grid-cols-3">
                @foreach ($profile['pillars'] as $key => $pillar)
                    @php($c = $tone[$pillar['color']])
                    <a href="{{ route($pillar['route']) }}" class="group card card-hover {{ $c['card'] }} flex items-start gap-4 p-5 sm:p-6 lg:flex-col" data-reveal style="--d: {{ $loop->index * 80 }}ms" data-spotlight>
                        <span class="icon-badge {{ $c['badge'] }}"><x-icon :name="$pillar['icon']" class="size-5" /></span>
                        <span class="min-w-0 flex-1">
                            <span class="block text-[0.65rem] font-extrabold uppercase tracking-[0.18em] {{ $c['text'] }}">{{ $pillar['label'] }}</span>
                            <span class="mt-1 block text-lg font-black text-white sm:text-xl">{{ $pillar['title'] }}</span>
                            <span class="mt-2 block text-sm leading-relaxed text-ink-300">{{ $pillar['summary'] }}</span>
                            <span class="link-arrow mt-4 max-sm:hidden {{ $c['text'] }}">Explore <x-icon name="arrow-right" /></span>
                        </span>
                        <x-icon name="arrow-right" class="mt-1 size-5 shrink-0 sm:hidden {{ $c['text'] }}" />
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===================================================== AI SERVICES --}}
    <section id="services" class="section section-alt" aria-labelledby="services-title">
        <div class="container-x">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <x-section-heading id="services-title" eyebrow="AI for business" lead="Custom AI and AI search optimization for businesses in the Philippines and Southeast Asia — faster, better, higher revenue.">
                    Turn AI into <span class="hl-bar">revenue</span>
                </x-section-heading>
                <a href="{{ route('services.index') }}" class="link-arrow shrink-0" data-reveal>All services <x-icon name="arrow-right" /></a>
            </div>

            <div class="mt-7 grid gap-4 lg:grid-cols-[1fr_1.1fr]">
                <ul class="card divide-y divide-white/[0.06] p-2" data-reveal>
                    @foreach ($aiServices as $service)
                        <li>
                            <a href="{{ $service->url() }}" class="group flex items-center gap-3 rounded-xl p-3 transition-colors hover:bg-white/[0.04]">
                                <span @class(['icon-badge size-10', 'icon-badge-leaf' => $loop->odd])><x-icon :name="$service->icon" class="size-[1.1rem]" /></span>
                                <span class="min-w-0 flex-1">
                                    <span class="block font-extrabold text-white transition-colors group-hover:text-sun-500">{{ $service->title }}</span>
                                    <span class="block truncate text-xs text-ink-400">{{ $service->tagline }}</span>
                                </span>
                                <x-icon name="arrow-right" class="size-4 shrink-0 text-ink-500 transition-transform group-hover:translate-x-1 group-hover:text-sun-500" />
                            </a>
                        </li>
                    @endforeach
                </ul>

                @if ($seoService)
                    <a href="{{ $seoService->url() }}" class="group card card-sun card-hover flex flex-col p-6 sm:p-8" data-reveal style="--d: 100ms" data-spotlight>
                        <div class="flex items-center justify-between gap-3">
                            <span class="icon-badge"><x-icon name="search" class="size-5" /></span>
                            <span class="chip chip-sun">SEO · GEO · AIO</span>
                        </div>
                        <h3 class="mt-5 text-2xl font-black leading-tight sm:text-3xl">Be the answer — on Google <span class="text-sun-500">and</span> in AI.</h3>
                        <p class="mt-3 text-sm leading-relaxed text-ink-300">{{ $seoService->summary }}</p>
                        <dl class="mt-5 grid grid-cols-3 gap-2 sm:gap-3">
                            @foreach ([['SEO', 'Rank on Google and Bing'], ['GEO', 'Get cited by ChatGPT, Gemini & Perplexity'], ['AIO', 'Make AI describe your brand right']] as [$term, $meaning])
                                <div class="rounded-xl border border-white/[0.08] bg-ink-950/40 p-2.5 sm:p-3">
                                    <dt class="text-base font-black text-sun-500 sm:text-lg">{{ $term }}</dt>
                                    <dd class="mt-1 text-[0.68rem] leading-snug text-ink-300 sm:text-xs">{{ $meaning }}</dd>
                                </div>
                            @endforeach
                        </dl>
                        <p class="mt-5 flex items-center gap-2 text-xs font-semibold text-leaf-300"><x-icon name="check" class="size-4" stroke="2.6" /> This website is the live case study — structured data, llms.txt and answer-first FAQs.</p>
                        <span class="link-arrow mt-5">Top SEO, GEO &amp; AIO in the Philippines <x-icon name="arrow-right" /></span>
                    </a>
                @endif
            </div>
        </div>
    </section>

    {{-- ========================================================== GAMES --}}
    <section class="section" aria-labelledby="games-title">
        <div class="container-x">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <x-section-heading id="games-title" eyebrow="Games" lead="My indie studio makes bright, friendly games to play together — starting with a Filipino classic.">
                    I also make <span class="hl-ember">games</span>
                </x-section-heading>
                <a href="{{ route('games') }}" class="link-arrow shrink-0 text-ember-400" data-reveal>About my games <x-icon name="arrow-right" /></a>
            </div>
            <x-brand.dragonscale-card class="mt-7" data-reveal />
        </div>
    </section>

    {{-- ==================================================== AGRICULTURE --}}
    <section class="section section-alt" aria-labelledby="agri-title">
        <div class="container-x">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <x-section-heading id="agri-title" eyebrow="Agriculture" :leaf="true" lead="I farm in Pangasinan. Seeing how farms really run is why I built Anee.io.">
                    I farm. So I built <span class="hl-leaf">Anee.io</span>.
                </x-section-heading>
                <a href="{{ route('agriculture') }}" class="link-arrow shrink-0 text-leaf-400" data-reveal>My farming story <x-icon name="arrow-right" /></a>
            </div>
            <x-brand.anee-card class="mt-7" data-reveal />
        </div>
    </section>

    {{-- ======================================================= WHO (bento) --}}
    <section id="who" class="section" aria-labelledby="who-title">
        <div class="container-x grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-12">
            <div class="card col-span-2 p-6 sm:p-8 lg:col-span-7" data-reveal data-spotlight>
                <p class="eyebrow">Who is John Tugare?</p>
                <h2 id="who-title" class="h-section mt-3">A builder who codes, plays and <span class="hl-bar">farms</span>.</h2>
                <p class="mt-4 text-[0.95rem] leading-relaxed text-ink-300"><strong class="font-extrabold text-white">John Tugare</strong> is a Filipino AI solutions architect, custom AI developer and AI business developer from Pangasinan, Philippines — and an SEO, GEO and AIO specialist, indie game developer and hands-on farmer. He builds custom AI for businesses across Southeast Asia, makes games at <span class="font-semibold text-ember-300">Dragon Scale Games</span>, and built <span class="font-semibold text-leaf-300">Anee.io</span> for Filipino farmers. He has been building for the web since 2013 and drove $6M+ in client results through digital marketing.</p>
                <div class="mt-5 flex flex-wrap gap-3">
                    <a href="{{ route('about') }}" class="btn btn-ghost btn-sm">More about John <x-icon name="arrow-right" /></a>
                    <a href="{{ config('profile.social.linkedin') }}" class="btn btn-ghost btn-sm" target="_blank" rel="noopener me"><x-icon name="linkedin" /> LinkedIn</a>
                </div>
            </div>

            <aside class="card col-span-2 p-6 lg:col-span-5" aria-labelledby="facts-title" data-reveal style="--d: 90ms">
                <h3 id="facts-title" class="text-[0.7rem] font-extrabold uppercase tracking-[0.2em] text-sun-500">Quick facts</h3>
                <dl class="mt-3 divide-y divide-white/[0.06]">
                    @foreach ($facts as [$term, $value])
                        <div class="grid grid-cols-[6.5rem_1fr] gap-3 py-2 text-[0.85rem] sm:grid-cols-[7.5rem_1fr]">
                            <dt class="font-bold text-ink-400">{{ $term }}</dt>
                            <dd class="font-semibold text-white">{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>
            </aside>

            @php($statColors = ['', 'stat-value-leaf', 'stat-value-ember', 'stat-value-leaf'])
            @foreach ($profile['stats'] as $stat)
                <div class="card p-4 sm:p-5 lg:col-span-3" data-reveal style="--d: {{ $loop->index * 70 }}ms">
                    <p class="stat-value {{ $statColors[$loop->index] ?? '' }}"><span>{{ $stat['prefix'] }}</span><span data-count="{{ $stat['value'] }}">{{ $stat['value'] }}</span><span>{{ $stat['suffix'] }}</span></p>
                    <p class="mt-2 text-sm font-extrabold text-white">{{ $stat['label'] }}</p>
                    <p class="mt-1 hidden text-xs leading-relaxed text-ink-400 sm:block">{{ $stat['note'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- =========================================================== WORK --}}
    <section class="section section-alt" aria-labelledby="work-title">
        <div class="container-x">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <x-section-heading id="work-title" eyebrow="Selected work" lead="An AI farm app, a 3D game, AI platforms and the growth systems behind $6M+ in client results.">
                    Built, shipped and <span class="hl-bar">field-tested</span>
                </x-section-heading>
                <a href="{{ route('work.index') }}" class="link-arrow shrink-0" data-reveal>All case studies <x-icon name="arrow-right" /></a>
            </div>
            <div class="mt-7 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($projects as $project)
                    <x-project-card :project="$project" :index="$loop->index" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===================================================== FAQ + READ --}}
    <section class="section" aria-labelledby="faq-title">
        <div class="container-x grid gap-8 lg:grid-cols-[0.75fr_1.25fr] lg:gap-12">
            <div class="lg:sticky lg:top-24 lg:self-start">
                <x-section-heading id="faq-title" eyebrow="FAQ" lead="Direct answers about John Tugare — AI, SEO/GEO/AIO, games and farming.">
                    Questions, <span class="hl-bar">answered</span>
                </x-section-heading>
                @if ($posts->isNotEmpty())
                    <div class="mt-6 max-sm:hidden" data-reveal style="--d: 160ms">
                        <p class="text-[0.68rem] font-extrabold uppercase tracking-[0.2em] text-ink-400">Latest insights</p>
                        <ul class="mt-3 space-y-2">
                            @foreach ($posts as $post)
                                <li><a href="{{ $post->url() }}" class="group flex gap-2 text-sm font-semibold text-ink-200 transition-colors hover:text-sun-500"><x-icon name="arrow-right" class="mt-0.5 size-4 shrink-0 text-leaf-400 transition-transform group-hover:translate-x-1" /> {{ $post->title }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <div class="mt-6 flex flex-wrap gap-3" data-reveal style="--d: 200ms">
                    <a href="{{ route('contact') }}" class="btn btn-primary btn-sm">Ask me directly <x-icon name="arrow-up-right" /></a>
                    <a href="{{ route('faq') }}" class="btn btn-ghost btn-sm">All FAQs</a>
                </div>
            </div>
            <x-faq-list :faqs="$faqs" />
        </div>
    </section>

    <x-cta-band title="Let’s build something — AI, a game or farm tech" lead="Custom AI for your business, getting found on Google and in AI answers, or technology for agriculture — tell me what you’re working on and I’ll show you the fastest path to results." />
</x-layouts.app>
