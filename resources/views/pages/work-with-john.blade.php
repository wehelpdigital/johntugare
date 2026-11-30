@php
    use App\Support\Schema;

    $pageTitle = 'Work with John Tugare — AI Consultant, Growth Marketer & Trainer for Businesses';
    $pageDescription = 'One partner to build your custom AI, market it to the right customers and train your team to use it: John Tugare, AI consultant, certified digital marketer and resource speaker from the Philippines, working with businesses worldwide.';

    $years = now()->year - config('profile.since');

    $facts = [
        ['<span data-count="'.$years.'">'.$years.'</span>+', 'Years building for the web'],
        ['$<span data-count="6">6</span>M+', 'Client results driven'],
        [count(config('profile.certifications')), 'Professional certifications'],
    ];

    $problems = [
        ['bot', 'AI that nobody uses', 'A chatbot or tool is bought, demoed once, then quietly abandoned because it never fit the real workflow.'],
        ['search', 'Launched, but never found', 'The new system or offer goes live — and customers never see it on Google, in AI answers or in their feed.'],
        ['users', 'A team left behind', 'Staff are unsure how to use it, so the old manual way wins and the investment never pays back.'],
    ];

    $pillars = [
        ['build', 'sun', 'cpu', 'Build', 'Custom AI systems that fit your business', ['Custom AI systems and private knowledge assistants', 'AI agents and workflow automation', 'AI-powered SaaS, web platforms and websites'], route('home'), 'Explore AI development'],
        ['grow', 'ember', 'trending', 'Grow', 'Marketing that turns it into revenue', ['SEO, GEO and AIO — found on Google and in AI answers', 'Funnels, landing pages and Meta and Google ads', 'Marketing automation and CRM follow-up'], route('marketing'), 'Explore digital marketing'],
        ['teach', 'violet', 'mic', 'Teach', 'A team that knows how to use it', ['Workshops and hands-on team training', 'Leadership AI briefings and keynotes', 'Playbooks your people keep using'], route('speaking'), 'Explore speaking & training'],
    ];

    $ways = [
        ['compass', 'Strategy & workshop', 'Find the AI and marketing opportunities worth doing first, then align your team in a hands-on session.', 'Workshop'],
        ['code', 'Build sprint', 'Ship one working AI system or growth funnel quickly — scoped, built and handed over with training.', 'Build sprint'],
        ['rocket', 'Build, grow & teach partnership', 'An ongoing partner who keeps improving your AI, your marketing and your team’s skills month after month.', 'Partnership'],
    ];

    $steps = [
        ['search', 'Discover', 'Your goals, numbers and workflows — where AI and marketing will pay back first.'],
        ['code', 'Build', 'A working system in the first sprint, built around your data and tools.'],
        ['trending', 'Grow', 'Launch it to the right customers with SEO, GEO, AIO, funnels and ads.'],
        ['users', 'Teach', 'Train your team, hand over playbooks and keep improving from the results.'],
    ];

    $issuers = collect(config('profile.certifications'))->unique('issuer')->values();

    $schema = [
        Schema::page('WebPage', $pageTitle, $pageDescription, route('work-with-me'), ['mainEntity' => ['@id' => Schema::id('business')]]),
        Schema::breadcrumbs([['Work with John', route('work-with-me')]]),
    ];

    if ($faqs->isNotEmpty()) {
        $schema[] = Schema::faqPage($faqs, route('work-with-me'));
    }
@endphp

