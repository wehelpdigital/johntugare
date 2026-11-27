@php
    use App\Support\Schema;

    $profile = config('profile');
    $pageTitle = 'John Tugare — Top AI Business Developer & Custom AI Developer in the Philippines';
    $pageDescription = 'John Tugare is a top AI business developer and custom AI developer in the Philippines, building AI agents, automation and AI platforms for businesses across Southeast Asia.';

    $capabilities = ['Custom AI Development', 'AI Agents', 'LLM Integration', 'RAG Knowledge Bases', 'Workflow Automation', 'AI Chatbots', 'AI Strategy & ROI', 'AI-Powered SaaS', 'AgTech AI', 'SEO & GEO', 'Funnels & Meta Ads', 'Laravel · React · Python'];

    $facts = [
        ['Based in', 'Pangasinan, Philippines'],
        ['Serves', 'Philippines & Southeast Asia'],
        ['Focus', 'Custom AI · AI business development'],
        ['Building since', '2013'],
        ['Client results', '$6M+ via funnels, ads & automation'],
        ['Certified', 'Google Partner · DigitalMarketer · Meta Ads'],
        ['Speaking', 'HackTheNorth.PH TCON4 (2018)'],
        ['Education', 'Pangasinan State University'],
    ];

    $steps = [
        ['search', 'Discover', 'Map workflows, data and goals; find where AI saves the most hours or makes the most money.'],
        ['pencil', 'Design', 'Architecture, model choice and a conservative ROI case before any big spend.'],
        ['code', 'Build', 'A working pilot in the first sprint, then a secure, monitored production system.'],
        ['rocket', 'Scale', 'Train your team, track results on a dashboard, expand to the next workflow.'],
    ];

    $reasons = [
        ['target', 'Business-first AI', 'Every build starts with an ROI case, not a model. If AI won’t pay for itself, I’ll tell you.'],
        ['layers', 'Full-stack, end to end', 'The AI plus product, payments, dashboards, integrations and deployment.'],
        ['trending', 'Marketing DNA', '13+ years shipping for the web and $6M+ in results from funnels, ads and automation.'],
        ['globe', 'Built for Southeast Asia', 'GMT+8, English & Filipino, mobile-first users and local payments like GCash.'],
        ['leaf', 'Field-tested', 'From Pangasinan rice fields to SaaS dashboards — technology real people use.'],
    ];

    $schema = [
        Schema::page('ProfilePage', $pageTitle, $pageDescription, route('home')),
        Schema::faqPage($faqs, route('home')),
    ];
@endphp

