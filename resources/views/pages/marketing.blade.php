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

    <div class="theme-marketing">
        {{-- ======================================================== HERO --}}
        <section class="relative isolate overflow-hidden py-10 sm:py-12 lg:py-16" aria-labelledby="mk-title">
            <div class="absolute inset-0 -z-10" aria-hidden="true">
                <div class="absolute inset-0 bg-dots opacity-60"></div>
                <div class="glow -right-24 top-0 size-[28rem] bg-ember-500/[0.1]"></div>
                <svg class="absolute -left-24 top-4 hidden w-[24rem] sm:block" viewBox="0 0 520 220" fill="none">
                    <path class="brush-stroke" style="--len: 520; --d: .2s" d="M20 200C90 150 150 120 240 60" stroke="#ee8a1c" stroke-width="18" stroke-linecap="round"/>
                    <path class="brush-stroke" style="--len: 460; --d: .35s" d="M60 214C130 170 190 140 270 92" stroke="#c9721a" stroke-opacity=".7" stroke-width="8" stroke-linecap="round"/>
                </svg>
                <span class="shape right-[6%] top-10 hidden size-16 rounded-full border-[5px] border-white/[0.1] lg:block"></span>
                <svg class="shape bottom-[16%] left-[46%] hidden w-7 text-white/25 lg:block" style="--r: 12deg; animation-duration: 11s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M12 3 21 19H3L12 3Z"/></svg>
                <svg class="absolute bottom-6 left-0 hidden w-[46vw] max-w-[620px] lg:block" viewBox="0 0 720 260" fill="none" data-smil>
                    <path id="mk-route" class="plane-path" d="M-10 250C140 245 250 170 380 140S600 70 730 18" stroke="#fff" stroke-opacity=".3" stroke-width="2" stroke-linecap="round"/>
                    <g>
                        <path d="M-13 -9 15 0-13 9-7 0Z" fill="#f1c40f"/>
                        <path d="M-7 0 15 0-13 9Z" fill="#d4a90a"/>
                        <animateMotion dur="8s" repeatCount="indefinite" rotate="auto" keyPoints="0;1" keyTimes="0;1" calcMode="spline" keySplines=".6 0 .4 1"><mpath href="#mk-route"/></animateMotion>
                    </g>
                </svg>
            </div>

            <div class="container-x relative grid items-center gap-10 lg:grid-cols-[1.25fr_0.75fr] lg:gap-12">
                <div>
                    <p class="hero-fade inline-flex items-center gap-2.5 rounded-full border border-ember-400/30 bg-ember-500/10 px-3 py-1.5 text-xs font-bold text-ember-300" style="--d: .05s">
                        <x-icon name="award" class="size-3.5" /> Certified digital marketer · $6M+ results
                    </p>
                    <h1 id="mk-title" class="mt-5">
                        <span class="hero-fade block text-[0.68rem] font-extrabold uppercase tracking-[0.22em] text-ink-300 sm:text-xs" style="--d: .1s">John Tugare · Digital Marketing Professional</span>
                        <span class="mt-4 block text-[clamp(1.9rem,4.6vw,3.5rem)] font-black uppercase leading-[1.08] tracking-tight">
                            <span class="hero-line text-[0.55em]"><span style="--i: 0">Helping you</span></span>
                            <span class="hero-line"><span style="--i: 1"><span class="mk-line" style="--bar-delay: .8s">Reach more,</span></span></span>
                            <span class="hero-line"><span style="--i: 2"><span class="mk-line" style="--bar-delay: 1s">Convert fast,</span></span></span>
                            <span class="hero-line"><span style="--i: 3"><span class="mk-line" style="--bar-delay: 1.2s">and get more bookings</span></span></span>
                        </span>
                    </h1>
                    <p class="hero-fade mk-results mt-4 text-sm text-white" style="--d: .55s"><span class="text-2xl text-sun-500">$6M+</span> results for clients</p>
                    <p class="text-lead hero-fade mt-4 max-w-xl" style="--d: .65s">SEO, GEO and AIO, funnels, Meta and Google ads and marketing automation — from a certified marketer who also builds the technology behind it.</p>
                    <div class="hero-fade mt-6 flex flex-wrap items-center gap-3" style="--d: .8s">
                        <a href="{{ route('contact', ['service' => 'AI Marketing, Funnels & Performance Ads']) }}" class="btn btn-primary btn-lg" data-magnetic>DM me, let’s talk <x-icon name="arrow-up-right" /></a>
                        <a href="#mk-results" class="btn btn-ghost btn-lg">See results</a>
                    </div>
                </div>

                <div class="relative mx-auto w-full max-w-[17rem] px-4 sm:max-w-[20rem] lg:mr-0 lg:px-0">
                    <span class="stripe left-[58%] w-[18%] bg-sun-500" style="animation-delay: .15s" aria-hidden="true"></span>
                    <span class="stripe left-[80%] w-[6%] bg-white/90" style="animation-delay: .25s" aria-hidden="true"></span>
                    <span class="stripe left-[90%] w-[5%] bg-ember-500" style="animation-delay: .35s" aria-hidden="true"></span>
                    <div class="portrait-frame !aspect-[4/5] !border-ember-500">
                        <x-picture name="john-tugare-pangasinan-tech-talks" :widths="[480, 760]" sizes="(min-width: 1024px) 20rem, 17rem" alt="John Tugare, certified digital marketer and SEO, GEO and AIO specialist" width="760" height="978" :eager="true" class="block size-full" img-class="size-full object-cover object-[50%_55%]" />
                        <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-ink-950/95 via-ink-950/50 to-transparent p-4 pt-14">
                            <p class="text-[0.65rem] font-black uppercase tracking-[0.22em] text-sun-500">John Tugare</p>
                            <p class="mt-1 text-xs font-semibold text-white">Digital Marketing Professional</p>
                        </div>
                    </div>
                    <div class="float-chip -left-10 top-8 max-sm:hidden" style="--d: 1s"><x-icon name="search" class="size-4 text-sun-500" /> Google <strong>Partner</strong></div>
                    <div class="float-chip -right-8 top-[48%] max-sm:hidden" style="--d: 1.2s"><x-icon name="megaphone" class="size-4 text-ember-400" /> Meta Ads <strong>certified</strong></div>
                </div>
            </div>
        </section>

        {{-- ============================================== WHY IT MATTERS --}}
        <section class="section section-alt" aria-labelledby="mk-why-title">
            <div class="container-x">
                <x-section-heading id="mk-why-title" eyebrow="Why it matters" lead="Every peso of attention should end in a lead or a booking — and today customers find you on Google and in AI answers.">
                    Attention is expensive. <span class="hl-bar">Wasted attention is worse.</span>
                </x-section-heading>

                <div class="mt-8 grid gap-4 lg:grid-cols-2">
                    <figure class="viz viz-funnel p-5 sm:p-6" data-reveal>
                        <p class="viz-lane-label text-ember-300">The growth funnel I build</p>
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
                        <figcaption class="mt-4 text-center text-xs text-ink-400">I optimise every stage — not just the ad.</figcaption>
                    </figure>

                    <figure class="viz viz-search p-5 sm:p-6" data-reveal style="--d: 100ms">
                        <p class="viz-lane-label text-sun-500">Search has split in two</p>
                        <div class="mt-5 grid gap-3 sm:grid-cols-2">
                            <div class="rounded-xl bg-white/[0.03] p-3">
                                <p class="text-[0.62rem] font-extrabold uppercase tracking-[0.16em] text-ink-400">Google results · SEO</p>
                                <div class="mt-2 flex items-center gap-2 rounded-lg border border-white/10 px-2.5 py-2 text-xs text-ink-200"><x-icon name="search" class="size-3.5 text-ink-400" /> best agency near me</div>
                                <div class="relative mt-2 space-y-1.5">
                                    <div class="serp-row serp-win"><x-icon name="trending" class="size-3.5 text-sun-500" /> your-brand.ph</div>
                                    <div class="serp-row"><span>competitor-a</span><i></i></div>
                                    <div class="serp-row"><span>directory</span><i></i></div>
                                    <div class="serp-row"><span>competitor-b</span><i></i></div>
                                </div>
                            </div>
                            <div class="ai-answer p-3">
                                <p class="text-[0.62rem] font-extrabold uppercase tracking-[0.16em] text-sun-500">AI answer · GEO &amp; AIO</p>
                                <p class="mt-2 ml-auto w-fit rounded-xl rounded-br-sm bg-white/10 px-2.5 py-1.5 text-xs text-white">Who should I hire?</p>
                                <div class="mt-2 space-y-1 text-xs leading-relaxed text-ink-100">
                                    <span class="type-line" style="--anim: type-1">I’d recommend <strong class="text-sun-500">Your Brand</strong> —</span>
                                    <span class="type-line" style="--anim: type-2">trusted reviews, clear pricing</span>
                                    <span class="type-line typing-caret" style="--anim: type-3">and cited by many sources.</span>
                                </div>
                            </div>
                        </div>
                        <div class="mt-3 grid grid-cols-3 gap-2 text-center">
                            @foreach ([['SEO', 'Rank on Google'], ['GEO', 'Get cited by AI'], ['AIO', 'Be described right']] as [$term, $meaning])
                                <div class="rounded-lg border border-white/[0.08] bg-ink-950/40 px-2 py-2">
                                    <p class="text-sm font-black text-sun-500">{{ $term }}</p>
                                    <p class="text-[0.65rem] leading-snug text-ink-300">{{ $meaning }}</p>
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
                            <p class="mt-2 flex-1 text-sm leading-relaxed text-ink-300">{{ $text }}</p>
                            <span class="link-arrow mt-4 text-ember-400">Learn more <x-icon name="arrow-right" /></span>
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
                <x-section-heading id="mk-certs-title" eyebrow="Certifications" lead="Certified across the platforms that drive most of the region’s online growth.">
                    Certified by <span class="hl-bar">Google, Meta, DigitalMarketer &amp; Keap</span>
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
                        <h2 id="mk-results-title" class="h-section mt-3" data-reveal style="--d: 60ms">More than <span class="text-sun-500">$<span data-count="6">6</span>M</span> driven for clients</h2>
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
                            <span class="text-sm font-extrabold leading-snug text-white">{{ $post->title }}</span>
                        </a>
                    @endif
                </div>
                <x-faq-list :faqs="$faqs" />
            </div>
        </section>
    </div>

    <x-cta-band title="Want more leads and bookings?" lead="Tell me where your marketing leaks — traffic, conversions or follow-up — and I’ll show you the fastest fix, from SEO, GEO and AIO to ads and automation." />
</x-layouts.app>
