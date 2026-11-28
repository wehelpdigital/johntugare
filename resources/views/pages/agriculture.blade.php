@php
    use App\Support\Schema;

    $anee = config('profile.anee');
    $aneeUrl = config('profile.ventures.anee.url');
    $pageTitle = 'Agricultural Technology — John Tugare, Farmer & Creator of Anee.io';
    $pageDescription = 'John Tugare farms in Pangasinan, runs field trials that combine agronomy, experimentation and technology, and built Anee.io — the AI farm management app for Filipino farmers.';

    $schema = [
        Schema::page('WebPage', $pageTitle, $pageDescription, route('agriculture'), ['about' => [['@id' => Schema::id('person')], ['@id' => Schema::id('anee-io')]]]),
        Schema::breadcrumbs([['Agricultural Technology', route('agriculture')]]),
    ];

    if ($faqs->isNotEmpty()) {
        $schema[] = Schema::faqPage($faqs, route('agriculture'));
    }

    $risks = [
        ['bug', 'Pests & diseases', 'Caught late, they wipe out a season.', 'Anee knows 229 pests and diseases and flags risk early.'],
        ['wind', 'Typhoons & lodging', 'One storm can flatten a field.', 'Weather-smart timing and anti-lodging protocols.'],
        ['droplet', 'Drought & floods', 'Water at the wrong time wastes money.', 'Irrigation planned around the forecast.'],
        ['coins', 'Guesswork costs', 'Labour and inputs are rarely tracked.', 'Every peso and worker recorded per season.'],
    ];

    $stages = [['Land prep', 0], ['Transplant', 22], ['Tillering', 45], ['Flowering', 70], ['Harvest', 100]];

    $alerts = [
        ['rain', 'Rain tomorrow — skip irrigation', '0s'],
        ['bug', 'Stem borer risk — check Lot 2', '2.5s'],
        ['sprout', 'Day 30 — apply fertilizer', '5s'],
    ];

    $lessons = [
        ['sprout', 'Start with the protocol', 'A proven cropping protocol, mapped by days after sowing, comes before any algorithm.'],
        ['map-pin', 'Design for the field', 'Big buttons, printouts, Taglish and GCash — built for farmers, not boardrooms.'],
        ['chart', 'Measure everything', 'Field trials turn opinions into evidence neighbouring farmers can see.'],
        ['spark', 'Then add AI', 'Once activities, inputs and results are recorded, AI can advise on timing, pests and weather.'],
    ];
@endphp

