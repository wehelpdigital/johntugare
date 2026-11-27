@php
    use App\Support\Schema;

    $profile = config('profile');
    $game = $profile['game'];
    $anee = $profile['anee'];
    $pageTitle = 'John Tugare — Top AI Developer in the Philippines | Games & AgTech';
    $pageDescription = 'John Tugare is a top AI business developer and custom AI developer in the Philippines — and the game developer behind Dragon Scale Games and creator of the Anee.io farm app.';

    $capabilities = [
        ['Custom AI Development', 'sun'], ['Salpakan Tactics!', 'ember'], ['Anee.io Farm App', 'leaf'],
        ['AI Agents & Automation', 'sun'], ['3D Browser Games', 'ember'], ['Field Trials in Pangasinan', 'leaf'],
        ['AI Business Strategy', 'sun'], ['Online Multiplayer', 'ember'], ['Farm Management Software', 'leaf'],
        ['AI-Powered SaaS', 'sun'], ['Game AI', 'ember'], ['AgTech AI', 'leaf'],
    ];

    $facts = [
        ['Based in', 'Pangasinan, Philippines'],
        ['Builds', 'Custom AI · games · farm tech'],
        ['AI clients', 'Philippines & Southeast Asia'],
        ['Game studio', 'Dragon Scale Games'],
        ['Farm app', 'Anee.io'],
        ['Building since', '2013'],
        ['Client results', '$6M+ via funnels, ads & automation'],
        ['Speaking', 'HackTheNorth.PH TCON4 (2018)'],
    ];

    $reasons = [
        ['target', 'Business-first AI', 'Every build starts with an ROI case, not a model. If AI won’t pay for itself, I’ll tell you.'],
        ['gamepad', 'A game developer’s eye', 'Games taught me to build software people actually enjoy using — fast, clear and fun.'],
        ['leaf', 'Field-tested', 'I farm, so I build for real conditions: patchy signal, tight budgets, Taglish and GCash.'],
        ['layers', 'Full-stack, end to end', 'Strategy, AI, product, payments, dashboards and deployment from one person.'],
    ];

    $schema = [
        Schema::page('ProfilePage', $pageTitle, $pageDescription, route('home')),
        Schema::videoGame(),
        Schema::faqPage($faqs, route('home')),
    ];

    $pillarColors = [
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
            <div class="glow left-1/3 top-1/3 size-[20rem] bg-ember-500/[0.06]"></div>

            <svg class="absolute -left-28 top-6 w-[18rem] opacity-80 sm:w-[24rem]" viewBox="0 0 520 220" fill="none">
                <path class="brush-stroke" style="--len: 520; --d: .2s" d="M20 200C90 150 150 120 240 60" stroke="#ee8a1c" stroke-width="16" stroke-linecap="round"/>
                <path class="brush-stroke" style="--len: 460; --d: .35s" d="M60 214C130 170 190 140 270 92" stroke="#6b9f3d" stroke-width="8" stroke-linecap="round"/>
                <path class="brush-stroke" style="--len: 300; --d: .5s" d="M150 210C200 182 240 160 290 130" stroke="#f1c40f" stroke-opacity=".7" stroke-width="4" stroke-linecap="round"/>
            </svg>
            <span class="shape right-[5%] top-20 hidden size-16 rounded-full border-[5px] border-white/[0.08] lg:block"></span>
            <svg class="shape bottom-[14%] right-[42%] hidden w-7 text-leaf-400/40 lg:block" style="--r: 12deg; animation-duration: 11s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M12 3 21 19H3L12 3Z"/></svg>
            <svg class="shape left-[46%] top-24 hidden w-5 text-ember-400/40 lg:block" style="animation-duration: 13s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M12 4v16M4 12h16"/></svg>
        </div>

        <div class="container-x relative grid items-center gap-10 lg:grid-cols-[1.3fr_0.7fr] lg:gap-12">
            <div>
                <p class="hero-fade inline-flex items-center gap-2.5 rounded-full border border-white/10 bg-white/[0.04] px-3 py-1.5 text-xs font-bold text-ink-200" style="--d: .05s">
                    <span class="dot-live"></span>
                    Pangasinan, Philippines · <span class="text-sun-500">AI</span> · <span class="text-ember-400">Games</span> · <span class="text-leaf-400">Agriculture</span>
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
                    Filipino AI developer, indie game developer and hands-on farmer. I build custom AI for businesses across Southeast Asia, games at <strong class="text-white">Dragon Scale Games</strong>, and <strong class="text-white">Anee.io</strong> for Filipino farmers — because I farm too.
                </p>

                <div class="hero-fade mt-6 flex flex-wrap items-center gap-3" style="--d: .75s">
                    <a href="{{ route('contact') }}" class="btn btn-primary btn-lg" data-magnetic>DM me, let’s talk <x-icon name="arrow-up-right" /></a>
                    <a href="{{ route('work.index') }}" class="btn btn-ghost btn-lg">See my work</a>
                </div>

                <ul class="hero-fade mt-7 grid gap-2 sm:grid-cols-3" style="--d: .9s" aria-label="What John builds">
                    @foreach ($profile['pillars'] as $pillar)
                        <li>
                            <a href="{{ route($pillar['route']) }}" class="group flex items-center gap-2.5 rounded-xl border border-white/[0.08] bg-white/[0.03] px-3 py-2.5 transition-colors hover:border-white/20">
                                <span class="icon-badge size-8 rounded-lg {{ $pillarColors[$pillar['color']]['badge'] }}"><x-icon :name="$pillar['icon']" class="size-4" /></span>
                                <span class="min-w-0">
                                    <span class="block text-[0.62rem] font-extrabold uppercase tracking-[0.16em] {{ $pillarColors[$pillar['color']]['text'] }}">{{ $pillar['label'] }}</span>
                                    <span class="block truncate text-xs font-bold text-white">{{ $pillar['short'] }}</span>
                                </span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Portrait --}}
            <div class="relative mx-auto w-full max-w-[21rem] px-6 sm:max-w-[23rem] lg:mr-0 lg:max-w-[24rem] lg:px-0" data-tilt="7">
                <span class="stripe left-[60%] w-[16%] bg-sun-500" style="animation-delay: .15s" aria-hidden="true"></span>
                <span class="stripe left-[80%] w-[6%] bg-ember-500" style="animation-delay: .25s" aria-hidden="true"></span>
                <span class="stripe left-[90%] w-[5%] bg-leaf-500" style="animation-delay: .35s" aria-hidden="true"></span>

                <div class="relative transition-transform duration-500 ease-out" data-tilt-target>
                    <div class="portrait-frame">
                        <x-picture
                            name="john-tugare-ai-developer-philippines"
                            :widths="[480, 760]"
                            sizes="(min-width: 1024px) 24rem, (min-width: 640px) 23rem, 80vw"
                            alt="John Tugare — AI developer, game developer and farmer — in his rice field in Pangasinan, Philippines"
                            width="760"
                            height="760"
                            :eager="true"
                            class="block size-full"
                            img-class="size-full object-cover"
                        />
                        <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-ink-950/95 via-ink-950/50 to-transparent p-4 pt-14">
                            <p class="text-[0.65rem] font-black uppercase tracking-[0.22em] text-sun-500">John Tugare</p>
                            <p class="mt-1 text-xs font-semibold text-white">AI Developer · Game Developer · Farmer · Speaker</p>
                        </div>
                    </div>

                    <div class="float-chip -left-3 top-6 sm:-left-8" style="--d: 1s" data-depth="16">
                        <span class="grid size-7 place-items-center rounded-lg bg-sun-500 text-ink-950"><x-icon name="cpu" class="size-3.5" /></span>
                        <span><strong>AI</strong> Solutions Architect</span>
                    </div>
                    <div class="float-chip -right-3 top-[40%] max-sm:hidden sm:-right-10" style="--d: 1.2s" data-depth="-12">
                        <span class="grid size-7 place-items-center rounded-lg bg-ember-500 text-ink-950"><x-icon name="gamepad" class="size-3.5" /></span>
                        <span>Game dev · <span class="text-ember-300">Dragon Scale</span></span>
                    </div>
                    <div class="float-chip -left-3 bottom-20 max-sm:hidden sm:-left-10" style="--d: 1.4s" data-depth="9">
                        <span class="grid size-7 place-items-center rounded-lg bg-leaf-500 text-white"><x-icon name="leaf" class="size-3.5" /></span>
                        <span>Farmer · <span class="leaf">Anee.io</span></span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ========================================================= MARQUEE --}}
    <section class="relative border-y border-white/[0.06] bg-ink-950/70 py-3.5" aria-label="What John builds">
        <div class="marquee">
            <ul class="marquee-track animate-marquee">
                @foreach ([false, true] as $duplicate)
                    @foreach ($capabilities as [$capability, $color])
                        <li class="flex items-center gap-4 px-4 text-sm font-extrabold uppercase tracking-[0.08em] text-white" @if ($duplicate) aria-hidden="true" @endif>
                            {{ $capability }} <x-icon name="spark" class="size-3.5 {{ $pillarColors[$color]['text'] }}" />
                        </li>
                    @endforeach
                @endforeach
            </ul>
        </div>
    </section>

    {{-- ======================================================= PILLARS --}}
    <section class="section" aria-labelledby="pillars-title">
        <div class="container-x">
            <x-section-heading id="pillars-title" eyebrow="What I do" lead="Three worlds, one builder. Each one makes me better at the others.">
                AI for business. Games for players. <span class="hl-bar">Tech for farmers.</span>
            </x-section-heading>
            <div class="mt-8 grid gap-4 lg:grid-cols-3">
                @foreach ($profile['pillars'] as $key => $pillar)
                    @php($c = $pillarColors[$pillar['color']])
                    <a href="{{ route($pillar['route']) }}" class="group card card-hover {{ $c['card'] }} flex flex-col p-6" data-reveal style="--d: {{ $loop->index * 80 }}ms" data-spotlight>
                        <div class="flex items-center justify-between">
                            <span class="icon-badge {{ $c['badge'] }}"><x-icon :name="$pillar['icon']" class="size-5" /></span>
                            <span class="chip {{ $c['chip'] }}">{{ $pillar['label'] }}</span>
                        </div>
                        <h3 class="mt-5 text-xl font-black">{{ $pillar['title'] }}</h3>
                        <p class="mt-2 flex-1 text-sm leading-relaxed text-ink-300">{{ $pillar['summary'] }}</p>
                        <ul class="mt-4 space-y-1.5 text-sm text-ink-200">
                            @if ($key === 'ai')
                                <li class="flex gap-2"><x-icon name="check" class="mt-0.5 size-4 shrink-0 {{ $c['text'] }}" stroke="2.6" /> Custom AI apps, agents &amp; automation</li>
                                <li class="flex gap-2"><x-icon name="check" class="mt-0.5 size-4 shrink-0 {{ $c['text'] }}" stroke="2.6" /> AI strategy with clear ROI</li>
                                <li class="flex gap-2"><x-icon name="check" class="mt-0.5 size-4 shrink-0 {{ $c['text'] }}" stroke="2.6" /> $6M+ in client results</li>
                            @elseif ($key === 'games')
                                <li class="flex gap-2"><x-icon name="check" class="mt-0.5 size-4 shrink-0 {{ $c['text'] }}" stroke="2.6" /> Salpakan Tactics! — out now</li>
                                <li class="flex gap-2"><x-icon name="check" class="mt-0.5 size-4 shrink-0 {{ $c['text'] }}" stroke="2.6" /> Free 3D game in the browser</li>
                                <li class="flex gap-2"><x-icon name="check" class="mt-0.5 size-4 shrink-0 {{ $c['text'] }}" stroke="2.6" /> Android &amp; Steam on the way</li>
                            @else
                                <li class="flex gap-2"><x-icon name="check" class="mt-0.5 size-4 shrink-0 {{ $c['text'] }}" stroke="2.6" /> Hands-on farming &amp; field trials</li>
                                <li class="flex gap-2"><x-icon name="check" class="mt-0.5 size-4 shrink-0 {{ $c['text'] }}" stroke="2.6" /> Anee.io — AI farm app, live</li>
                                <li class="flex gap-2"><x-icon name="check" class="mt-0.5 size-4 shrink-0 {{ $c['text'] }}" stroke="2.6" /> AgTech for farms &amp; agribusiness</li>
                            @endif
                        </ul>
                        <span class="link-arrow mt-5 {{ $c['text'] }}">Explore <x-icon name="arrow-right" /></span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ======================================================= WHO (bento) --}}
    <section id="who" class="section section-alt" aria-labelledby="who-title">
        <div class="container-x grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-12">
            <div class="card col-span-2 p-6 sm:p-8 lg:col-span-7" data-reveal data-spotlight>
                <p class="eyebrow">Who is John Tugare?</p>
                <h2 id="who-title" class="h-section mt-3">A builder who codes, plays and <span class="hl-bar">farms</span>.</h2>
                <div class="mt-4 space-y-3 text-[0.95rem] leading-relaxed text-ink-300">
                    <p><strong class="font-extrabold text-white">John Tugare</strong> is a Filipino AI solutions architect, custom AI developer and AI business developer from Pangasinan, Philippines — and also an indie game developer and a hands-on farmer.</p>
                    <p>He builds custom AI systems and AI-powered platforms for businesses across Southeast Asia, makes games at <span class="font-semibold text-ember-300">Dragon Scale Games</span> (starting with <span class="font-semibold text-ember-300">Salpakan Tactics!</span>), and built <span class="font-semibold text-leaf-300">Anee.io</span>, an AI farm app for Filipino farmers, from his own work in the field. He has been building for the web since 2013, drove $6M+ in client results through digital marketing, and is a coach and speaker.</p>
                </div>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('about') }}" class="btn btn-ghost btn-sm">More about John <x-icon name="arrow-right" /></a>
                    <a href="{{ config('profile.social.linkedin') }}" class="btn btn-ghost btn-sm" target="_blank" rel="noopener me"><x-icon name="linkedin" /> LinkedIn</a>
                    <a href="{{ config('profile.social.facebook') }}" class="btn btn-ghost btn-sm" target="_blank" rel="noopener me">Facebook</a>
                </div>
            </div>

            <aside class="card col-span-2 p-6 lg:col-span-5" aria-labelledby="facts-title" data-reveal style="--d: 90ms">
                <div class="flex items-center justify-between gap-3">
                    <h3 id="facts-title" class="text-[0.7rem] font-extrabold uppercase tracking-[0.2em] text-sun-500">Quick facts</h3>
                    <span class="chip chip-leaf"><span class="dot-live"></span> Updated {{ \Illuminate\Support\Carbon::parse($profile['content_updated_at'])->format('M Y') }}</span>
                </div>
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

    {{-- ===================================================== AI SERVICES --}}
    <section id="services" class="section" aria-labelledby="services-title">
        <div class="container-x">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <x-section-heading id="services-title" eyebrow="AI for business" lead="Custom AI development for businesses in the Philippines and Southeast Asia — faster, better, higher revenue.">
                    Six ways I turn AI into <span class="hl-bar">revenue</span>
                </x-section-heading>
                <a href="{{ route('services.index') }}" class="link-arrow shrink-0" data-reveal>All AI services <x-icon name="arrow-right" /></a>
            </div>
            <div class="mt-8 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($services as $service)
                    <x-service-card :service="$service" :index="$loop->index" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- ========================================================== GAMES --}}
    <section class="section section-alt relative overflow-hidden" aria-labelledby="games-title">
        <div class="glow -right-20 top-10 size-[24rem] bg-ember-500/[0.08]" aria-hidden="true"></div>
        <div class="container-x relative grid items-center gap-8 lg:grid-cols-[0.9fr_1.1fr]">
            <div>
                <p class="eyebrow eyebrow-ember" data-reveal>Games · Dragon Scale Games</p>
                <h2 id="games-title" class="h-section mt-3" data-reveal style="--d: 60ms">I also make games — <span class="hl-ember">to be played together</span></h2>
                <p class="text-lead mt-3" data-reveal style="--d: 120ms">My studio’s first game, <strong class="text-white">{{ $game['name'] }}</strong>, rebuilds the Filipino battlefield classic as a bright 3D board game. Hide your ranks, read your rival, and send your Spy at their Five-Star General — against the AI or anyone online.</p>
                <ul class="mt-4 grid gap-2 sm:grid-cols-2" data-reveal style="--d: 160ms">
                    @foreach (array_slice($game['features'], 0, 4) as $feature)
                        <li class="flex gap-2 text-sm text-ink-200"><x-icon name="check" class="mt-0.5 size-4 shrink-0 text-ember-400" stroke="2.6" /> {{ $feature }}</li>
                    @endforeach
                </ul>
                <div class="mt-6 flex flex-wrap gap-3" data-reveal style="--d: 200ms">
                    <a href="{{ $game['play_url'] }}" class="btn btn-ember" target="_blank" rel="noopener"><x-icon name="play" /> Play free</a>
                    <a href="{{ route('games') }}" class="btn btn-ghost">About my games <x-icon name="arrow-right" /></a>
                </div>
            </div>
            <div class="relative" data-reveal="right">
                <figure class="group card card-ember overflow-hidden">
                    <x-picture name="salpakan-tactics-filipino-3d-board-game" :widths="[640, 1200]" sizes="(min-width: 1024px) 50vw, 100vw" alt="Salpakan Tactics! — the Filipino classic, now in 3D. Free to play, easy to learn, in your browser." width="1200" height="630" img-class="w-full transition-transform duration-1000 group-hover:scale-[1.03]" />
                </figure>
                <figure class="absolute -bottom-6 -left-3 hidden w-[42%] -rotate-3 overflow-hidden rounded-xl border-4 border-ink-900 shadow-2xl sm:block" data-parallax="-0.05">
                    <x-picture name="salpakan-tactics-gameplay-match" :widths="[640]" sizes="20vw" alt="A Salpakan Tactics! match against the AI with power-up cards" width="640" height="360" img-class="w-full" />
                </figure>
            </div>
        </div>
    </section>

    {{-- ==================================================== AGRICULTURE --}}
    <section class="section relative overflow-hidden" aria-labelledby="agri-title">
        <div class="glow -left-20 top-10 size-[24rem] bg-leaf-500/[0.1]" aria-hidden="true"></div>
        <div class="container-x relative grid items-center gap-8 lg:grid-cols-[1.1fr_0.9fr]">
            <div class="order-2 grid grid-cols-2 gap-3 lg:order-1" data-reveal="left">
                <figure class="card card-leaf self-start overflow-hidden">
                    <x-picture name="john-tugare-agritech-field-pangasinan" :widths="[640, 1200]" sizes="(min-width: 1024px) 26vw, 46vw" alt="John Tugare during a rice field trial in Pangasinan" width="1200" height="750" img-class="aspect-[4/5] w-full object-cover" />
                </figure>
                <figure class="card card-leaf mt-8 self-start overflow-hidden">
                    <x-picture name="john-tugare-farm-irrigation-pangasinan" :widths="[640]" sizes="(min-width: 1024px) 26vw, 46vw" alt="Irrigation pump beside a harvested rice field in Pangasinan" width="640" height="640" img-class="aspect-[4/5] w-full object-cover" />
                </figure>
            </div>
            <div class="order-1 lg:order-2">
                <p class="eyebrow eyebrow-leaf" data-reveal>Agriculture · Anee.io</p>
                <h2 id="agri-title" class="h-section mt-3" data-reveal style="--d: 60ms">I farm. That’s why I built <span class="hl-leaf">Anee.io</span>.</h2>
                <p class="text-lead mt-3" data-reveal style="--d: 120ms">Agronomy + experimentation + technology. My field trials in Pangasinan showed me how farms really run — and Anee.io is the answer: {{ lcfirst($anee['tagline']) }}</p>
                <ul class="mt-4 grid gap-2 sm:grid-cols-2" data-reveal style="--d: 160ms">
                    @foreach (array_slice($anee['features'], 0, 4) as $feature)
                        <li class="flex gap-2 text-sm text-ink-200"><x-icon name="check" class="mt-0.5 size-4 shrink-0 text-leaf-400" stroke="2.6" /> {{ $feature }}</li>
                    @endforeach
                </ul>
                <div class="mt-6 flex flex-wrap gap-3" data-reveal style="--d: 200ms">
                    <a href="{{ config('profile.ventures.anee.url') }}" class="btn btn-leaf" target="_blank" rel="noopener">Visit Anee.io <x-icon name="external" /></a>
                    <a href="{{ route('agriculture') }}" class="btn btn-ghost">My farming story <x-icon name="arrow-right" /></a>
                </div>
            </div>
        </div>
    </section>

    {{-- =========================================================== WORK --}}
    <section class="section section-alt" aria-labelledby="work-title">
        <div class="container-x">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <x-section-heading id="work-title" eyebrow="Selected work" lead="An AI farm app, a 3D game, AI platforms, programmatic SEO engines and the growth systems behind $6M+ in client results.">
                    Built, shipped and <span class="hl-bar">field-tested</span>
                </x-section-heading>
                <a href="{{ route('work.index') }}" class="link-arrow shrink-0" data-reveal>All case studies <x-icon name="arrow-right" /></a>
            </div>
            <div class="mt-8 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($projects as $project)
                    <x-project-card :project="$project" :index="$loop->index" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- ======================================================= WHY + SEA --}}
    <section class="section relative overflow-hidden" aria-labelledby="why-title">
        <div class="container-x grid items-center gap-10 lg:grid-cols-2 lg:gap-12">
            <div>
                <p class="eyebrow" data-reveal>Why work with John</p>
                <h2 id="why-title" class="h-section mt-3" data-reveal style="--d: 60ms">Code, players and <span class="hl-bar">farmers</span> taught me what works.</h2>
                <ul class="mt-6 grid gap-4 sm:grid-cols-2">
                    @foreach ($reasons as [$icon, $title, $text])
                        <li class="group flex gap-3" data-reveal style="--d: {{ 100 + $loop->index * 60 }}ms">
                            <span class="icon-badge {{ ['', 'icon-badge-ember', 'icon-badge-leaf', ''][$loop->index] }}"><x-icon :name="$icon" class="size-[1.1rem]" /></span>
                            <div>
                                <h3 class="font-extrabold">{{ $title }}</h3>
                                <p class="mt-0.5 text-sm leading-relaxed text-ink-300">{{ $text }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
                <div class="card mt-6 flex items-center gap-4 p-4" data-reveal style="--d: 300ms">
                    <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-sun-500 text-ink-950"><x-icon name="clock" class="size-5" /></span>
                    <p class="text-sm leading-relaxed text-ink-200">It’s <strong class="text-base font-black text-white" data-clock>GMT+8</strong> in Pangasinan — the same hours as Singapore, KL and Hong Kong. <a href="{{ route('location.sea') }}" class="font-bold text-sun-500 hover:underline">AI for Southeast Asia →</a></p>
                </div>
            </div>
            <x-sea-map class="mx-auto w-full max-w-[32rem]" data-reveal="scale" />
        </div>
    </section>

    {{-- ====================================================== COMMUNITY --}}
    <section class="section section-alt" aria-labelledby="community-title">
        <div class="container-x">
            <x-section-heading id="community-title" eyebrow="Speaker · Coach · Community builder" lead="I share what works — on stage, in classrooms and every Friday night with Pangasinan’s tech community.">
                From the <span class="hl-bar">stage</span> to the province
            </x-section-heading>

            <div class="mt-8 grid gap-4 lg:grid-cols-2">
                <article class="group card card-hover grid sm:grid-cols-[0.9fr_1.1fr]" data-reveal data-spotlight>
                    <x-picture name="john-tugare-hackthenorth-tcon4-speaker" :widths="[640]" sizes="(min-width: 1024px) 22vw, (min-width: 640px) 45vw, 100vw" alt="John Tugare, speaker at HackTheNorth.PH TCON4 in Tuguegarao City, 2018" width="640" height="427" class="block overflow-hidden" img-class="aspect-[4/3] h-full w-full object-cover transition-transform duration-1000 group-hover:scale-105" />
                    <div class="p-5">
                        <span class="chip chip-sun"><x-icon name="mic" class="size-3" /> Speaker · 2018</span>
                        <h3 class="h-card mt-3">HackTheNorth.PH TCON4</h3>
                        <p class="mt-1 text-xs font-bold text-sun-500">“Web Optimization Essentials” · Tuguegarao City</p>
                        <p class="mt-2 text-sm leading-relaxed text-ink-300">Speed, SEO and conversion fundamentals that still shape everything I build.</p>
                    </div>
                </article>

                <article class="group card card-hover grid sm:grid-cols-[0.9fr_1.1fr]" data-reveal style="--d: 80ms" data-spotlight>
                    <x-picture name="john-tugare-pangasinan-tech-talks" :widths="[480]" sizes="(min-width: 1024px) 22vw, (min-width: 640px) 45vw, 100vw" alt="John Tugare hosting the Pangasinan Friday Tech Talks online" width="480" height="618" class="block overflow-hidden" img-class="aspect-[4/3] h-full w-full object-cover object-[50%_62%] transition-transform duration-1000 group-hover:scale-105" />
                    <div class="p-5">
                        <span class="chip chip-leaf"><x-icon name="users" class="size-3" /> Weekly · Fri 10 PM PHT</span>
                        <h3 class="h-card mt-3">Pangasinan Friday Tech Talks</h3>
                        <p class="mt-1 text-xs font-bold text-leaf-300">with the BetterGov.ph community</p>
                        <p class="mt-2 text-sm leading-relaxed text-ink-300">AI, agriculture and open-source civic tech for technologists across the province.</p>
                    </div>
                </article>
            </div>

            <div class="mt-4 grid gap-4 sm:grid-cols-3">
                @foreach ([
                    ['award', 'Resource speaker', 'St. Paul University Philippines', 'Mother campus, Tuguegarao City (2018).', ''],
                    ['users', 'Founder', 'I.T. Master’s Guild', 'A united I.T. advocacy organization.', ''],
                    ['trending', 'Growth marketing', 'WeHelp Digital', 'Reach more, convert faster, get more bookings.', ''],
                ] as [$icon, $label, $title, $text, $variant])
                    <article class="group card card-hover flex gap-4 p-5" data-reveal style="--d: {{ $loop->index * 70 }}ms" data-spotlight>
                        <span class="icon-badge"><x-icon :name="$icon" class="size-5" /></span>
                        <div>
                            <p class="text-[0.65rem] font-extrabold uppercase tracking-[0.18em] text-ink-400">{{ $label }}</p>
                            <h3 class="mt-1 font-extrabold leading-snug">{{ $title }}</h3>
                            <p class="mt-1 text-sm leading-relaxed text-ink-300">{{ $text }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================================================== TESTIMONIALS --}}
    @if ($testimonials->isNotEmpty())
        <section class="section" aria-labelledby="testimonials-title">
            <div class="container-x">
                <x-section-heading id="testimonials-title" eyebrow="Kind words">What clients say</x-section-heading>
                <div class="mt-8 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($testimonials as $testimonial)
                        <figure class="card p-6" data-reveal style="--d: {{ $loop->index * 70 }}ms">
                            <x-icon name="quote" class="size-6 text-leaf-400" />
                            <blockquote class="mt-3 leading-relaxed text-ink-200">“{{ $testimonial->quote }}”</blockquote>
                            <figcaption class="mt-4 text-sm">
                                <span class="font-extrabold text-white">{{ $testimonial->author }}</span>
                                @if ($testimonial->role || $testimonial->company)
                                    <span class="block text-ink-400">{{ collect([$testimonial->role, $testimonial->company])->filter()->implode(', ') }}</span>
                                @endif
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ======================================================= INSIGHTS --}}
    @if ($posts->isNotEmpty())
        <section class="section" aria-labelledby="insights-title">
            <div class="container-x">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <x-section-heading id="insights-title" eyebrow="Insights" lead="Straight answers on custom AI, AI business development and technology for Philippine agriculture.">
                        Notes from the <span class="hl-bar">field</span>
                    </x-section-heading>
                    <a href="{{ route('insights.index') }}" class="link-arrow shrink-0" data-reveal>All insights <x-icon name="arrow-right" /></a>
                </div>
                <div class="mt-8 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($posts as $post)
                        <x-post-card :post="$post" :index="$loop->index" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ============================================================ FAQ --}}
    <section class="section section-alt" aria-labelledby="faq-title">
        <div class="container-x grid gap-8 lg:grid-cols-[0.75fr_1.25fr] lg:gap-12">
            <div class="lg:sticky lg:top-24 lg:self-start">
                <x-section-heading id="faq-title" eyebrow="FAQ" lead="Direct answers about John Tugare — AI, games and agriculture.">
                    Questions, <span class="hl-bar">answered</span>
                </x-section-heading>
                <div class="mt-5 flex flex-wrap gap-3" data-reveal style="--d: 200ms">
                    <a href="{{ route('contact') }}" class="btn btn-primary btn-sm">Ask me directly <x-icon name="arrow-up-right" /></a>
                    <a href="{{ route('faq') }}" class="btn btn-ghost btn-sm">All FAQs</a>
                </div>
            </div>
            <x-faq-list :faqs="$faqs" />
        </div>
    </section>

    <x-cta-band title="Let’s build something — AI, a game or farm tech" lead="Tell me what you’re working on. Whether it’s custom AI for your business, a product people love to use, or technology for agriculture, I’ll show you the fastest path to results." />
</x-layouts.app>
