@php
    use App\Support\Schema;

    $profile = config('profile');
    $pageTitle = 'John Tugare — Top AI Developer in the Philippines | AI Development for Business';
    $pageDescription = 'John Tugare is a top AI developer and AI business developer in the Philippines, building custom AI systems, AI agents and automation for businesses across Southeast Asia.';

    $benefits = [
        ['zap', 'Answers in seconds, 24/7', 'Every inquiry is answered, qualified and routed instantly — nights, weekends and holidays included.'],
        ['clock', 'Hours of manual work back', 'Data entry, follow-ups, reports and document processing run on their own.'],
        ['shield', 'Grounded in your own data', 'AI that answers from your SOPs, catalogue and history — private, logged and under your control.'],
    ];

    $steps = [
        ['search', 'Discover', 'Find where AI saves the most hours or makes the most money.'],
        ['pencil', 'Design', 'Architecture, model choice and a conservative ROI case.'],
        ['code', 'Build', 'A working pilot in the first sprint, then production.'],
        ['rocket', 'Scale', 'Train your team, track results, expand to the next workflow.'],
    ];

    $schema = [
        Schema::page('ProfilePage', $pageTitle, $pageDescription, route('home')),
        Schema::faqPage($faqs, route('home')),
    ];
@endphp

<x-layouts.app :title="$pageTitle" :description="$pageDescription" type="profile" :schema="$schema">
    <x-pillar-tabs active="ai" />

    {{-- ============================================================ HERO --}}
    <section class="relative isolate overflow-hidden py-10 sm:py-12 lg:py-16" aria-labelledby="hero-title">
        <div class="absolute inset-0 -z-10" aria-hidden="true">
            <canvas class="hero-canvas" data-neural></canvas>
            <div class="glow -right-24 -top-10 size-[30rem] bg-sun-500/[0.08]"></div>
            <div class="glow -left-40 bottom-0 size-[24rem] bg-sun-500/[0.05]"></div>
        </div>

        <div class="container-x relative grid items-center gap-10 lg:grid-cols-[1.3fr_0.7fr] lg:gap-12">
            <div>
                <p class="hero-fade inline-flex items-center gap-2.5 rounded-full border border-sun-500/25 bg-sun-500/10 px-3 py-1.5 text-xs font-bold text-sun-300" style="--d: .05s">
                    <span class="dot-live"></span> AI Development for Business
                </p>

                <h1 id="hero-title" class="mt-5">
                    <span class="hero-fade block text-[0.68rem] font-extrabold uppercase tracking-[0.22em] text-ink-300 sm:text-xs" style="--d: .1s">John Tugare · Top AI Developer in the Philippines</span>
                    <span class="h-display mt-4 block">
                        <span class="hero-line text-[0.4em] tracking-[0.02em]"><span style="--i: 0">I help build</span></span>
                        <span class="hero-line text-sun-500"><span style="--i: 1">Custom AI</span></span>
                        <span class="hero-line"><span style="--i: 2"><span class="hl-bar" style="--bar-delay: 1s">Innovation</span><span class="bang ml-1">!</span></span></span>
                        <span class="hero-line mt-[0.35em] text-[0.4em] tracking-[0.02em]"><span style="--i: 3">For your business</span></span>
                    </span>
                </h1>

                <p class="text-lead hero-fade mt-5 max-w-xl" style="--d: .6s">Custom AI systems, AI agents and automation that make businesses across the Philippines and Southeast Asia <strong class="text-white">faster, better and more profitable.</strong></p>

                <div class="hero-fade mt-6 flex flex-wrap items-center gap-3" style="--d: .75s">
                    <a href="{{ route('contact', ['service' => 'Custom AI Development']) }}" class="btn btn-primary btn-lg" data-magnetic>DM me, let’s talk <x-icon name="arrow-up-right" /></a>
                    <a href="#ai-services" class="btn btn-ghost btn-lg">AI services</a>
                </div>
            </div>

            <div class="relative mx-auto w-full max-w-[17rem] px-4 sm:max-w-[21rem] lg:mr-0 lg:max-w-[23rem] lg:px-0" data-tilt="7">
                <span class="stripe left-[62%] w-[16%] bg-sun-500" style="animation-delay: .15s" aria-hidden="true"></span>
                <span class="stripe left-[82%] w-[6%] bg-white/90" style="animation-delay: .25s" aria-hidden="true"></span>
                <span class="stripe left-[92%] w-[4%] bg-sun-600" style="animation-delay: .35s" aria-hidden="true"></span>
                <div class="relative transition-transform duration-500 ease-out" data-tilt-target>
                    <div class="portrait-frame">
                        <x-picture name="john-tugare-ai-developer-philippines" :widths="[480, 760]" sizes="(min-width: 1024px) 23rem, (min-width: 640px) 21rem, 17rem" alt="John Tugare, AI developer and AI solutions architect from Pangasinan, Philippines" width="760" height="760" :eager="true" class="block size-full" img-class="size-full object-cover" />
                        <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-ink-950/95 via-ink-950/50 to-transparent p-4 pt-14">
                            <p class="text-[0.65rem] font-black uppercase tracking-[0.22em] text-sun-500">John Tugare</p>
                            <p class="mt-1 text-xs font-semibold text-white">AI Solutions Architect · Custom AI Developer</p>
                        </div>
                    </div>
                    <div class="float-chip -left-8 top-6 max-sm:hidden" style="--d: 1s" data-depth="16">
                        <span class="grid size-7 place-items-center rounded-lg bg-sun-500 text-ink-950"><x-icon name="bot" class="size-3.5" /></span>
                        <span><strong>AI</strong> agents &amp; automation</span>
                    </div>
                    <div class="float-chip -right-10 top-[44%] max-sm:hidden" style="--d: 1.2s" data-depth="-12">
                        <x-icon name="calendar" class="size-4 text-sun-500" /> Building since <strong>2013</strong>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================================================= WHY AI MATTERS --}}
    <section class="section section-alt" aria-labelledby="why-ai-title">
        <div class="container-x">
            <x-section-heading id="why-ai-title" eyebrow="Why it matters" lead="Customers expect a reply in minutes, not tomorrow. Custom AI makes that possible without hiring a night shift.">
                Your customers won’t wait. <span class="hl-bar">AI doesn’t make them.</span>
            </x-section-heading>

            <div class="mt-8 grid gap-4 lg:grid-cols-[1.45fr_0.55fr]">
                <figure class="viz viz-ai p-4 sm:p-6" data-reveal>
                    <x-viz.ai-lanes class="hidden sm:block" data-smil />
                    <x-viz.ai-lanes :compact="true" class="sm:hidden" data-smil />
                    <figcaption class="mt-2 text-center text-xs text-ink-400">The same inquiry, handled two ways.</figcaption>
                </figure>
                <ul class="grid gap-3">
                    @foreach ($benefits as [$icon, $title, $text])
                        <li class="group card card-hover flex gap-3 p-4" data-reveal style="--d: {{ $loop->index * 80 }}ms" data-spotlight>
                            <span class="icon-badge size-10"><x-icon :name="$icon" class="size-[1.1rem]" /></span>
                            <span>
                                <span class="block font-extrabold text-white">{{ $title }}</span>
                                <span class="mt-0.5 block text-sm leading-relaxed text-ink-300">{{ $text }}</span>
                            </span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- ===================================================== AI SERVICES --}}
    <section id="ai-services" class="section" aria-labelledby="services-title">
        <div class="container-x">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <x-section-heading id="services-title" eyebrow="AI services" lead="From strategy to production-grade agents — built around your data, your workflows and your revenue goals.">
                    Custom AI, <span class="hl-bar">built for business</span>
                </x-section-heading>
                <a href="{{ route('services.index') }}" class="link-arrow shrink-0" data-reveal>All services <x-icon name="arrow-right" /></a>
            </div>
            <div class="mt-7 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($services as $service)
                    <a href="{{ $service->url() }}" class="group card card-hover flex flex-col p-5" data-reveal style="--d: {{ $loop->index * 70 }}ms" data-spotlight>
                        <span class="icon-badge"><x-icon :name="$service->icon" class="size-5" /></span>
                        <h3 class="h-card mt-4">{{ $service->title }}</h3>
                        <p class="mt-2 flex-1 text-sm leading-relaxed text-ink-300">{{ $service->summary }}</p>
                        <span class="link-arrow mt-4">Explore <x-icon name="arrow-right" /></span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ========================================================= PROCESS --}}
    <section class="section section-alt" aria-labelledby="process-title">
        <div class="container-x">
            <x-section-heading id="process-title" eyebrow="How it works" lead="No endless pilots and no AI for AI’s sake — a clear path from idea to measurable results.">
                From idea to <span class="hl-bar">ROI</span> in four steps
            </x-section-heading>
            <ol class="relative mt-8 grid gap-3 sm:grid-cols-2 lg:grid-cols-4" data-progress>
                <li class="process-line left-[12.5%] right-[12.5%] top-[2.1rem] hidden lg:block" aria-hidden="true"></li>
                @foreach ($steps as [$icon, $name, $text])
                    <li class="group card relative flex gap-4 p-5 lg:flex-col lg:items-center lg:text-center" data-reveal style="--d: {{ $loop->index * 90 }}ms">
                        <span class="step-dot relative z-10 shrink-0">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <span>
                            <span class="flex items-center gap-2 lg:justify-center"><x-icon :name="$icon" class="size-4 text-sun-500" /><span class="font-black uppercase tracking-wide text-white">{{ $name }}</span></span>
                            <span class="mt-1.5 block text-sm leading-relaxed text-ink-300">{{ $text }}</span>
                        </span>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- =========================================================== WORK --}}
    <section class="section" aria-labelledby="work-title">
        <div class="container-x">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <x-section-heading id="work-title" eyebrow="AI work" lead="AI chatbots, AI farm technicians and engines that publish at scale.">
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

    {{-- ====================================================== WHO + CERTS --}}
    <section class="section section-alt" aria-labelledby="who-title">
        <div class="container-x grid gap-4 lg:grid-cols-12">
            <div class="card p-6 sm:p-8 lg:col-span-7" data-reveal data-spotlight>
                <p class="eyebrow">Who is John Tugare?</p>
                <h2 id="who-title" class="h-section mt-3">An AI developer who <span class="hl-bar">speaks business</span>.</h2>
                <p class="mt-4 text-[0.95rem] leading-relaxed text-ink-300"><strong class="font-extrabold text-white">John Tugare</strong> is a Filipino AI solutions architect, custom AI developer and AI business developer from Pangasinan, Philippines. He has been building for the web since 2013 and is a certified digital marketer whose campaigns drove more than $6M in client results — so the AI he builds is tied to revenue, not demos. He also runs Dragon Scale Games and built Anee.io for Filipino farmers.</p>
                <div class="mt-5 flex flex-wrap gap-3">
                    <a href="{{ route('about') }}" class="btn btn-ghost btn-sm">More about John <x-icon name="arrow-right" /></a>
                    <a href="{{ config('profile.social.linkedin') }}" class="btn btn-ghost btn-sm" target="_blank" rel="noopener me"><x-icon name="linkedin" /> LinkedIn</a>
                </div>
            </div>
            <div class="lg:col-span-5">
                <p class="mb-3 text-[0.7rem] font-extrabold uppercase tracking-[0.2em] text-ember-300" data-reveal>Certified</p>
                <x-certifications :compact="true" :cols="1" />
            </div>
        </div>
    </section>

    {{-- ============================================================ FAQ --}}
    <section class="section" aria-labelledby="faq-title">
        <div class="container-x grid gap-8 lg:grid-cols-[0.75fr_1.25fr] lg:gap-12">
            <div class="lg:sticky lg:top-24 lg:self-start">
                <x-section-heading id="faq-title" eyebrow="FAQ" lead="Direct answers about John Tugare and custom AI development.">
                    Questions, <span class="hl-bar">answered</span>
                </x-section-heading>
                @if ($posts->isNotEmpty())
                    <div class="mt-6 max-sm:hidden" data-reveal style="--d: 160ms">
                        <p class="text-[0.68rem] font-extrabold uppercase tracking-[0.2em] text-ink-400">AI insights</p>
                        <ul class="mt-3 space-y-2">
                            @foreach ($posts as $post)
                                <li><a href="{{ $post->url() }}" class="group flex gap-2 text-sm font-semibold text-ink-200 transition-colors hover:text-sun-500"><x-icon name="arrow-right" class="mt-0.5 size-4 shrink-0 text-sun-500 transition-transform group-hover:translate-x-1" /> {{ $post->title }}</a></li>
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

    <x-cta-band />
</x-layouts.app>
