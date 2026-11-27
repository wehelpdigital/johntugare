@php
    use App\Support\Schema;

    $profile = config('profile');
    $pageTitle = 'John Tugare — Top AI Business Developer & Custom AI Developer in the Philippines';
    $pageDescription = 'John Tugare is a top AI business developer and custom AI developer in the Philippines, building AI agents, automation and AI platforms for businesses across Southeast Asia.';

    $capabilities = ['Custom AI Development', 'AI Agents', 'LLM Integration', 'RAG Knowledge Bases', 'Workflow Automation', 'AI Chatbots', 'AI Strategy & ROI', 'AI-Powered SaaS', 'AgTech AI', 'SEO & GEO', 'Funnels & Meta Ads'];
    $stack = ['OpenAI', 'Anthropic Claude', 'Google Gemini', 'Open-source LLMs', 'Laravel', 'React', 'TypeScript', 'Python', 'Supabase', 'Tailwind CSS', 'MySQL', 'PostgreSQL', 'Keap', 'Meta Ads', 'Google Ads', 'GCash'];

    $facts = [
        ['Based in', 'Pangasinan, Philippines'],
        ['Serves', 'The Philippines & Southeast Asia'],
        ['Focus', 'Custom AI development · AI business development'],
        ['Building since', '2013'],
        ['Client results', '$6M+ through funnels, ads & automation'],
        ['Certified', 'Google Partner · DigitalMarketer · Meta Ads'],
        ['Speaking', 'HackTheNorth.PH TCON4, Tuguegarao City (2018)'],
        ['Education', 'Pangasinan State University'],
        ['Languages', 'English, Filipino'],
    ];

    $steps = [
        ['search', 'Discover', 'AI opportunity audit', 'We map your workflows, data and goals, and pinpoint where AI saves the most hours or makes the most money.'],
        ['pencil', 'Design', 'Architecture & ROI model', 'I design the system, choose the right models and tools, and build a conservative business case before any big spend.'],
        ['code', 'Build', 'Prototype to production', 'A working pilot in the first sprint, then a secure, monitored production system wired into your stack.'],
        ['rocket', 'Scale', 'Train, measure, expand', 'Your team is trained, results live on a dashboard, and we expand AI to the next highest-value workflow.'],
    ];

    $reasons = [
        ['target', 'Business-first AI', 'Every build starts with an ROI case, not a model. If AI won’t pay for itself, I’ll tell you.'],
        ['layers', 'Full-stack, end to end', 'The AI plus everything around it — product, payments, dashboards, integrations and deployment.'],
        ['trending', 'Marketing DNA', 'Over a decade shipping for the web and $6M+ in client results from funnels, ads and automation.'],
        ['globe', 'Built for Southeast Asia', 'GMT+8 hours, English and Filipino, mobile-first users and local payments like GCash.'],
        ['leaf', 'Field-tested', 'From rice fields in Pangasinan to SaaS dashboards — technology real people actually use.'],
    ];

    $schema = [
        Schema::page('ProfilePage', $pageTitle, $pageDescription, route('home')),
        Schema::faqPage($faqs, route('home')),
    ];
@endphp