<x-layouts.app :title="$pageTitle" :description="$pageDescription" :schema="$schema">
    <x-pillar-tabs active="agriculture" />

    <div class="theme-agri">
        {{-- ======================================================== HERO --}}
        <section class="anee-card relative !rounded-none !shadow-none" aria-labelledby="agri-title">
            <x-picture name="anee-io-farmers-planting-rice" :widths="[800, 1200]" sizes="100vw" alt="" width="1200" height="896" :eager="true" class="contents" img-class="anee-bg" />
            <div class="anee-shade" aria-hidden="true"></div>
            <div class="anee-glow" aria-hidden="true"></div>
            <div class="container-x grid items-center gap-10 py-10 sm:py-14 lg:grid-cols-[1.15fr_0.85fr] lg:py-16">
                <div>
                    <span class="anee-chip hero-fade" style="--d: .05s">
                        <svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 2a1 1 0 011 1v1.07A6 6 0 0116 10c0 4-3 6-6 8-3-2-6-4-6-8a6 6 0 015-5.93V3a1 1 0 011-1z"/></svg>
                        Agricultural technology · Farmer &amp; builder
                    </span>
                    <h1 id="agri-title" class="agri-h1 hero-fade mt-4" style="--d: .15s">
                        I farm. That’s why I built
                        <span class="anee-mark"><span class="anee-shimmer">Anee.io</span><svg class="anee-mark-line" viewBox="0 0 300 24" preserveAspectRatio="none" aria-hidden="true"><path d="M6 13 Q 150 27, 294 5"/></svg></span>
                    </h1>
                    <p class="anee-lede hero-fade mt-5" style="--d: .3s">My work in Pangasinan combines <strong>agronomy, experimentation and technology</strong>. Anee.io is the farm app I wish every Filipino farmer had: plan the season by day count, track every peso and worker, and ask Anee — an AI farm technician — what to do next.</p>
                    <div class="hero-fade mt-6 flex flex-wrap gap-3" style="--d: .45s">
                        <a href="{{ $aneeUrl }}" class="anee-btn" target="_blank" rel="noopener">Try Anee.io free <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5-5 5M6 12h12"/></svg></a>
                        <a href="#field" class="anee-btn anee-btn-outline">My field trials</a>
                    </div>
                    <ul class="anee-trust hero-fade mt-5" style="--d: .55s">
                        @foreach (['Free forever on Libre', 'Palay, mais & gulay', 'Built by a farmer'] as $item)
                            <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>{{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
                <div class="hero-fade mx-auto max-sm:hidden" style="--d: .3s">
                <figure class="anee-phone" aria-label="The Anee Auto screen in the Anee.io app">
                    <div class="anee-phone-screen">
                        <x-picture name="anee-io-app-anee-auto-screen" :widths="[420]" sizes="13rem" alt="Anee Auto planning a wet-season palay crop in the Anee.io app" width="420" height="910" img-class="size-full object-cover object-top" />
                    </div>
                    <figcaption class="anee-cue"><img src="{{ asset('images/anee-io-anee-avatar-80.webp') }}" alt="" width="80" height="80" loading="lazy"> Anee Auto, your day</figcaption>
                </figure>
                </div>
            </div>
        </section>

        {{-- ============================================== WHY IT MATTERS --}}
        <section class="py-12 lg:py-16" aria-labelledby="agri-why-title">
            <div class="container-x">
                <span class="anee-chip" data-reveal>Why it matters</span>
                <h2 id="agri-why-title" class="agri-h2 mt-4 max-w-2xl" data-reveal style="--d: 60ms">Every season is a <span class="anee-shimmer">high-stakes bet.</span></h2>
                <p class="agri-text mt-3 max-w-2xl" data-reveal style="--d: 120ms">Weather, pests and prices decide whether a farm family has a good year. The right advice on the right day changes the outcome.</p>

                <div class="mt-8 grid gap-4 lg:grid-cols-[1.2fr_0.8fr]">
                    <figure class="viz viz-crop p-5 sm:p-6" data-reveal>
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <p class="viz-lane-label text-[#a8cc7e]">One rice season with Anee</p>
                            <div class="flex gap-1.5" aria-hidden="true">
                                @foreach (['sun', 'sun', 'rain', 'rain', 'sun', 'wind', 'sun'] as $w)
                                    <span class="grid size-7 place-items-center rounded-lg bg-white/[0.06] {{ $w === 'rain' ? 'text-sky-300' : ($w === 'wind' ? 'text-ink-200' : 'text-[#f5c518]') }}"><x-icon :name="$w" class="size-4" /></span>
                                @endforeach
                            </div>
                        </div>

                        <svg viewBox="0 0 600 170" class="mt-4" role="img" aria-label="Rice plants growing over a season">
                            <defs>
                                <linearGradient id="agri-soil" x1="0" x2="0" y1="0" y2="1"><stop offset="0" stop-color="#3b2a17"/><stop offset="1" stop-color="#1f160c"/></linearGradient>
                            </defs>
                            <rect x="0" y="140" width="600" height="30" rx="8" fill="url(#agri-soil)"/>
                            <rect x="0" y="134" width="600" height="8" fill="#5f8fbf" opacity=".35"/>
                            @foreach ([40, 120, 200, 280, 360, 440, 520] as $i => $x)
                                <g class="crop-sway" style="animation-delay: {{ $i * 0.3 }}s">
                                    <g class="crop-grow" style="animation-delay: {{ $i * 0.12 }}s">
                                        <path d="M{{ $x + 20 }} 140 C {{ $x + 18 }} 100, {{ $x + 8 }} 70, {{ $x - 4 }} 40" stroke="#6b9f3d" stroke-width="4" fill="none" stroke-linecap="round"/>
                                        <path d="M{{ $x + 20 }} 140 C {{ $x + 22 }} 95, {{ $x + 30 }} 65, {{ $x + 44 }} 36" stroke="#86b556" stroke-width="4" fill="none" stroke-linecap="round"/>
                                        <path d="M{{ $x + 20 }} 140 C {{ $x + 20 }} 100, {{ $x + 20 }} 60, {{ $x + 20 }} 22" stroke="#a8cc7e" stroke-width="4" fill="none" stroke-linecap="round"/>
                                        <path d="M{{ $x + 20 }} 28 q 10 4 14 16" stroke="#f5c518" stroke-width="5" fill="none" stroke-linecap="round" opacity=".9"/>
                                    </g>
                                </g>
                            @endforeach
                        </svg>

                        <div class="relative mt-3 h-2 rounded-full bg-white/10" aria-hidden="true">
                            <span class="season-fill absolute inset-0 rounded-full bg-gradient-to-r from-[#6b9f3d] to-[#f5c518]"></span>
                        </div>
                        <ol class="mt-2 grid grid-cols-5 text-center text-[0.62rem] font-bold text-[#c9d6bd] sm:text-xs">
                            @foreach ($stages as [$stage, $pos])
                                <li>{{ $stage }}</li>
                            @endforeach
                        </ol>

                        <div class="mt-5 grid gap-2 sm:grid-cols-3">
                            @foreach ($alerts as [$icon, $text, $delay])
                                <p class="anee-alert" style="--d: {{ $delay }}"><img src="{{ asset('images/anee-io-anee-avatar-80.webp') }}" alt="" width="80" height="80" loading="lazy"> {{ $text }}</p>
                            @endforeach
                        </div>
                        <figcaption class="mt-3 text-center text-xs text-[#9fb08f]">Anee watches the field and the weather, then says what to do — and when.</figcaption>
                    </figure>

                    <ul class="grid gap-3">
                        @foreach ($risks as [$icon, $title, $problem, $help])
                            <li class="agri-panel flex gap-3 p-4" data-reveal style="--d: {{ $loop->index * 70 }}ms">
                                <span class="agri-icon shrink-0"><x-icon :name="$icon" stroke="2.2" /></span>
                                <span>
                                    <span class="block font-extrabold text-white">{{ $title }}</span>
                                    <span class="block text-sm text-[#9fb08f]">{{ $problem }}</span>
                                    <span class="mt-1 flex gap-1.5 text-sm font-semibold text-[#a8cc7e]"><x-icon name="check" class="mt-0.5 size-4 shrink-0" stroke="2.6" /> {{ $help }}</span>
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </section>

        {{-- ========================================================= FIELD --}}
        <section id="field" class="py-12 lg:py-16" style="background: rgb(255 255 255 / 0.02)" aria-labelledby="field-title">
            <div class="container-x grid items-center gap-8 lg:grid-cols-2">
                <div class="grid grid-cols-2 gap-3" data-reveal="left">
                    <figure class="agri-panel self-start overflow-hidden">
                        <x-picture name="john-tugare-ai-developer-philippines" :widths="[480, 760]" sizes="(min-width: 1024px) 24vw, 46vw" alt="John Tugare in his rice field in Pangasinan" width="760" height="760" img-class="aspect-square w-full object-cover" />
                    </figure>
                    <figure class="agri-panel mt-8 self-start overflow-hidden">
                        <x-picture name="john-tugare-farm-irrigation-pangasinan" :widths="[640, 960]" sizes="(min-width: 1024px) 24vw, 46vw" alt="Irrigation pump beside a harvested rice field in Pangasinan" width="960" height="960" img-class="aspect-square w-full object-cover" />
                    </figure>
                </div>
                <div data-reveal="right">
                    <span class="anee-chip">Agronomy + Experimentation + Technology</span>
                    <h2 id="field-title" class="agri-h2 mt-4">Out in the rice fields of Pangasinan</h2>
                    <div class="agri-text mt-4 space-y-3 text-[0.98rem]">
                        <p>Pangasinan is one of the Philippines’ major rice-growing provinces, and farming is close to home for me. I run field trials that compare technology-supported cropping protocols with traditional practice — the kind where a structured protocol produces denser stands and plants that stay upright when neighbouring fields lodge after strong winds.</p>
                        <p>Those seasons showed me how farms really run: schedules in notebooks, workers coordinated by text, costs guessed instead of tracked. Anee.io is my answer.</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- =========================================================== ANEE --}}
        <section class="py-12 lg:py-16" aria-labelledby="anee-title">
            <div class="container-x">
                <span class="anee-chip" data-reveal>anee.io</span>
                <h2 id="anee-title" class="agri-h2 mt-4 max-w-2xl" data-reveal style="--d: 60ms">{{ $anee['tagline'] }}</h2>
                <p class="agri-text mt-3 max-w-3xl" data-reveal style="--d: 120ms">{{ $anee['description'] }}</p>
                <ul class="mt-7 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($anee['features'] as $feature)
                        <li class="agri-panel flex gap-3 p-4 text-sm font-semibold text-white" data-reveal style="--d: {{ $loop->index * 50 }}ms"><x-icon name="check" class="mt-0.5 size-4 shrink-0 text-[#f5c518]" stroke="2.6" /> {{ $feature }}</li>
                    @endforeach
                </ul>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ $aneeUrl }}" class="anee-btn" target="_blank" rel="noopener">Visit anee.io <x-icon name="external" /></a>
                    @if ($project)
                        <a href="{{ $project->url() }}" class="anee-btn anee-btn-outline">Read the case study</a>
                    @endif
                </div>
            </div>
        </section>

        {{-- ======================================================= LESSONS --}}
        <section class="py-12 lg:py-16" style="background: rgb(255 255 255 / 0.02)" aria-labelledby="lessons-title">
            <div class="container-x">
                <span class="anee-chip" data-reveal>What farming taught me about technology</span>
                <h2 id="lessons-title" class="agri-h2 mt-4" data-reveal style="--d: 60ms">Lessons from the field</h2>
                <div class="mt-7 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($lessons as [$icon, $title, $text])
                        <article class="agri-panel flex gap-4 p-5 sm:block" data-reveal style="--d: {{ $loop->index * 70 }}ms">
                            <span class="agri-icon shrink-0"><x-icon :name="$icon" stroke="2.2" /></span>
                            <div>
                                <h3 class="text-lg sm:mt-4">{{ $title }}</h3>
                                <p class="mt-1 text-sm leading-relaxed text-[#c9d6bd]">{{ $text }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
                <div class="mt-5 grid gap-3 md:grid-cols-2">
                    @if ($service)
                        <a href="{{ $service->url() }}" class="agri-panel flex items-center gap-4 p-4 transition-colors hover:border-[#f5c518]/50" data-reveal>
                            <span class="agri-icon shrink-0"><x-icon name="leaf" stroke="2.2" /></span>
                            <span class="flex-1"><span class="block text-[0.65rem] font-extrabold uppercase tracking-[0.18em] text-[#9fb08f]">Service</span><span class="block font-extrabold text-white">{{ $service->title }}</span></span>
                            <x-icon name="arrow-right" class="size-5 text-[#f5c518]" />
                        </a>
                    @endif
                    @if ($post)
                        <a href="{{ $post->url() }}" class="agri-panel flex items-center gap-4 p-4 transition-colors hover:border-[#f5c518]/50" data-reveal style="--d: 70ms">
                            <span class="agri-icon shrink-0"><x-icon name="book" stroke="2.2" /></span>
                            <span class="flex-1"><span class="block text-[0.65rem] font-extrabold uppercase tracking-[0.18em] text-[#9fb08f]">Insight</span><span class="block font-extrabold text-white">{{ $post->title }}</span></span>
                            <x-icon name="arrow-right" class="size-5 text-[#f5c518]" />
                        </a>
                    @endif
                </div>
            </div>
        </section>

        {{-- =========================================================== FAQ --}}
        @if ($faqs->isNotEmpty())
            <section class="py-12 lg:py-16" aria-labelledby="agri-faq-title">
                <div class="container-x grid gap-8 lg:grid-cols-[0.75fr_1.25fr] lg:gap-12">
                    <div>
                        <span class="anee-chip" data-reveal>FAQ</span>
                        <h2 id="agri-faq-title" class="agri-h2 mt-4" data-reveal>Farming &amp; Anee.io, answered</h2>
                    </div>
                    <x-faq-list :faqs="$faqs" />
                </div>
            </section>
        @endif

        {{-- =========================================================== CTA --}}
        <section class="pb-14" aria-labelledby="agri-cta-title">
            <div class="container-x">
                <div class="anee-card" data-reveal="scale">
                    <x-picture name="john-tugare-agritech-field-pangasinan" :widths="[640, 1200]" sizes="100vw" alt="" width="1200" height="750" class="contents" img-class="anee-bg" />
                    <div class="anee-shade" aria-hidden="true"></div>
                    <div class="flex flex-col gap-5 p-6 sm:p-10 lg:flex-row lg:items-center lg:justify-between">
                        <div>
                            <h2 id="agri-cta-title" class="agri-h2">Building for agriculture?</h2>
                            <p class="anee-lede mt-2">Farms, cooperatives and agribusinesses: let’s digitise your best protocol, capture field data and add AI that farmers will actually use.</p>
                        </div>
                        <div class="flex flex-wrap gap-3">
                            <a href="{{ route('contact', ['service' => 'AI for Agriculture (AgTech)']) }}" class="anee-btn">Let’s talk</a>
                            <a href="{{ $aneeUrl }}" class="anee-btn anee-btn-outline" target="_blank" rel="noopener">Try Anee.io</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</x-layouts.app>
