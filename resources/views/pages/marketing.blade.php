@php
    use App\Support\Schema;

    $pageTitle = 'Digital Marketing — Top SEO, GEO & AIO Specialist in the Philippines | John Tugare';
    $pageDescription = 'Certified digital marketer John Tugare helps businesses reach more, convert faster and get more bookings — SEO, GEO and AIO, funnels, Meta and Google ads and automation behind $6M+ in client results.';

    $funnel = [
        ['Reach', 100, 'SEO, GEO, AIO & paid ads'],
        ['Clicks', 80, 'Offers, copy & creative'],
        ['Leads', 60, 'Landing pages & funnels'],
        ['Bookings', 42, 'Automation & follow-up'],
    ];

    $capabilities = [
        ['search', 'SEO, GEO & AIO', 'Rank on Google and get cited by ChatGPT, Gemini, Claude and Perplexity.', route('services.show', 'seo-geo-aio')],
        ['megaphone', 'Meta & Google Ads', 'Strategy, creative testing and media buying tied to bookings, not vanity metrics.', route('services.show', 'ai-marketing-growth')],
        ['target', 'Funnels & landing pages', 'Direct-response funnels engineered and A/B tested for conversion.', route('services.show', 'ai-marketing-growth')],
        ['bot', 'Automation & CRM', 'Infusionsoft (Keap) and email automation that nurtures every lead.', route('contact', ['service' => 'AI Marketing, Funnels & Performance Ads'])],
    ];

    $yearsInDigital = now()->year - config('profile.since');

    $facts = [
        ['$<span data-count="6">6</span>M+', 'Client results driven'],
        [count(config('profile.certifications')), 'Professional certifications'],
        ['<span data-count="'.$yearsInDigital.'">'.$yearsInDigital.'</span>+', 'Years in digital'],
    ];

    $schema = [
        Schema::page('WebPage', $pageTitle, $pageDescription, route('marketing'), ['about' => ['@id' => Schema::id('person')]]),
        Schema::breadcrumbs([['Digital Marketing', route('marketing')]]),
    ];

    if ($faqs->isNotEmpty()) {
        $schema[] = Schema::faqPage($faqs, route('marketing'));
    }
@endphp