<x-layouts.app :title="$pageTitle" :description="$pageDescription" :schema="$schema">
    <x-pillar-tabs active="" />

    {{-- ============================================================ HERO --}}
    <x-pillar-hero
        id="wwj-title"
        kicker="John Tugare · AI Consultant, Growth Marketer & Trainer"
        badge="Build · Grow · Teach"
        badge-icon="spark"
        lead="Most businesses get AI from one vendor, marketing from another and training from no one. I do all three — so your AI gets built, gets customers, and gets used by your team."
        :facts="$facts"
    >
        I build it. I make it sell. <span class="hl-bar">I teach your team to use it.</span>

        <x-slot:mark>
            <x-logo-plane-animated class="w-full" />
        </x-slot:mark>

        <x-slot:actions>
            <a href="{{ route('contact', ['service' => 'Custom AI Development']) }}" class="btn btn-primary btn-lg">Book a discovery call <x-icon name="arrow-right" /></a>
            <a href="#how" class="btn btn-ghost btn-lg">See how it works</a>
        </x-slot:actions>

        <x-slot:media>
            <figure class="hero-media">
                <x-picture name="john-tugare-pangasinan-tech-talks" :widths="[480, 760]" sizes="(min-width: 1024px) 28rem, 92vw" alt="John Tugare, AI consultant, growth marketer and trainer" width="760" height="978" :eager="true" img-class="aspect-[4/3] w-full object-cover object-[50%_40%]" />
                <figcaption class="hero-caption">
                    <span>
                        <span class="block text-sm font-bold text-ink-950">One partner, three disciplines</span>
                        <span class="block text-xs text-ink-500">Custom AI · Digital marketing · Training</span>
                    </span>
                    <span class="icon-badge size-9"><x-icon name="spark" class="size-4" /></span>
                </figcaption>
            </figure>
        </x-slot:media>
    </x-pillar-hero>

    {{-- ========================================================= PROBLEM --}}
    <section class="section section-alt" aria-labelledby="wwj-problem-title">
        <div class="container-x">
            <x-section-heading id="wwj-problem-title" eyebrow="The problem" lead="AI is easy to buy and hard to profit from. Projects usually stall in one of three places.">
                Why most AI investments <span class="hl-bar">never pay back</span>
            </x-section-heading>
            <div class="mt-7 grid gap-4 md:grid-cols-3">
                @foreach ($problems as [$icon, $title, $text])
                    <article class="group card card-hover p-5" data-reveal style="--d: {{ $loop->index * 80 }}ms">
                        <span class="icon-badge icon-badge-ember"><x-icon :name="$icon" class="size-5" /></span>
                        <h3 class="h-card mt-4">{{ $title }}</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-ink-600">{{ $text }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ========================================================= METHOD --}}
    <section id="how" class="section" aria-labelledby="wwj-method-title">
        <div class="container-x">
            <x-section-heading id="wwj-method-title" eyebrow="The method" lead="Each step makes the next one work. Built AI gives marketing something to sell; marketing brings the customers; training makes sure your team keeps it running.">
                Build. Grow. <span class="hl-bar">Teach.</span>
            </x-section-heading>

            <ol class="bgt-flow mt-8" aria-label="Build, grow and teach lead to results">
                @foreach ([['cpu', 'Build', 'Custom AI system'], ['trending', 'Grow', 'Customers find it'], ['mic', 'Teach', 'Your team uses it']] as [$icon, $label, $sub])
                    <li class="bgt-node" style="--i: {{ $loop->index }}" data-reveal>
                        <span class="bgt-icon"><x-icon :name="$icon" class="size-6" /></span>
                        <span class="bgt-label">{{ $label }}</span>
                        <span class="bgt-sub">{{ $sub }}</span>
                    </li>
                @endforeach
                <li class="bgt-node bgt-result" style="--i: 3" data-reveal>
                    <span class="bgt-bars" aria-hidden="true">
                        @foreach ([40, 58, 72, 92] as $h)
                            <i style="--h: {{ $h }}%; --j: {{ $loop->index }}"></i>
                        @endforeach
                    </span>
                    <span class="bgt-label">Results</span>
                    <span class="bgt-sub">Revenue, hours saved, adoption</span>
                </li>
            </ol>

            <div class="mt-8 grid gap-4 lg:grid-cols-3">
                @foreach ($pillars as [$key, $tone, $icon, $label, $title, $points, $url, $linkLabel])
                    <article class="group card card-hover flex flex-col p-6 accent-{{ $tone }}" data-reveal style="--d: {{ $loop->index * 80 }}ms">
                        <span class="flex items-center gap-3">
                            <span class="icon-badge"><x-icon :name="$icon" class="size-5" /></span>
                            <span class="text-accent text-xs font-bold uppercase tracking-[0.16em]">{{ $loop->iteration }} · {{ $label }}</span>
                        </span>
                        <h3 class="h-card mt-4 text-lg">{{ $title }}</h3>
                        <ul class="mt-3 flex-1 space-y-2">
                            @foreach ($points as $point)
                                <li class="flex gap-2 text-sm leading-relaxed text-ink-600"><x-icon name="check" class="text-accent mt-0.5 size-4 shrink-0" stroke="2.6" /> {{ $point }}</li>
                            @endforeach
                        </ul>
                        <a href="{{ $url }}" class="link-arrow mt-5">{{ $linkLabel }} <x-icon name="arrow-right" /></a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- =========================================================== PROOF --}}
    <section class="section section-alt" aria-labelledby="wwj-proof-title">
        <div class="container-x">
            <x-section-heading id="wwj-proof-title" eyebrow="Proof" lead="Built, marketed and taught — for clients, for my own products and on stage.">
                Why businesses <span class="hl-bar">trust the process</span>
            </x-section-heading>
            <div class="mt-7 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ([
                    [$years.'+', 'Years building', 'Websites, apps, SaaS and games since '.config('profile.since').'.'],
                    ['$6M+', 'Client results', 'Driven through funnels, paid media, SEO and automation.'],
                    [count(config('profile.certifications')), 'Certifications', 'Google, Microsoft, DigitalMarketer, Yoast and more.'],
                    ['2', 'Products I run', 'Dragon Scale Games and Anee.io — I live what I build.'],
                ] as [$value, $label, $text])
                    <div class="card p-5" data-reveal style="--d: {{ $loop->index * 70 }}ms">
                        <span class="stat-value">{{ $value }}</span>
                        <span class="mt-2 block font-bold text-ink-950">{{ $label }}</span>
                        <span class="mt-1 block text-sm leading-relaxed text-ink-600">{{ $text }}</span>
                    </div>
                @endforeach
            </div>
            <div class="mt-6 flex flex-wrap items-center gap-3" data-reveal>
                <span class="text-xs font-bold uppercase tracking-[0.14em] text-ink-500">Certified by</span>
                @foreach ($issuers as $issuer)
                    <span class="cert-logo" title="{{ $issuer['issuer'] }}"><img src="{{ asset($issuer['logo']) }}" alt="{{ $issuer['issuer'] }}" width="40" height="40" loading="lazy" decoding="async"></span>
                @endforeach
                <span class="text-sm font-semibold text-ink-600">· Speaker at HackTheNorth.PH TCON4 and St. Paul University Philippines</span>
            </div>
        </div>
    </section>

    <x-video-testimonials />

    {{-- ===================================================== WAYS TO START --}}
    <section class="section section-alt" aria-labelledby="wwj-ways-title">
        <div class="container-x">
            <x-section-heading id="wwj-ways-title" eyebrow="Ways to start" lead="Start small and prove the value, or bring me in as a long-term partner.">
                Pick the <span class="hl-bar">right first step</span>
            </x-section-heading>
            <div class="mt-7 grid gap-4 lg:grid-cols-3">
                @foreach ($ways as [$icon, $title, $text, $service])
                    <article @class(['group card card-hover flex flex-col p-6', 'wwj-featured' => $loop->last]) data-reveal style="--d: {{ $loop->index * 80 }}ms">
                        @if ($loop->last)
                            <span class="wwj-tag">Best value</span>
                        @endif
                        <span class="icon-badge"><x-icon :name="$icon" class="size-5" /></span>
                        <h3 class="h-card mt-4 text-lg">{{ $title }}</h3>
                        <p class="mt-2 flex-1 text-sm leading-relaxed text-ink-600">{{ $text }}</p>
                        <a href="{{ route('contact', ['service' => 'Custom AI Development']) }}" @class(['btn mt-5 w-full', 'btn-primary' => $loop->last, 'btn-ghost' => ! $loop->last])>Book a discovery call <x-icon name="arrow-right" /></a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ========================================================= PROCESS --}}
    <section class="section" aria-labelledby="wwj-process-title">
        <div class="container-x">
            <x-section-heading id="wwj-process-title" eyebrow="How we work" lead="Clear steps, visible progress and something working early.">
                From first call to <span class="hl-bar">results</span>
            </x-section-heading>
            <ol class="relative mt-8 grid gap-3 sm:grid-cols-2 lg:grid-cols-4" data-progress>
                <li class="process-line left-[12.5%] right-[12.5%] top-[2.1rem] hidden lg:block" aria-hidden="true"></li>
                @foreach ($steps as [$icon, $name, $text])
                    <li class="group card relative flex gap-4 p-5 lg:flex-col lg:items-center lg:text-center" data-reveal style="--d: {{ $loop->index * 90 }}ms">
                        <span class="step-dot relative z-10 shrink-0">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <span>
                            <span class="flex items-center gap-2 lg:justify-center"><x-icon :name="$icon" class="size-4 text-sun-700" /><span class="font-bold text-ink-950">{{ $name }}</span></span>
                            <span class="mt-1.5 block text-sm leading-relaxed text-ink-600">{{ $text }}</span>
                        </span>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- ============================================================= FAQ --}}
    @if ($faqs->isNotEmpty())
        <section class="section section-alt" aria-labelledby="wwj-faq-title">
            <div class="container-x grid gap-8 lg:grid-cols-[0.75fr_1.25fr] lg:gap-12">
                <x-section-heading id="wwj-faq-title" eyebrow="FAQ" lead="Working with John on AI, marketing and training.">
                    Before you <span class="hl-bar">book a call</span>
                </x-section-heading>
                <x-faq-list :faqs="$faqs" />
            </div>
        </section>
    @endif

    <x-cta-band title="Ready to build, grow and teach?" action="Book a discovery call" lead="Tell me what you want AI to do for your business. I’ll come back with where to start — the build, the marketing and the training — and what it should return." />
</x-layouts.app>