<x-layouts.app :title="$pageTitle" :description="$pageDescription" type="profile" :schema="$schema">

    {{-- ============================================================ HERO --}}
    <section class="relative isolate overflow-hidden pb-12 pt-24 sm:pt-28 lg:pb-16 lg:pt-32" aria-labelledby="hero-title">
        <div class="absolute inset-0 -z-10" aria-hidden="true">
            <canvas class="hero-canvas" data-neural></canvas>
            <div class="glow -right-24 -top-10 size-[30rem] bg-sun-500/[0.08]"></div>
            <div class="glow -left-40 bottom-0 size-[28rem] bg-leaf-500/[0.12]"></div>

            <svg class="absolute -left-28 top-6 w-[18rem] opacity-80 sm:w-[24rem]" viewBox="0 0 520 220" fill="none">
                <path class="brush-stroke" style="--len: 520; --d: .2s" d="M20 200C90 150 150 120 240 60" stroke="#ee8a1c" stroke-width="16" stroke-linecap="round"/>
                <path class="brush-stroke" style="--len: 460; --d: .35s" d="M60 214C130 170 190 140 270 92" stroke="#6b9f3d" stroke-width="8" stroke-linecap="round"/>
                <path class="brush-stroke" style="--len: 300; --d: .5s" d="M150 210C200 182 240 160 290 130" stroke="#f1c40f" stroke-opacity=".7" stroke-width="4" stroke-linecap="round"/>
            </svg>
            <span class="shape right-[5%] top-20 hidden size-16 rounded-full border-[5px] border-white/[0.08] lg:block"></span>
            <svg class="shape bottom-[14%] right-[42%] hidden w-7 text-leaf-400/40 lg:block" style="--r: 12deg; animation-duration: 11s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M12 3 21 19H3L12 3Z"/></svg>
            <svg class="shape left-[46%] top-24 hidden w-5 text-white/25 lg:block" style="animation-duration: 13s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M12 4v16M4 12h16"/></svg>

            <svg class="absolute bottom-4 left-0 hidden w-[48vw] max-w-[640px] lg:block" viewBox="0 0 720 260" fill="none" data-smil>
                <path id="plane-route" class="plane-path" d="M-10 250C140 245 250 170 380 140S600 70 730 18" stroke="#fff" stroke-opacity=".22" stroke-width="2" stroke-linecap="round"/>
                <g>
                    <path d="M-13 -9 15 0-13 9-7 0Z" fill="#f1c40f"/>
                    <path d="M-7 0 15 0-13 9Z" fill="#6b9f3d"/>
                    <animateMotion dur="9s" repeatCount="indefinite" rotate="auto" keyPoints="0;1" keyTimes="0;1" calcMode="spline" keySplines=".6 0 .4 1">
                        <mpath href="#plane-route"/>
                    </animateMotion>
                </g>
            </svg>
        </div>

        <div class="container-x relative grid items-center gap-10 lg:grid-cols-[1.3fr_0.7fr] lg:gap-12">
            <div>
                <p class="hero-fade inline-flex items-center gap-2.5 rounded-full border border-leaf-400/25 bg-leaf-500/10 px-3 py-1.5 text-xs font-bold text-leaf-200" style="--d: .05s">
                    <span class="dot-live"></span>
                    Building custom AI for businesses across Southeast Asia
                </p>

                <h1 id="hero-title" class="mt-5">
                    <span class="hero-fade block text-[0.68rem] font-extrabold uppercase tracking-[0.22em] text-ink-300 sm:text-xs" style="--d: .1s">John Tugare · Custom AI Developer &amp; AI Business Developer, Philippines</span>
                    <span class="h-display mt-4 block">
                        <span class="hero-line text-[0.4em] tracking-[0.02em]"><span style="--i: 0">I help build</span></span>
                        <span class="hero-line text-sun-500"><span style="--i: 1">Custom AI</span></span>
                        <span class="hero-line"><span style="--i: 2"><span class="hl-bar" style="--bar-delay: 1s">Innovation</span><span class="bang ml-1">!</span></span></span>
                        <span class="hero-line text-[0.4em] tracking-[0.02em]"><span style="--i: 3">For your business</span></span>
                    </span>
                </h1>

                <p class="text-lead hero-fade mt-5 max-w-xl" style="--d: .6s">
                    Top AI business developer and custom AI developer in the Philippines — building AI agents, automations and AI-powered platforms that make companies across Southeast Asia
                    <span class="font-extrabold text-white" data-rotate="faster.|better.|more profitable."><span class="rotate-word">faster.</span></span>
                </p>

                <div class="hero-fade mt-6 flex flex-wrap items-center gap-3" style="--d: .75s">
                    <a href="{{ route('contact') }}" class="btn btn-primary btn-lg" data-magnetic>DM me, let’s talk <x-icon name="arrow-up-right" /></a>
                    <a href="{{ route('work.index') }}" class="btn btn-ghost btn-lg">See my work</a>
                </div>

                <ul class="hero-fade mt-6 flex flex-wrap gap-x-5 gap-y-2 text-xs font-extrabold uppercase tracking-[0.14em] text-ink-300" style="--d: .9s" aria-label="The promise">
                    <li class="inline-flex items-center gap-1.5"><x-icon name="zap" class="size-4 text-sun-500" /> Faster</li>
                    <li class="inline-flex items-center gap-1.5"><x-icon name="check" class="size-4 text-leaf-400" stroke="2.6" /> Better</li>
                    <li class="inline-flex items-center gap-1.5"><x-icon name="trending" class="size-4 text-sun-500" /> Higher revenue</li>
                </ul>
            </div>

            {{-- Portrait --}}
            <div class="relative mx-auto w-full max-w-[21rem] px-6 sm:max-w-[23rem] lg:mr-0 lg:max-w-[24rem] lg:px-0" data-tilt="7">
                <span class="stripe left-[60%] w-[18%] bg-sun-500" style="animation-delay: .15s" aria-hidden="true"></span>
                <span class="stripe left-[83%] w-[5%] bg-white/90" style="animation-delay: .25s" aria-hidden="true"></span>
                <span class="stripe left-[92%] w-[4%] bg-leaf-500" style="animation-delay: .35s" aria-hidden="true"></span>

                <div class="relative transition-transform duration-500 ease-out" data-tilt-target>
                    <div class="portrait-frame">
                        <x-picture
                            name="john-tugare-ai-developer-philippines"
                            :widths="[480, 760]"
                            sizes="(min-width: 1024px) 24rem, (min-width: 640px) 23rem, 80vw"
                            alt="John Tugare, custom AI developer and AI solutions architect, in a rice field in Pangasinan, Philippines"
                            width="760"
                            height="760"
                            :eager="true"
                            class="block size-full"
                            img-class="size-full object-cover"
                        />
                        <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-ink-950/95 via-ink-950/50 to-transparent p-4 pt-14">
                            <p class="text-[0.65rem] font-black uppercase tracking-[0.22em] text-sun-500">John Tugare</p>
                            <p class="mt-1 text-xs font-semibold text-white">Coach · Speaker · AI Solutions Architect · Digital Marketer</p>
                        </div>
                    </div>

                    <div class="float-chip -left-3 top-6 sm:-left-8" style="--d: 1s" data-depth="16">
                        <span class="grid size-7 place-items-center rounded-lg bg-sun-500 text-ink-950"><x-icon name="spark" class="size-3.5" /></span>
                        <span><strong>AI</strong> Solutions Architect</span>
                    </div>
                    <div class="float-chip -right-3 top-[42%] max-sm:hidden sm:-right-8" style="--d: 1.2s" data-depth="-12">
                        <span class="grid size-7 place-items-center rounded-lg bg-leaf-500 text-white"><x-icon name="trending" class="size-3.5" /></span>
                        <span><strong>$6M+</strong> client results</span>
                    </div>
                    <div class="float-chip -left-3 bottom-20 max-sm:hidden sm:-left-10" style="--d: 1.4s" data-depth="9">
                        <x-icon name="leaf" class="size-4 text-leaf-400" /> <span class="leaf">AgTech</span> field-tested
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ========================================================= MARQUEE --}}
    <section class="relative border-y border-white/[0.06] bg-ink-950/70 py-3.5" aria-label="Capabilities">
        <div class="marquee">
            <ul class="marquee-track animate-marquee">
                @foreach ([false, true] as $duplicate)
                    @foreach ($capabilities as $capability)
                        <li class="flex items-center gap-4 px-4 text-sm font-extrabold uppercase tracking-[0.08em] text-white" @if ($duplicate) aria-hidden="true" @endif>
                            {{ $capability }} <x-icon name="spark" class="size-3.5 {{ $loop->even ? 'text-leaf-400' : 'text-sun-500' }}" />
                        </li>
                    @endforeach
                @endforeach
            </ul>
        </div>
    </section>

    {{-- ======================================================= WHO (bento) --}}
    <section id="who" class="section" aria-labelledby="who-title">
        <div class="container-x grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-12">
            <div class="card col-span-2 p-6 sm:p-8 lg:col-span-7" data-reveal data-spotlight>
                <p class="eyebrow">Who is John Tugare?</p>
                <h2 id="who-title" class="h-section mt-3">An AI developer who thinks like a <span class="hl-bar">business owner</span>.</h2>
                <div class="mt-4 space-y-3 text-[0.95rem] leading-relaxed text-ink-300">
                    <p><strong class="font-extrabold text-white">John Tugare</strong> is a Filipino AI solutions architect, custom AI developer and AI business developer based in Pangasinan, Philippines. He designs and builds custom AI systems, AI agents, automations and AI-powered web platforms for businesses across the Philippines and Southeast Asia.</p>
                    <p>Building for the web since 2013 and behind more than <strong class="text-white">$6M in client results</strong> from performance marketing, he combines both worlds to design AI that pays for itself. He is also a coach and speaker, co-hosts Pangasinan’s weekly Friday tech talks, and runs <span class="font-semibold text-leaf-300">AgTech field trials</span> in his home province.</p>
                </div>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('about') }}" class="btn btn-ghost btn-sm">More about John <x-icon name="arrow-right" /></a>
                    <a href="{{ config('profile.social.linkedin') }}" class="btn btn-ghost btn-sm" target="_blank" rel="noopener me"><x-icon name="linkedin" /> LinkedIn</a>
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

            @foreach ($profile['stats'] as $stat)
                <div class="card p-4 sm:p-5 lg:col-span-3" data-reveal style="--d: {{ $loop->index * 70 }}ms">
                    <p class="stat-value {{ $loop->even ? 'stat-value-leaf' : '' }}"><span>{{ $stat['prefix'] }}</span><span data-count="{{ $stat['value'] }}">{{ $stat['value'] }}</span><span>{{ $stat['suffix'] }}</span></p>
                    <p class="mt-2 text-sm font-extrabold text-white">{{ $stat['label'] }}</p>
                    <p class="mt-1 hidden text-xs leading-relaxed text-ink-400 sm:block">{{ $stat['note'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ======================================================= SERVICES --}}
    <section id="services" class="section section-alt" aria-labelledby="services-title">
        <div class="container-x">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <x-section-heading id="services-title" eyebrow="What I build" lead="From AI strategy to production-grade agents — custom AI development for businesses in the Philippines and Southeast Asia.">
                    Six ways I turn AI into <span class="hl-bar">revenue</span>
                </x-section-heading>
                <a href="{{ route('services.index') }}" class="link-arrow shrink-0" data-reveal>All services <x-icon name="arrow-right" /></a>
            </div>
            <div class="mt-8 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($services as $service)
                    <x-service-card :service="$service" :index="$loop->index" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- =========================================================== WORK --}}
    <section class="section" aria-labelledby="work-title">
        <div class="container-x">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <x-section-heading id="work-title" eyebrow="Selected work" lead="AgTech SaaS, AI membership platforms, programmatic SEO engines and the growth systems behind $6M+ in client results.">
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

    {{-- ================================================= WHY + PROCESS --}}
    <section class="section section-alt" aria-labelledby="why-title">
        <div class="container-x grid gap-10 lg:grid-cols-2 lg:gap-12">
            <div>
                <p class="eyebrow" data-reveal>Why work with John</p>
                <h2 id="why-title" class="h-section mt-3" data-reveal style="--d: 60ms">Code, customers and <span class="hl-bar">conversions</span> — under one roof.</h2>
                <ul class="mt-6 space-y-4">
                    @foreach ($reasons as [$icon, $title, $text])
                        <li class="group flex gap-4" data-reveal style="--d: {{ 100 + $loop->index * 60 }}ms">
                            <span class="icon-badge {{ $loop->even ? 'icon-badge-leaf' : '' }}"><x-icon :name="$icon" class="size-[1.1rem]" /></span>
                            <div>
                                <h3 class="font-extrabold">{{ $title }}</h3>
                                <p class="mt-0.5 text-sm leading-relaxed text-ink-300">{{ $text }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div>
                <p class="eyebrow eyebrow-leaf" data-reveal>How it works</p>
                <h2 class="h-section mt-3" data-reveal style="--d: 60ms">From idea to <span class="hl-bar">ROI</span> in four steps</h2>
                <ol class="relative mt-6 grid gap-4 sm:grid-cols-2" data-progress>
                    @foreach ($steps as [$icon, $name, $text])
                        <li class="group card card-hover p-5" data-reveal style="--d: {{ 100 + $loop->index * 70 }}ms" data-spotlight>
                            <div class="flex items-center gap-3">
                                <span class="step-dot">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                <h3 class="text-lg font-black uppercase tracking-wide">{{ $name }}</h3>
                                <x-icon :name="$icon" class="ml-auto size-5 {{ $loop->iteration > 2 ? 'text-leaf-400' : 'text-sun-500' }}" />
                            </div>
                            <p class="mt-3 text-sm leading-relaxed text-ink-300">{{ $text }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>

    {{-- ============================================================ SEA --}}
    <section class="section relative overflow-hidden" aria-labelledby="sea-title">
        <div class="glow right-0 top-0 size-[26rem] bg-leaf-500/[0.08]" aria-hidden="true"></div>
        <div class="container-x relative grid items-center gap-8 lg:grid-cols-[0.95fr_1.05fr]">
            <div>
                <p class="eyebrow" data-reveal>Based in the Philippines</p>
                <h2 id="sea-title" class="h-section mt-3" data-reveal style="--d: 60ms">Custom AI for the whole of <span class="hl-bar">Southeast Asia</span></h2>
                <p class="text-lead mt-4" data-reveal style="--d: 120ms">From Pangasinan, I work with founders and teams in Manila, Cebu, Singapore, Kuala Lumpur, Jakarta, Bangkok, Ho Chi Minh City and beyond — same business hours, same mobile-first customers.</p>

                <div class="card card-leaf mt-5 flex items-center gap-4 p-4" data-reveal style="--d: 160ms">
                    <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-leaf-500 text-white"><x-icon name="clock" class="size-5" /></span>
                    <p class="text-sm leading-relaxed text-ink-200">It’s <strong class="text-base font-black text-white" data-clock>GMT+8</strong> in Pangasinan right now — the same working hours as Singapore, Kuala Lumpur, Hong Kong and Perth.</p>
                </div>

                <ul class="mt-5 flex flex-wrap gap-1.5" data-reveal style="--d: 200ms" aria-label="Countries served">
                    @foreach ($profile['areas_served'] as $country)
                        <li class="chip {{ $loop->first ? 'chip-sun' : '' }}">{{ $country }}</li>
                    @endforeach
                </ul>

                <div class="mt-6 flex flex-wrap gap-x-6 gap-y-3" data-reveal style="--d: 240ms">
                    <a href="{{ route('location.philippines') }}" class="link-arrow">AI developer in the Philippines <x-icon name="arrow-right" /></a>
                    <a href="{{ route('location.sea') }}" class="link-arrow">AI developer for Southeast Asia <x-icon name="arrow-right" /></a>
                </div>
            </div>

            <x-sea-map class="mx-auto w-full max-w-[34rem]" data-reveal="scale" />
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
                        <p class="mt-2 text-sm leading-relaxed text-ink-300">Speed, SEO and conversion fundamentals that still shape every platform I build.</p>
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
                    ['award', 'Resource speaker', 'St. Paul University Philippines', 'Mother campus, Tuguegarao City (2018).', false],
                    ['users', 'Founder', 'I.T. Master’s Guild', 'A united I.T. advocacy organization.', false],
                    ['leaf', 'AgTech field trials', 'Agronomy + Experimentation + Technology', 'Technology-driven cropping protocols in Pangasinan.', true],
                ] as [$icon, $label, $title, $text, $isLeaf])
                    <article class="group card card-hover flex gap-4 p-5 {{ $isLeaf ? 'card-leaf' : '' }}" data-reveal style="--d: {{ $loop->index * 70 }}ms" data-spotlight>
                        <span class="icon-badge {{ $isLeaf ? 'icon-badge-leaf' : '' }}"><x-icon :name="$icon" class="size-5" /></span>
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
                    <x-section-heading id="insights-title" eyebrow="Insights" lead="Straight answers on custom AI, AI business development and technology in Southeast Asia.">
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
                <x-section-heading id="faq-title" eyebrow="FAQ" lead="Quick, direct answers about John Tugare and custom AI development.">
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

    <x-cta-band />
</x-layouts.app>
