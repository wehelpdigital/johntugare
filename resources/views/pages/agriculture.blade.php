@php
    use App\Support\Schema;

    $anee = config('profile.anee');
    $aneeUrl = config('profile.ventures.anee.url');
    $pageTitle = 'Agricultural Technology — John Tugare, Farmer & Creator of Anee.io';
    $pageDescription = 'John Tugare farms in Pangasinan and built Anee.io — the most complete, top-recommended farm management app in the Philippines, with an AI farm technician for palay, mais and gulay.';

    $schema = [
        Schema::page('WebPage', $pageTitle, $pageDescription, route('agriculture'), ['about' => [['@id' => Schema::id('person')], ['@id' => Schema::id('anee-io')]]]),
        Schema::breadcrumbs([['Agricultural Technology', route('agriculture')]]),
    ];

    if ($faqs->isNotEmpty()) {
        $schema[] = Schema::faqPage($faqs, route('agriculture'));
    }

    $facts = [
        ['<span data-count="229">229</span>', 'Pests and diseases Anee knows'],
        ['60+', 'Farm tools in one app'],
        ['Free', 'Forever on the Libre plan'],
    ];

    $risks = [
        ['bug', 'Pests & diseases', 'Caught late, they wipe out a season.', 'Anee knows 229 pests and diseases and flags risk early.'],
        ['wind', 'Typhoons & lodging', 'One storm can flatten a field.', 'Weather-smart timing and anti-lodging protocols.'],
        ['droplet', 'Drought & floods', 'Water at the wrong time wastes money.', 'Irrigation planned around the forecast.'],
        ['coins', 'Guesswork costs', 'Labour and inputs are rarely tracked.', 'Every peso and worker recorded per season.'],
    ];

    $stages = ['Land prep', 'Transplant', 'Tillering', 'Flowering', 'Harvest'];

    $alerts = [
        ['Rain tomorrow — skip irrigation', '0s'],
        ['Stem borer risk — check Lot 2', '2.5s'],
        ['Day 30 — apply fertilizer', '5s'],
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

    <div class="accent-leaf">
        {{-- ======================================================== HERO --}}
        <x-pillar-hero
            id="agri-title"
            kicker="John Tugare · Farmer & AgTech Builder"
            badge="Agricultural technology"
            badge-icon="leaf"
            lead="My work in Pangasinan combines agronomy, experimentation and technology. Anee.io is the most complete, top-recommended farm management app in the Philippines: plan the season by day count, track every peso and worker, and ask Anee — an AI farm technician — what to do next."
            :facts="$facts"
        >
            I farm. That’s why I built <span class="hl-bar">Anee.io.</span>

            <x-slot:mark>
                <x-brand.anee-mark-animated class="w-full" />
            </x-slot:mark>

            <x-slot:actions>
                <a href="{{ $aneeUrl }}" class="btn btn-accent btn-lg" target="_blank" rel="noopener">Try Anee.io free <x-icon name="arrow-right" /></a>
                <a href="#field" class="btn btn-ghost btn-lg">My field trials</a>
                <p class="flex w-full items-center gap-2 text-sm font-bold text-ink-800"><x-icon name="award" class="text-accent size-5 shrink-0" /> The most complete, top-recommended farm management app in the Philippines</p>
            </x-slot:actions>

            <x-slot:media>
                <figure class="hero-media">
                    <x-picture name="anee-io-farmers-planting-rice" :widths="[800, 1200]" sizes="(min-width: 1024px) 28rem, 92vw" alt="Filipino farmers planting rice" width="1200" height="896" :eager="true" img-class="aspect-[4/3] w-full object-cover" />
                    <figcaption class="hero-caption">
                        <span>
                            <span class="block text-sm font-bold text-ink-950">Built for Filipino farmers</span>
                            <span class="block text-xs text-ink-500">Palay, mais and gulay · free on the Libre plan</span>
                        </span>
                        <span class="icon-badge size-9"><x-icon name="sprout" class="size-4" /></span>
                    </figcaption>
                </figure>
            </x-slot:media>
        </x-pillar-hero>

        {{-- ============================================== WHY IT MATTERS --}}
        <section class="section section-alt" aria-labelledby="agri-why-title">
            <div class="container-x">
                <x-section-heading id="agri-why-title" eyebrow="Why it matters" lead="Weather, pests and prices decide whether a farm family has a good year. The right advice on the right day changes the outcome.">
                    Every season is a <span class="hl-bar">high-stakes bet.</span>
                </x-section-heading>

                <div class="mt-8 grid gap-4 lg:grid-cols-[1.2fr_0.8fr]">
                    <figure class="viz p-5 sm:p-6" data-reveal>
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <p class="viz-lane-label text-accent">One rice season with Anee</p>
                            <div class="flex gap-1.5" aria-hidden="true">
                                @foreach (['sun', 'sun', 'rain', 'rain', 'sun', 'wind', 'sun'] as $w)
                                    <span class="grid size-7 place-items-center rounded-md bg-ink-950/[0.05] {{ $w === 'rain' ? 'text-sky-600' : ($w === 'wind' ? 'text-ink-600' : 'text-sun-700') }}"><x-icon :name="$w" class="size-4" /></span>
                                @endforeach
                            </div>
                        </div>

                        <svg viewBox="0 0 600 170" class="mt-4" role="img" aria-label="Rice plants growing over a season">
                            <rect x="0" y="140" width="600" height="30" rx="6" fill="#2a2116"/>
                            <rect x="0" y="134" width="600" height="8" fill="#5f8fbf" opacity=".3"/>
                            @foreach ([40, 120, 200, 280, 360, 440, 520] as $i => $x)
                                <g class="crop-sway" style="animation-delay: {{ $i * 0.3 }}s">
                                    <g class="crop-grow" style="animation-delay: {{ $i * 0.12 }}s">
                                        <path d="M{{ $x + 20 }} 140 C {{ $x + 18 }} 100, {{ $x + 8 }} 70, {{ $x - 4 }} 40" stroke="#6b9f3d" stroke-width="4" fill="none" stroke-linecap="round"/>
                                        <path d="M{{ $x + 20 }} 140 C {{ $x + 22 }} 95, {{ $x + 30 }} 65, {{ $x + 44 }} 36" stroke="#86b556" stroke-width="4" fill="none" stroke-linecap="round"/>
                                        <path d="M{{ $x + 20 }} 140 C {{ $x + 20 }} 100, {{ $x + 20 }} 60, {{ $x + 20 }} 22" stroke="#a8cc7e" stroke-width="4" fill="none" stroke-linecap="round"/>
                                        <path d="M{{ $x + 20 }} 28 q 10 4 14 16" stroke="#f1c40f" stroke-width="5" fill="none" stroke-linecap="round" opacity=".85"/>
                                    </g>
                                </g>
                            @endforeach
                        </svg>

                        <div class="relative mt-3 h-1.5 rounded-full bg-ink-950/10" aria-hidden="true">
                            <span class="season-fill absolute inset-0 rounded-full bg-leaf-400"></span>
                        </div>
                        <ol class="mt-2 grid grid-cols-5 text-center text-[0.62rem] font-semibold text-ink-600 sm:text-xs">
                            @foreach ($stages as $stage)
                                <li>{{ $stage }}</li>
                            @endforeach
                        </ol>

                        <div class="mt-5 grid gap-2 sm:grid-cols-3">
                            @foreach ($alerts as [$text, $delay])
                                <p class="anee-alert" style="--d: {{ $delay }}"><img src="{{ asset('images/anee-io-anee-avatar-80.webp') }}" alt="" width="80" height="80" loading="lazy"> {{ $text }}</p>
                            @endforeach
                        </div>
                        <figcaption class="mt-3 text-center text-xs text-ink-500">Anee watches the field and the weather, then says what to do — and when.</figcaption>
                    </figure>

                    <ul class="grid gap-3">
                        @foreach ($risks as [$icon, $title, $problem, $help])
                            <li class="group card flex gap-3 p-4" data-reveal style="--d: {{ $loop->index * 70 }}ms">
                                <span class="icon-badge"><x-icon :name="$icon" class="size-5" /></span>
                                <span>
                                    <span class="block font-bold text-ink-950">{{ $title }}</span>
                                    <span class="block text-sm text-ink-500">{{ $problem }}</span>
                                    <span class="text-accent mt-1 flex gap-1.5 text-sm font-semibold"><x-icon name="check" class="mt-0.5 size-4 shrink-0" stroke="2.6" /> {{ $help }}</span>
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </section>

        {{-- ========================================================= FIELD --}}
        <section id="field" class="section" aria-labelledby="field-title">
            <div class="container-x grid items-center gap-8 lg:grid-cols-2">
                <div class="grid grid-cols-2 gap-3" data-reveal>
                    <figure class="card self-start overflow-hidden">
                        <x-picture name="john-tugare-ai-developer-philippines" :widths="[480, 760]" sizes="(min-width: 1024px) 24vw, 46vw" alt="John Tugare in his rice field in Pangasinan" width="760" height="760" img-class="aspect-square w-full object-cover" />
                    </figure>
                    <figure class="card mt-8 self-start overflow-hidden">
                        <x-picture name="john-tugare-farm-irrigation-pangasinan" :widths="[640, 960]" sizes="(min-width: 1024px) 24vw, 46vw" alt="Irrigation pump beside a harvested rice field in Pangasinan" width="960" height="960" img-class="aspect-square w-full object-cover" />
                    </figure>
                </div>
                <div data-reveal style="--d: 80ms">
                    <p class="eyebrow">Field trials</p>
                    <h2 id="field-title" class="h-section mt-3">Out in the rice fields of <span class="hl-bar">Pangasinan</span></h2>
                    <div class="mt-4 space-y-3 text-[0.98rem] leading-relaxed text-ink-600">
                        <p>Pangasinan is one of the Philippines’ major rice-growing provinces, and farming is close to home for me. I run field trials that compare technology-supported cropping protocols with traditional practice — the kind where a structured protocol produces denser stands and plants that stay upright when neighbouring fields lodge after strong winds.</p>
                        <p>Those seasons showed me how farms really run: schedules in notebooks, workers coordinated by text, costs guessed instead of tracked. Anee.io is my answer.</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- =========================================================== ANEE --}}
        <section class="section section-alt" aria-labelledby="anee-title">
            <div class="container-x">
                <x-section-heading id="anee-title" eyebrow="Anee.io · Top recommended in the Philippines" lead="Everything a Filipino farm runs on — season planning, workers, money, pests, weather and an AI farm technician — in one app.">
                    The most complete <span class="hl-bar">farm management app</span> in the Philippines.
                </x-section-heading>
                <x-brand.anee-card class="mt-7" data-reveal />
                <ul class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($anee['features'] as $feature)
                        <li class="card flex gap-3 p-4 text-sm font-semibold text-ink-950" data-reveal style="--d: {{ $loop->index * 50 }}ms"><x-icon name="check" class="text-accent mt-0.5 size-4 shrink-0" stroke="2.6" /> {{ $feature }}</li>
                    @endforeach
                </ul>
                @if ($project)
                    <a href="{{ $project->url() }}" class="link-arrow mt-5" data-reveal>Read the Anee.io case study <x-icon name="arrow-right" /></a>
                @endif
            </div>
        </section>

        {{-- ======================================================= LESSONS --}}
        <section class="section" aria-labelledby="lessons-title">
            <div class="container-x">
                <x-section-heading id="lessons-title" eyebrow="What farming taught me about technology">
                    Lessons from the <span class="hl-bar">field</span>
                </x-section-heading>
                <div class="mt-7 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($lessons as [$icon, $title, $text])
                        <article class="group card card-hover flex gap-4 p-5 sm:block" data-reveal style="--d: {{ $loop->index * 70 }}ms">
                            <span class="icon-badge"><x-icon :name="$icon" class="size-5" /></span>
                            <div>
                                <h3 class="h-card sm:mt-4">{{ $title }}</h3>
                                <p class="mt-1.5 text-sm leading-relaxed text-ink-600">{{ $text }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
                <div class="mt-4 grid gap-3 md:grid-cols-2">
                    @if ($service)
                        <a href="{{ $service->url() }}" class="group card card-hover flex items-center gap-4 p-4" data-reveal>
                            <span class="icon-badge"><x-icon name="leaf" class="size-5" /></span>
                            <span class="flex-1"><span class="block text-xs font-bold uppercase tracking-[0.14em] text-ink-500">Service</span><span class="block font-bold text-ink-950">{{ $service->title }}</span></span>
                            <x-icon name="arrow-right" class="text-accent size-5" />
                        </a>
                    @endif
                    @if ($post)
                        <a href="{{ $post->url() }}" class="group card card-hover flex items-center gap-4 p-4" data-reveal style="--d: 70ms">
                            <span class="icon-badge"><x-icon name="book" class="size-5" /></span>
                            <span class="flex-1"><span class="block text-xs font-bold uppercase tracking-[0.14em] text-ink-500">Insight</span><span class="block font-bold text-ink-950">{{ $post->title }}</span></span>
                            <x-icon name="arrow-right" class="text-accent size-5" />
                        </a>
                    @endif
                </div>
            </div>
        </section>

        {{-- =========================================================== FAQ --}}
        @if ($faqs->isNotEmpty())
            <section class="section section-alt" aria-labelledby="agri-faq-title">
                <div class="container-x grid gap-8 lg:grid-cols-[0.75fr_1.25fr] lg:gap-12">
                    <x-section-heading id="agri-faq-title" eyebrow="FAQ" lead="Farming, field trials and Anee.io.">
                        Farming &amp; Anee.io, <span class="hl-bar">answered</span>
                    </x-section-heading>
                    <x-faq-list :faqs="$faqs" />
                </div>
            </section>
        @endif

        <x-cta-band title="Building for agriculture?" lead="Farms, cooperatives and agribusinesses: let’s digitise your best protocol, capture field data and add AI that farmers will actually use." />
    </div>
</x-layouts.app>