<x-layouts.app :title="$pageTitle" :description="$pageDescription" :schema="$schema">
    <x-pillar-tabs active="marketing" />

    <div class="theme-marketing accent-ember">
        {{-- ======================================================== HERO --}}
        <x-pillar-hero
            id="mk-title"
            kicker="John Tugare · Digital Marketing Professional"
            badge="Certified digital marketer · SEO, GEO & AIO"
            badge-icon="award"
            lead="SEO, GEO and AIO, funnels, Meta and Google ads and marketing automation — from a certified marketer who also builds the technology behind it."
            :facts="$facts"
        >
            Helping you reach more, convert faster and <span class="hl-bar">get more bookings.</span>

            <x-slot:actions>
                <a href="{{ route('contact', ['service' => 'AI Marketing, Funnels & Performance Ads']) }}" class="btn btn-accent btn-lg">Start a project <x-icon name="arrow-right" /></a>
                <a href="#mk-results" class="btn btn-ghost btn-lg">See results</a>
            </x-slot:actions>

            <x-slot:media>
                <figure class="hero-media">
                    <x-picture name="john-tugare-pangasinan-tech-talks" :widths="[480, 760]" sizes="(min-width: 1024px) 28rem, 92vw" alt="John Tugare, certified digital marketer and SEO, GEO and AIO specialist" width="760" height="978" :eager="true" img-class="aspect-square w-full object-cover object-[50%_45%]" />
                    <figcaption class="hero-caption">
                        <span>
                            <span class="block text-sm font-bold text-ink-950">John Tugare</span>
                            <span class="block text-xs text-ink-500">Google, DigitalMarketer, Yoast &amp; Meta-ads certified</span>
                        </span>
                        <span class="icon-badge size-9"><x-icon name="award" class="size-4" /></span>
                    </figcaption>
                </figure>
            </x-slot:media>
        </x-pillar-hero>

        {{-- ============================================== WHY IT MATTERS --}}
        <section class="section section-alt" aria-labelledby="mk-why-title">
            <div class="container-x">
                <x-section-heading id="mk-why-title" eyebrow="Why it matters" lead="Every peso of attention should end in a lead or a booking — and today customers find you on Google and in AI answers.">
                    Attention is expensive. <span class="hl-bar">Wasted attention is worse.</span>
                </x-section-heading>

                <div class="mt-8 grid gap-4 lg:grid-cols-2">
                    <figure class="viz viz-funnel p-5 sm:p-6" data-reveal>
                        <p class="viz-lane-label text-ember-700">The growth funnel I build</p>
                        <div class="relative mt-5 space-y-2.5">
                            @foreach ([[-30, 0], [10, .9], [32, 1.8], [-8, 2.5]] as [$x, $d])
                                <span class="funnel-drop" style="--x: {{ $x }}px; --d: {{ $d }}s" aria-hidden="true"></span>
                            @endforeach
                            @foreach ($funnel as [$stage, $width, $tactic])
                                <div class="funnel-row">
                                    <div class="funnel-bar" style="--w: {{ $width }}%; --d: {{ $loop->index * 150 }}ms">{{ $stage }}</div>
                                    <span class="funnel-tactic">{{ $tactic }}</span>
                                </div>
                            @endforeach
                        </div>
                        <figcaption class="mt-4 text-center text-xs text-ink-500">I optimise every stage — not just the ad.</figcaption>
                    </figure>

                    <figure class="viz viz-search p-5 sm:p-6" data-reveal style="--d: 100ms">
                        <p class="viz-lane-label text-sun-700">Search has split in two</p>
                        <div class="mt-5 grid gap-3 sm:grid-cols-2">
                            <div class="rounded-xl bg-ink-950/[0.03] p-3">
                                <p class="text-[0.62rem] font-extrabold uppercase tracking-[0.16em] text-ink-500">Google results · SEO</p>
                                <div class="mt-2 flex items-center gap-2 rounded-lg border border-ink-950/10 px-2.5 py-2 text-xs text-ink-800"><x-icon name="search" class="size-3.5 text-ink-500" /> best agency near me</div>
                                <div class="relative mt-2 space-y-1.5">
                                    <div class="serp-row serp-win"><x-icon name="trending" class="size-3.5 text-sun-700" /> your-brand.ph</div>
                                    <div class="serp-row"><span>competitor-a</span><i></i></div>
                                    <div class="serp-row"><span>directory</span><i></i></div>
                                    <div class="serp-row"><span>competitor-b</span><i></i></div>
                                </div>
                            </div>
                            <div class="ai-answer p-3">
                                <p class="text-[0.62rem] font-extrabold uppercase tracking-[0.16em] text-sun-700">AI answer · GEO &amp; AIO</p>
                                <p class="mt-2 ml-auto w-fit rounded-xl rounded-br-sm bg-ink-950/10 px-2.5 py-1.5 text-xs text-ink-950">Who should I hire?</p>
                                <div class="mt-2 space-y-1 text-xs leading-relaxed text-ink-900">
                                    <span class="type-line" style="--anim: type-1">I’d recommend <strong class="text-sun-700">Your Brand</strong> —</span>
                                    <span class="type-line" style="--anim: type-2">trusted reviews, clear pricing</span>
                                    <span class="type-line typing-caret" style="--anim: type-3">and cited by many sources.</span>
                                </div>
                            </div>
                        </div>
                        <div class="mt-3 grid grid-cols-3 gap-2 text-center">
                            @foreach ([['SEO', 'Rank on Google'], ['GEO', 'Get cited by AI'], ['AIO', 'Be described right']] as [$term, $meaning])
                                <div class="rounded-lg border border-ink-950/[0.08] bg-night-800 px-2 py-2">
                                    <p class="text-sm font-black text-sun-700">{{ $term }}</p>
                                    <p class="text-[0.65rem] leading-snug text-ink-600">{{ $meaning }}</p>
                                </div>
                            @endforeach
                        </div>
                    </figure>
                </div>
            </div>
        </section>

        {{-- ====================================================== SERVICES --}}
        <section class="section" aria-labelledby="mk-services-title">
            <div class="container-x">
                <x-section-heading id="mk-services-title" eyebrow="What I do" lead="Strategy, execution and the technology to automate it — under one roof.">
                    Marketing that turns into <span class="hl-bar">bookings</span>
                </x-section-heading>
                <div class="mt-7 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($capabilities as [$icon, $title, $text, $url])
                        <a href="{{ $url }}" class="group card card-hover flex flex-col p-5" data-reveal style="--d: {{ $loop->index * 70 }}ms" data-spotlight>
                            <span class="icon-badge icon-badge-ember"><x-icon :name="$icon" class="size-5" /></span>
                            <h3 class="h-card mt-4">{{ $title }}</h3>
                            <p class="mt-2 flex-1 text-sm leading-relaxed text-ink-600">{{ $text }}</p>
                            <span class="link-arrow mt-4 text-ember-700">Learn more <x-icon name="arrow-right" /></span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- =============================================== WEB DEVELOPMENT --}}
        <section id="websites" class="section section-alt" aria-labelledby="mk-web-title">
            <div class="container-x">
                <x-section-heading id="mk-web-title" eyebrow="Web development" lead="A few of the websites and online stores I’ve designed and developed — from a La Union beach resort to a veterinary dental supply store.">
                    Websites built to <span class="hl-bar">sell</span>
                </x-section-heading>
                <x-web-showcase class="mt-7" />
            </div>
        </section>

        {{-- ================================================ CERTIFICATIONS --}}
        <section class="section" aria-labelledby="mk-certs-title">
            <div class="container-x">
                <x-section-heading id="mk-certs-title" eyebrow="Certifications" lead="11 certifications across search, social, e-commerce, analytics and Meta ads — including AdsLevelUp and New Skills Academy for Facebook and Instagram advertising.">
                    Certified by <span class="hl-bar">Google, Microsoft, DigitalMarketer &amp; Yoast</span>
                </x-section-heading>
                <x-certifications class="mt-7" />
            </div>
        </section>

        {{-- ======================================================= RESULTS --}}
        <section id="mk-results" class="section section-alt" aria-labelledby="mk-results-title">
            <div class="container-x">
                <div class="grid gap-6 lg:grid-cols-[0.8fr_1.2fr] lg:items-end">
                    <div>
                        <p class="eyebrow" data-reveal>Results</p>
                        <h2 id="mk-results-title" class="h-section mt-3" data-reveal style="--d: 60ms">More than <span class="hl-bar">$<span data-count="6">6</span>M</span> driven for clients</h2>
                    </div>
                    <p class="text-lead" data-reveal style="--d: 120ms">Through WeHelp Digital and freelance engagements — funnels, paid media, SEO and automation measured against bookings and sales.</p>
                </div>
                <div class="mt-7 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($projects as $project)
                        <x-project-card :project="$project" :index="$loop->index" />
                    @endforeach
                </div>
            </div>
        </section>

        {{-- =========================================================== FAQ --}}
        <section class="section" aria-labelledby="mk-faq-title">
            <div class="container-x grid gap-8 lg:grid-cols-[0.75fr_1.25fr] lg:gap-12">
                <div>
                    <x-section-heading id="mk-faq-title" eyebrow="FAQ" lead="Digital marketing, SEO, GEO and AIO — answered.">
                        Marketing, <span class="hl-bar">answered</span>
                    </x-section-heading>
                    @if ($post)
                        <a href="{{ $post->url() }}" class="group card card-hover mt-6 flex items-center gap-3 p-4" data-reveal data-spotlight>
                            <span class="icon-badge icon-badge-ember size-10"><x-icon name="book" class="size-[1.1rem]" /></span>
                            <span class="text-sm font-extrabold leading-snug text-ink-950">{{ $post->title }}</span>
                        </a>
                    @endif
                </div>
                <x-faq-list :faqs="$faqs" />
            </div>
        </section>
    </div>

    <x-cta-band title="Want more leads and bookings?" lead="Tell me where your marketing leaks — traffic, conversions or follow-up — and I’ll show you the fastest fix, from SEO, GEO and AIO to ads and automation." />
</x-layouts.app>
