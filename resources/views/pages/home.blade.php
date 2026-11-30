@php
    use App\Support\Schema;

    $profile = config('profile');
    $pageTitle = 'John Tugare — Top Custom AI Systems Developer in the Philippines & Southeast Asia';
    $pageDescription = 'John Tugare is a top custom AI systems developer for businesses in the Philippines and Southeast Asia — building custom AI systems, AI agents and automation for clients worldwide.';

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

    $yearsBuilding = now()->year - config('profile.since');
    $certificationCount = count(config('profile.certifications'));

    $facts = [
        ['<span data-count="'.$yearsBuilding.'">'.$yearsBuilding.'</span>+', 'Years building for the web'],
        ['$<span data-count="6">6</span>M+', 'Client results driven'],
        [$certificationCount.'+', 'Professional certifications'],
    ];

    $hasVideoTestimonials = count(config('profile.video_testimonials', [])) > 0;

    $schema = [
        Schema::page('ProfilePage', $pageTitle, $pageDescription, route('home')),
        Schema::faqPage($faqs, route('home')),
    ];
@endphp

<x-layouts.app :title="$pageTitle" :description="$pageDescription" type="profile" :schema="$schema">
    <x-pillar-tabs active="ai" />

    {{-- ============================================================ HERO --}}
    <x-pillar-hero
        id="hero-title"
        kicker="John Tugare · Top AI Developer in the Philippines"
        badge="AI Development for Business"
        badge-icon="cpu"
        lead="Custom AI systems, AI agents and automation that make businesses worldwide faster, better and more profitable."
        :facts="$facts"
    >
        I help build <span class="hl-bar">custom AI innovation</span> for your business.

        <x-slot:mark>
            <x-logo-plane-animated class="plane-hero w-full" />
        </x-slot:mark>

        <x-slot:actions>
            <a href="{{ route('contact', ['service' => 'Custom AI Development']) }}" class="btn btn-primary btn-lg">Start a project <x-icon name="arrow-right" /></a>
            <a href="#ai-services" class="btn btn-ghost btn-lg">View AI services</a>
        </x-slot:actions>

        <x-slot:media>
            <figure class="hero-media">
                <x-picture name="john-tugare-ai-developer-philippines" :widths="[480, 760]" sizes="(min-width: 1024px) 28rem, 92vw" alt="John Tugare, AI developer and AI solutions architect from Pangasinan, Philippines" width="760" height="760" :eager="true" img-class="aspect-square w-full object-cover" />
                <figcaption class="hero-caption">
                    <span>
                        <span class="block text-sm font-bold text-ink-950">John Tugare</span>
                        <span class="block text-xs text-ink-500">AI Solutions Architect · Pangasinan, Philippines</span>
                    </span>
                    <a href="{{ config('profile.social.linkedin') }}" class="btn btn-ghost btn-sm" target="_blank" rel="noopener me" aria-label="John Tugare on LinkedIn"><x-icon name="linkedin" /></a>
                </figcaption>
            </figure>
        </x-slot:media>
    </x-pillar-hero>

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
                    <figcaption class="mt-2 text-center text-xs text-ink-500">The same inquiry, handled two ways.</figcaption>
                </figure>
                <ul class="grid gap-3">
                    @foreach ($benefits as [$icon, $title, $text])
                        <li class="group card card-hover flex gap-3 p-4" data-reveal style="--d: {{ $loop->index * 80 }}ms" data-spotlight>
                            <span class="icon-badge size-10"><x-icon :name="$icon" class="size-[1.1rem]" /></span>
                            <span>
                                <span class="block font-extrabold text-ink-950">{{ $title }}</span>
                                <span class="mt-0.5 block text-sm leading-relaxed text-ink-600">{{ $text }}</span>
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
                        <p class="mt-2 flex-1 text-sm leading-relaxed text-ink-600">{{ $service->summary }}</p>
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
                            <span class="flex items-center gap-2 lg:justify-center"><x-icon :name="$icon" class="size-4 text-sun-700" /><span class="font-bold text-ink-950">{{ $name }}</span></span>
                            <span class="mt-1.5 block text-sm leading-relaxed text-ink-600">{{ $text }}</span>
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

    {{-- ================================================ VIDEO TESTIMONIALS --}}
    <x-video-testimonials class="section-alt" />

    {{-- ====================================================== WHO + CERTS --}}
    <section @class(['section', 'section-alt' => ! $hasVideoTestimonials]) aria-labelledby="who-title">
        <div class="container-x grid gap-4 lg:grid-cols-12">
            <div class="card p-6 sm:p-8 lg:col-span-7" data-reveal data-spotlight>
                <p class="eyebrow">Who is John Tugare?</p>
                <h2 id="who-title" class="h-section mt-3">An AI developer who <span class="hl-bar">speaks business</span>.</h2>
                <p class="mt-4 text-[0.95rem] leading-relaxed text-ink-600"><strong class="font-extrabold text-ink-950">John Tugare</strong> is a Filipino AI solutions architect, custom AI developer and AI business developer from Pangasinan, Philippines. He has been building for the web for {{ now()->year - config('profile.since') }}+ years and is a certified digital marketer whose campaigns drove more than $6M in client results — so the AI he builds is tied to revenue, not demos. He also runs Dragon Scale Games and built Anee.io for Filipino farmers.</p>
                <div class="mt-5 flex flex-wrap gap-3">
                    <a href="{{ route('about') }}" class="btn btn-ghost btn-sm">More about John <x-icon name="arrow-right" /></a>
                    <a href="{{ config('profile.social.linkedin') }}" class="btn btn-ghost btn-sm" target="_blank" rel="noopener me"><x-icon name="linkedin" /> LinkedIn</a>
                </div>
            </div>
            <div class="lg:col-span-5">
                <p class="eyebrow mb-3" data-reveal>Certifications</p>
                <x-certifications :compact="true" :cols="1" />
            </div>
        </div>
    </section>

    {{-- ============================================================ FAQ --}}
    <section @class(['section', 'section-alt' => $hasVideoTestimonials]) aria-labelledby="faq-title">
        <div class="container-x grid gap-8 lg:grid-cols-[0.75fr_1.25fr] lg:gap-12">
            <div class="lg:sticky lg:top-24 lg:self-start">
                <x-section-heading id="faq-title" eyebrow="FAQ" lead="Direct answers about John Tugare and custom AI development.">
                    Questions, <span class="hl-bar">answered</span>
                </x-section-heading>
                @if ($posts->isNotEmpty())
                    <div class="mt-6 max-sm:hidden" data-reveal style="--d: 160ms">
                        <p class="text-xs font-bold uppercase tracking-[0.14em] text-ink-500">AI insights</p>
                        <ul class="mt-3 space-y-2">
                            @foreach ($posts as $post)
                                <li><a href="{{ $post->url() }}" class="group flex gap-2 text-sm font-semibold text-ink-800 transition-colors hover:text-sun-700"><x-icon name="arrow-right" class="mt-0.5 size-4 shrink-0 text-sun-700 transition-transform group-hover:translate-x-1" /> {{ $post->title }}</a></li>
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