<x-layouts.app :title="$pageTitle" :description="$pageDescription" type="profile" :schema="$schema">

    {{-- ============================================================ HERO --}}
    <section class="relative isolate overflow-hidden pb-24 pt-32 sm:pt-40 lg:flex lg:min-h-[100svh] lg:items-center lg:pb-28 lg:pt-36" aria-labelledby="hero-title">
        <div class="absolute inset-0 -z-10" aria-hidden="true">
            <canvas class="hero-canvas" data-neural></canvas>
            <div class="glow -right-32 top-10 size-[38rem] bg-sun-500/[0.09]"></div>
            <div class="glow -left-48 bottom-0 size-[30rem] bg-ember-500/[0.08]"></div>

            {{-- Banner motifs: brush strokes, ring, triangle, plus marks, paper plane --}}
            <svg class="absolute -left-32 top-10 w-[22rem] text-ember-500 opacity-80 sm:w-[28rem]" viewBox="0 0 520 220" fill="none">
                <path class="brush-stroke" style="--len: 520; --d: .2s" d="M20 200C90 150 150 120 240 60" stroke="currentColor" stroke-width="16" stroke-linecap="round"/>
                <path class="brush-stroke" style="--len: 460; --d: .35s" d="M60 214C130 170 190 140 270 92" stroke="currentColor" stroke-opacity=".55" stroke-width="7" stroke-linecap="round"/>
                <path class="brush-stroke" style="--len: 300; --d: .5s" d="M150 210C200 182 240 160 290 130" stroke="#f1c40f" stroke-opacity=".7" stroke-width="4" stroke-linecap="round"/>
            </svg>
            <span class="shape right-[6%] top-28 hidden size-24 rounded-full border-[7px] border-white/[0.08] lg:block"></span>
            <svg class="shape bottom-[18%] right-[44%] hidden w-9 text-white/20 lg:block" style="--r: 12deg; animation-duration: 11s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M12 3 21 19H3L12 3Z"/></svg>
            <svg class="shape left-[44%] top-32 hidden w-6 text-white/25 lg:block" style="animation-duration: 13s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M12 4v16M4 12h16"/></svg>
            <svg class="shape bottom-24 left-[8%] hidden w-5 text-sun-500/40 md:block" style="--r: 30deg; animation-duration: 10s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M12 4v16M4 12h16"/></svg>

            <svg class="absolute bottom-10 left-0 hidden w-[52vw] max-w-[720px] lg:block" viewBox="0 0 720 260" fill="none" data-smil>
                <path id="plane-route" class="plane-path" d="M-10 250C140 245 250 170 380 140S600 70 730 18" stroke="#fff" stroke-opacity=".28" stroke-width="2" stroke-linecap="round"/>
                <g>
                    <path d="M-13 -9 15 0-13 9-7 0Z" fill="#f1c40f"/>
                    <path d="M-7 0 15 0-13 9Z" fill="#d4a90a"/>
                    <animateMotion dur="9s" repeatCount="indefinite" rotate="auto" keyPoints="0;1" keyTimes="0;1" calcMode="spline" keySplines=".6 0 .4 1">
                        <mpath href="#plane-route"/>
                    </animateMotion>
                </g>
            </svg>
        </div>

        <div class="container-x relative grid items-center gap-16 lg:grid-cols-[1.12fr_0.88fr] lg:gap-12">
            <div>
                <p class="hero-fade inline-flex items-center gap-3 rounded-full border border-white/10 bg-white/[0.04] py-1.5 pl-1.5 pr-4 text-xs font-bold text-ink-200 backdrop-blur" style="--d: .05s">
                    <span class="rounded-full bg-sun-500 px-2.5 py-1 text-[0.62rem] font-black uppercase tracking-widest text-ink-950">AI</span>
                    Building custom AI for businesses across Southeast Asia
                </p>

                <h1 id="hero-title" class="mt-8">
                    <span class="hero-fade block text-xs font-extrabold uppercase tracking-[0.24em] text-ink-300 sm:text-sm" style="--d: .1s">John Tugare · Custom AI Developer &amp; AI Business Developer, Philippines</span>
                    <span class="h-display mt-6 block">
                        <span class="hero-line text-[0.42em] tracking-[0.02em]"><span style="--i: 0">I help build</span></span>
                        <span class="hero-line text-sun-500"><span style="--i: 1">Custom AI</span></span>
                        <span class="hero-line"><span style="--i: 2"><span class="hl-bar" style="--bar-delay: 1.1s">Innovation</span><span class="bang ml-1">!</span></span></span>
                        <span class="hero-line text-[0.42em] tracking-[0.02em]"><span style="--i: 3">For your business</span></span>
                    </span>
                </h1>

                <p class="text-lead hero-fade mt-8 max-w-xl" style="--d: .7s">
                    Top AI business developer and custom AI developer in the Philippines — building AI agents, automations and AI-powered platforms that make companies across Southeast Asia
                    <span class="font-extrabold text-white" data-rotate="faster.|better.|more profitable."><span class="rotate-word">faster.</span></span>
                </p>

                <div class="hero-fade mt-10 flex flex-wrap items-center gap-4" style="--d: .85s">
                    <a href="{{ route('contact') }}" class="btn btn-primary btn-lg" data-magnetic>DM me, let’s talk <x-icon name="arrow-up-right" /></a>
                    <a href="{{ route('work.index') }}" class="btn btn-ghost btn-lg">See my work</a>
                </div>

                <ul class="hero-fade mt-10 flex flex-wrap gap-x-7 gap-y-3 text-sm font-extrabold uppercase tracking-[0.14em] text-ink-300" style="--d: 1s" aria-label="The promise">
                    <li class="inline-flex items-center gap-2"><x-icon name="zap" class="size-4 text-sun-500" /> Faster</li>
                    <li class="inline-flex items-center gap-2"><x-icon name="check" class="size-4 text-sun-500" stroke="2.6" /> Better</li>
                    <li class="inline-flex items-center gap-2"><x-icon name="trending" class="size-4 text-sun-500" /> Higher revenue</li>
                </ul>
            </div>

            {{-- Portrait --}}
            <div class="relative mx-auto w-full max-w-[28rem] px-4 sm:px-8 lg:max-w-none lg:px-0" data-tilt="7">
                <span class="stripe left-[58%] w-[20%] bg-sun-500" style="animation-delay: .15s" aria-hidden="true"></span>
                <span class="stripe left-[83%] w-[6%] bg-white/90" style="animation-delay: .25s" aria-hidden="true"></span>
                <span class="stripe left-[93%] w-[3%] bg-ember-500" style="animation-delay: .35s" aria-hidden="true"></span>
                <span class="absolute -right-6 -top-10 size-28 animate-spin-slow rounded-full border-[6px] border-dashed border-white/10" aria-hidden="true"></span>

                <div class="relative transition-transform duration-500 ease-out" data-tilt-target>
                    <div class="portrait-frame">
                        <x-picture
                            name="john-tugare-ai-developer-philippines"
                            :widths="[480, 760, 1080]"
                            sizes="(min-width: 1024px) 36vw, (min-width: 640px) 26rem, 88vw"
                            alt="John Tugare, custom AI developer and AI solutions architect, in a rice field in Pangasinan, Philippines"
                            width="1080"
                            height="1080"
                            :eager="true"
                            class="block size-full"
                            img-class="size-full object-cover"
                        />
                        <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-ink-950/95 via-ink-950/50 to-transparent p-5 pt-20 sm:p-6 sm:pt-24">
                            <p class="text-xs font-black uppercase tracking-[0.22em] text-sun-500">John Tugare</p>
                            <p class="mt-1.5 text-sm font-semibold text-white">Coach · Speaker · AI Solutions Architect · Digital Marketer</p>
                        </div>
                    </div>

                    <div class="float-chip -left-2 top-8 sm:-left-10" style="--d: 1.1s" data-depth="18">
                        <span class="grid size-8 place-items-center rounded-lg bg-sun-500 text-ink-950"><x-icon name="spark" class="size-4" /></span>
                        <span><strong>AI</strong> Solutions Architect</span>
                    </div>
                    <div class="float-chip -right-2 top-[40%] max-sm:hidden sm:-right-8" style="--d: 1.3s" data-depth="-14">
                        <span class="grid size-8 place-items-center rounded-lg bg-white/10 text-sun-500"><x-icon name="trending" class="size-4" /></span>
                        <span><strong>$6M+</strong> client results</span>
                    </div>
                    <div class="float-chip -left-2 bottom-28 max-sm:hidden sm:-left-12" style="--d: 1.5s" data-depth="10">
                        <x-icon name="calendar" class="size-4 text-sun-500" /> Building since <strong>2013</strong>
                    </div>
                </div>
            </div>
        </div>

        <a href="#who" class="absolute bottom-6 left-1/2 hidden -translate-x-1/2 flex-col items-center gap-2 text-[0.65rem] font-extrabold uppercase tracking-[0.3em] text-ink-400 transition-colors hover:text-sun-500 lg:flex" aria-label="Scroll to learn more">
            Scroll
            <span class="relative h-10 w-px overflow-hidden bg-white/15"><span class="absolute inset-x-0 top-0 h-1/2 animate-[scroll-cue_1.8s_ease-in-out_infinite] bg-sun-500"></span></span>
        </a>
    </section>

    {{-- ========================================================= MARQUEE --}}
    <section class="relative border-y border-white/[0.06] bg-ink-950/70 py-7" aria-label="Capabilities and technologies">
        <div class="marquee">
            <ul class="marquee-track animate-marquee">
                @foreach ([false, true] as $duplicate)
                    @foreach ($capabilities as $capability)
                        <li class="flex items-center gap-6 px-6 text-lg font-extrabold uppercase tracking-[0.08em] text-white sm:text-xl" @if ($duplicate) aria-hidden="true" @endif>
                            {{ $capability }} <x-icon name="spark" class="size-5 text-sun-500" />
                        </li>
                    @endforeach
                @endforeach
            </ul>
        </div>
        <div class="marquee mt-4">
            <ul class="marquee-track animate-marquee-reverse">
                @foreach ([false, true] as $duplicate)
                    @foreach ($stack as $tech)
                        <li class="px-5 text-base font-bold text-ink-500 sm:text-lg" @if ($duplicate) aria-hidden="true" @endif>{{ $tech }} <span class="ml-5 text-ink-700">/</span></li>
                    @endforeach
                @endforeach
            </ul>
        </div>
    </section>

    {{-- ========================================================= WHO --}}
    <section id="who" class="relative py-24 sm:py-32" aria-labelledby="who-title">
        <div class="container-x grid gap-14 lg:grid-cols-[1.12fr_0.88fr] lg:items-start lg:gap-16">
            <div>
                <p class="eyebrow" data-reveal>Who is John Tugare?</p>
                <h2 id="who-title" class="h-section mt-5" data-reveal style="--d: 80ms">An AI developer who thinks like a <span class="hl-bar">business owner</span>.</h2>
                <div class="text-lead mt-8 space-y-5" data-reveal style="--d: 160ms">
                    <p><strong class="font-extrabold text-white">John Tugare</strong> is a Filipino AI solutions architect, custom AI developer and AI business developer based in Pangasinan, Philippines. He designs and builds custom AI systems, AI agents, automations and AI-powered web platforms for businesses across the Philippines and Southeast Asia.</p>
                    <p>He has been building websites, web apps and SaaS platforms since 2013, ran the performance marketing behind more than <strong class="text-white">$6M in client results</strong>, and now combines both worlds to design AI that pays for itself — from private AI assistants and autonomous agents to complete AI-powered products.</p>
                    <p>Away from the keyboard, he is a coach and speaker, co-hosts Pangasinan’s weekly Friday tech talks, and runs agriculture-technology field trials in the rice fields of his home province.</p>
                </div>
                <div class="mt-10 flex flex-wrap gap-4" data-reveal style="--d: 240ms">
                    <a href="{{ route('about') }}" class="btn btn-ghost">More about John <x-icon name="arrow-right" /></a>
                    <a href="{{ config('profile.social.linkedin') }}" class="btn btn-ghost" target="_blank" rel="noopener me"><x-icon name="linkedin" /> LinkedIn profile</a>
                </div>
            </div>

            <aside class="card p-7 sm:p-9" aria-labelledby="facts-title" data-reveal="right" data-spotlight>
                <div class="flex items-center justify-between">
                    <h3 id="facts-title" class="text-xs font-extrabold uppercase tracking-[0.22em] text-sun-500">Quick facts</h3>
                    <span class="chip"><span class="size-1.5 rounded-full bg-sun-500"></span> Updated {{ \Illuminate\Support\Carbon::parse($profile['content_updated_at'])->format('M Y') }}</span>
                </div>
                <dl class="mt-6 divide-y divide-white/[0.07]">
                    @foreach ($facts as [$term, $value])
                        <div class="grid grid-cols-[6.5rem_1fr] gap-4 py-3.5 text-[0.95rem] sm:grid-cols-[8.5rem_1fr]">
                            <dt class="font-bold text-ink-400">{{ $term }}</dt>
                            <dd class="font-semibold text-white">{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>
            </aside>
        </div>
    </section>

    {{-- ========================================================= STATS --}}
    <section class="relative pb-8" aria-label="John Tugare in numbers">
        <div class="container-x">
            <div class="grid grid-cols-2 gap-px overflow-hidden rounded-3xl border border-white/[0.07] bg-white/[0.07] lg:grid-cols-4">
                @foreach ($profile['stats'] as $stat)
                    <div class="bg-ink-900 p-6 sm:p-10" data-reveal style="--d: {{ $loop->index * 90 }}ms">
                        <p class="stat-value"><span>{{ $stat['prefix'] }}</span><span data-count="{{ $stat['value'] }}">{{ $stat['value'] }}</span><span>{{ $stat['suffix'] }}</span></p>
                        <p class="mt-4 font-extrabold text-white">{{ $stat['label'] }}</p>
                        <p class="mt-2 text-sm leading-relaxed text-ink-400">{{ $stat['note'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ======================================================= SERVICES --}}
    <section id="services" class="relative py-24 sm:py-32" aria-labelledby="services-title">
        <div class="container-x">
            <div class="flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                <x-section-heading id="services-title" eyebrow="What I build" lead="From AI strategy to production-grade agents — custom AI development for businesses in the Philippines and Southeast Asia.">
                    Six ways I turn AI into <span class="hl-bar">revenue</span>
                </x-section-heading>
                <a href="{{ route('services.index') }}" class="link-arrow shrink-0" data-reveal>All services <x-icon name="arrow-right" /></a>
            </div>
            <div class="mt-14 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($services as $service)
                    <x-service-card :service="$service" :index="$loop->index" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- ======================================================== PROCESS --}}
    <section class="relative overflow-hidden border-y border-white/[0.06] bg-ink-950/60 py-24 sm:py-32" aria-labelledby="process-title">
        <div class="absolute inset-0 bg-dots bg-dots-fade opacity-50" aria-hidden="true"></div>
        <div class="container-x relative">
            <x-section-heading id="process-title" align="center" eyebrow="How it works" lead="A proven path from idea to measurable results — no endless pilots, no AI for AI’s sake.">
                From idea to <span class="hl-bar">ROI</span> in four steps
            </x-section-heading>

            <ol class="relative mt-20 grid gap-12 md:grid-cols-2 lg:grid-cols-4 lg:gap-8" data-progress>
                <li class="process-line left-[12.5%] right-[12.5%] top-7 hidden lg:block" aria-hidden="true"></li>
                @foreach ($steps as [$icon, $name, $subtitle, $text])
                    <li class="group relative text-center" data-reveal style="--d: {{ $loop->index * 120 }}ms">
                        <span class="step-dot relative z-10 mx-auto">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <div class="mx-auto mt-6 grid size-11 place-items-center rounded-xl bg-white/5 text-sun-500"><x-icon :name="$icon" class="size-5" /></div>
                        <h3 class="mt-5 text-2xl font-black uppercase tracking-wide">{{ $name }}</h3>
                        <p class="mt-1 text-sm font-bold text-sun-500">{{ $subtitle }}</p>
                        <p class="mx-auto mt-4 max-w-xs leading-relaxed text-ink-300">{{ $text }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- =========================================================== WORK --}}
    <section class="relative py-24 sm:py-32" aria-labelledby="work-title">
        <div class="container-x">
            <div class="flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                <x-section-heading id="work-title" eyebrow="Selected work" lead="AgTech SaaS, AI membership platforms, programmatic SEO engines and the growth systems behind $6M+ in client results.">
                    Built, shipped and <span class="hl-bar">field-tested</span>
                </x-section-heading>
                <a href="{{ route('work.index') }}" class="link-arrow shrink-0" data-reveal>All case studies <x-icon name="arrow-right" /></a>
            </div>
            <div class="mt-14 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($projects as $project)
                    <x-project-card :project="$project" :index="$loop->index" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============================================================ WHY --}}
    <section class="relative py-24 sm:py-32" aria-labelledby="why-title">
        <div class="container-x grid items-center gap-16 lg:grid-cols-2">
            <div class="relative order-2 lg:order-1" data-reveal="left">
                <figure class="relative overflow-hidden rounded-3xl border border-white/10" data-parallax="0.04">
                    <x-picture name="john-tugare-speaker-web-optimization" :widths="[640, 1100]" sizes="(min-width: 1024px) 45vw, 92vw" alt="John Tugare speaking on web optimization essentials at HackTheNorth.PH TCON4 in Tuguegarao City" width="1100" height="639" img-class="w-full" />
                    <figcaption class="absolute inset-x-0 top-0 bg-gradient-to-b from-ink-950/90 to-transparent p-5 pb-14 text-sm font-semibold text-ink-200">On stage at HackTheNorth.PH TCON4, Tuguegarao City — “Web Optimization Essentials”</figcaption>
                </figure>
                <figure class="absolute -bottom-12 -right-2 w-[46%] rotate-3 overflow-hidden rounded-2xl border-4 border-ink-900 shadow-2xl sm:-right-6" data-parallax="-0.08">
                    <x-picture name="john-tugare-hackthenorth-tcon4-speaker" :widths="[640]" sizes="(min-width: 1024px) 22vw, 46vw" alt="HackTheNorth.PH TCON4 speaker card for John Tugare, Chief Executive Officer of Dragonscale" width="640" height="427" img-class="w-full" />
                </figure>
            </div>

            <div class="order-1 lg:order-2">
                <p class="eyebrow" data-reveal>Why work with John</p>
                <h2 id="why-title" class="h-section mt-5" data-reveal style="--d: 80ms">Code, customers and <span class="hl-bar">conversions</span> — under one roof.</h2>
                <p class="text-lead mt-6" data-reveal style="--d: 160ms">Most AI developers know models. Most marketers know customers. I’ve spent over a decade being both — so the AI I build is engineered to move the numbers that matter.</p>
                <ul class="mt-10 space-y-6">
                    @foreach ($reasons as [$icon, $title, $text])
                        <li class="group flex gap-5" data-reveal style="--d: {{ 200 + $loop->index * 80 }}ms">
                            <span class="icon-badge size-12 shrink-0"><x-icon :name="$icon" class="size-5" /></span>
                            <div>
                                <h3 class="text-lg font-extrabold">{{ $title }}</h3>
                                <p class="mt-1 leading-relaxed text-ink-300">{{ $text }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- ============================================================ SEA --}}
    <section class="relative overflow-hidden border-y border-white/[0.06] bg-ink-950/60 py-24 sm:py-32" aria-labelledby="sea-title">
        <div class="glow right-0 top-0 size-[32rem] bg-sun-500/[0.07]" aria-hidden="true"></div>
        <div class="container-x relative grid items-center gap-14 lg:grid-cols-[0.9fr_1.1fr]">
            <div>
                <p class="eyebrow" data-reveal>Based in the Philippines</p>
                <h2 id="sea-title" class="h-section mt-5" data-reveal style="--d: 80ms">Custom AI for the whole of <span class="hl-bar">Southeast Asia</span></h2>
                <p class="text-lead mt-6" data-reveal style="--d: 160ms">From Pangasinan, I work with founders and teams in Manila, Cebu, Singapore, Kuala Lumpur, Jakarta, Bangkok, Ho Chi Minh City and beyond — same business hours, same customers, same mobile-first reality.</p>

                <div class="card mt-9 flex items-center gap-5 p-5" data-reveal style="--d: 220ms">
                    <span class="grid size-14 shrink-0 place-items-center rounded-2xl bg-sun-500 text-ink-950"><x-icon name="clock" class="size-7" /></span>
                    <p class="text-sm leading-relaxed text-ink-300">It’s <strong class="text-lg font-black text-white" data-clock>GMT+8</strong> in Pangasinan right now — the same working hours as Singapore, Kuala Lumpur, Hong Kong and Perth.</p>
                </div>

                <ul class="mt-8 flex flex-wrap gap-2" data-reveal style="--d: 280ms" aria-label="Countries served">
                    @foreach ($profile['areas_served'] as $country)
                        <li class="chip {{ $loop->first ? 'chip-sun' : '' }}">{{ $country }}</li>
                    @endforeach
                </ul>

                <div class="mt-10 flex flex-wrap gap-4" data-reveal style="--d: 340ms">
                    <a href="{{ route('location.philippines') }}" class="link-arrow">AI developer in the Philippines <x-icon name="arrow-right" /></a>
                    <a href="{{ route('location.sea') }}" class="link-arrow">AI developer for Southeast Asia <x-icon name="arrow-right" /></a>
                </div>
            </div>

            <x-sea-map data-reveal="scale" />
        </div>
    </section>

    {{-- ====================================================== COMMUNITY --}}
    <section class="relative py-24 sm:py-32" aria-labelledby="community-title">
        <div class="container-x">
            <x-section-heading id="community-title" eyebrow="Speaker · Coach · Community builder" lead="Teaching is how I keep learning. I share what works — on stage, in classrooms and every Friday night with Pangasinan’s tech community.">
                Sharing what I learn, from the <span class="hl-bar">stage</span> to the province
            </x-section-heading>

            <div class="mt-14 grid gap-6 lg:grid-cols-3">
                <article class="group card card-hover lg:col-span-2" data-reveal data-spotlight>
                    <div class="grid h-full md:grid-cols-2">
                        <x-picture name="john-tugare-hackthenorth-tcon4-speaker" :widths="[640, 1100]" sizes="(min-width: 1024px) 32vw, 100vw" alt="John Tugare, speaker at HackTheNorth.PH TCON4 in Tuguegarao City, 2018" width="1100" height="733" class="block overflow-hidden" img-class="h-full w-full object-cover transition-transform duration-1000 group-hover:scale-105" />
                        <div class="flex flex-col p-7 sm:p-8">
                            <span class="chip chip-sun self-start"><x-icon name="mic" class="size-3.5" /> Speaker · 2018</span>
                            <h3 class="h-card mt-5">HackTheNorth.PH TCON4</h3>
                            <p class="mt-2 text-sm font-bold text-sun-500">“Web Optimization Essentials” · Tuguegarao City</p>
                            <p class="mt-4 leading-relaxed text-ink-300">Invited to speak at TCON4 (Nov 30 – Dec 2, 2018) on website performance — the speed, SEO and conversion fundamentals that still shape every platform I build today.</p>
                        </div>
                    </div>
                </article>

                <article class="group card card-hover" data-reveal style="--d: 90ms" data-spotlight>
                    <x-picture name="john-tugare-pangasinan-tech-talks" :widths="[480, 760]" sizes="(min-width: 1024px) 28vw, 100vw" alt="John Tugare hosting the Pangasinan Friday Tech Talks online" width="760" height="978" class="block aspect-[4/3] overflow-hidden" img-class="size-full object-cover object-[50%_62%] transition-transform duration-1000 group-hover:scale-105" />
                    <div class="p-7">
                        <span class="chip chip-sun"><x-icon name="users" class="size-3.5" /> Weekly · Fridays 10 PM PHT</span>
                        <h3 class="h-card mt-4">Pangasinan Friday Tech Talks</h3>
                        <p class="mt-3 leading-relaxed text-ink-300">Co-hosting weekly conversations with the BetterGov.ph community on AI, agriculture and open-source civic tech.</p>
                    </div>
                </article>

                @foreach ([
                    ['award', 'Resource speaker', 'St. Paul University Philippines', 'Invited resource speaker at the university’s mother campus in Tuguegarao City (2018).'],
                    ['users', 'Founder', 'I.T. Master’s Guild', 'Founded a united I.T. advocacy organization to connect and uplift technology professionals.'],
                    ['leaf', 'AgTech field trials', 'Agronomy + Experimentation + Technology', 'Testing technology-driven cropping protocols with farmers in the rice fields of Pangasinan.'],
                ] as [$icon, $label, $title, $text])
                    <article class="group card card-hover p-7" data-reveal style="--d: {{ $loop->index * 90 }}ms" data-spotlight>
                        <span class="icon-badge"><x-icon :name="$icon" class="size-6" /></span>
                        <p class="mt-6 text-xs font-extrabold uppercase tracking-[0.18em] text-ink-400">{{ $label }}</p>
                        <h3 class="h-card mt-2">{{ $title }}</h3>
                        <p class="mt-3 leading-relaxed text-ink-300">{{ $text }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================================================== TESTIMONIALS --}}
    @if ($testimonials->isNotEmpty())
        <section class="relative py-24" aria-labelledby="testimonials-title">
            <div class="container-x">
                <x-section-heading id="testimonials-title" eyebrow="Kind words" align="center">What clients say</x-section-heading>
                <div class="mt-14 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($testimonials as $testimonial)
                        <figure class="card p-8" data-reveal style="--d: {{ $loop->index * 90 }}ms">
                            <x-icon name="quote" class="size-8 text-sun-500" />
                            <blockquote class="mt-5 text-lg leading-relaxed text-ink-200">“{{ $testimonial->quote }}”</blockquote>
                            <figcaption class="mt-6 text-sm">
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
        <section class="relative py-24 sm:py-32" aria-labelledby="insights-title">
            <div class="container-x">
                <div class="flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                    <x-section-heading id="insights-title" eyebrow="Insights" lead="Straight answers on custom AI, AI business development and technology in Southeast Asia.">
                        Notes from the <span class="hl-bar">field</span>
                    </x-section-heading>
                    <a href="{{ route('insights.index') }}" class="link-arrow shrink-0" data-reveal>All insights <x-icon name="arrow-right" /></a>
                </div>
                <div class="mt-14 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($posts as $post)
                        <x-post-card :post="$post" :index="$loop->index" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ============================================================ FAQ --}}
    <section class="relative py-24 sm:py-32" aria-labelledby="faq-title">
        <div class="container-x grid gap-14 lg:grid-cols-[0.8fr_1.2fr]">
            <div class="lg:sticky lg:top-32 lg:self-start">
                <x-section-heading id="faq-title" eyebrow="FAQ" lead="Quick, direct answers about John Tugare and custom AI development. Can’t find yours?">
                    Questions, <span class="hl-bar">answered</span>
                </x-section-heading>
                <div class="mt-8 flex flex-wrap gap-4" data-reveal style="--d: 240ms">
                    <a href="{{ route('contact') }}" class="btn btn-primary">Ask me directly <x-icon name="arrow-up-right" /></a>
                    <a href="{{ route('faq') }}" class="btn btn-ghost">All FAQs</a>
                </div>
            </div>
            <x-faq-list :faqs="$faqs" />
        </div>
    </section>

    <x-cta-band />
</x-layouts.app>
