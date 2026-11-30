@php
    use App\Support\Schema;

    $pageTitle = 'Resource Speaker — John Tugare | AI, Digital Marketing & Tech Talks in the Philippines';
    $pageDescription = 'Invite John Tugare as a resource speaker or trainer: practical talks and workshops on AI for business, digital marketing (SEO, GEO & AIO), web optimization, game development and agricultural technology.';

    $topics = [
        ['cpu', 'AI for business', 'Custom AI systems, AI agents and automation — what to build first and how to measure the return.'],
        ['trending', 'Digital marketing that converts', 'SEO, GEO and AIO, funnels and paid ads that end in leads and bookings, not just reach.'],
        ['zap', 'Web optimization essentials', 'Fast, findable, conversion-ready websites — the topic of my HackTheNorth.PH TCON4 talk.'],
        ['gamepad', 'Game development & products people love', 'What building Salpakan Tactics! taught me about design, players and shipping.'],
        ['leaf', 'AgTech & smart farming', 'Field trials, farm data and AI that farmers will actually use — the story behind Anee.io.'],
        ['rocket', 'A tech career from the province', 'Freelancing, building a studio and serving clients worldwide from Pangasinan.'],
    ];

    $formats = [
        ['mic', 'Keynotes & talks', 'Conferences, summits and community events.'],
        ['code', 'Hands-on workshops', 'Participants leave with something built or set up.'],
        ['book', 'School & university sessions', 'Practical career and tech talks for students and faculty.'],
        ['users', 'Team & corporate training', 'AI, marketing or web skills for your people.'],
        ['globe', 'Webinars & online talks', 'Live online sessions in English or Filipino.'],
    ];

    $facts = [
        [count($topics), 'Talk topics'],
        ['<span data-count="'.(now()->year - config('profile.since')).'">'.(now()->year - config('profile.since')).'</span>+', 'Years of hands-on practice'],
        ['Weekly', 'Tech Talks co-host'],
    ];

    $schema = [
        Schema::page('WebPage', $pageTitle, $pageDescription, route('speaking'), ['about' => ['@id' => Schema::id('person')]]),
        Schema::breadcrumbs([['Resource Speaker', route('speaking')]]),
    ];

    if ($faqs->isNotEmpty()) {
        $schema[] = Schema::faqPage($faqs, route('speaking'));
    }
@endphp

<x-layouts.app :title="$pageTitle" :description="$pageDescription" :schema="$schema">
    <x-pillar-tabs active="speaking" />

    <div class="accent-violet">
        {{-- ======================================================== HERO --}}
        <x-pillar-hero
            id="speaking-title"
            kicker="John Tugare · Resource Speaker & Trainer"
            badge="Resource speaker"
            badge-icon="mic"
            lead="Practical talks and workshops on AI for business, digital marketing, web optimization, game development and agricultural technology — for universities, communities and companies, on site in the Philippines or online."
            :facts="$facts"
        >
            Talks that turn tech into <span class="hl-bar">action.</span>

            <x-slot:mark>
                <x-brand.mic-animated class="w-full" />
            </x-slot:mark>

            <x-slot:actions>
                <a href="{{ route('contact') }}" class="btn btn-accent btn-lg">Invite me to speak <x-icon name="arrow-right" /></a>
                <a href="#topics" class="btn btn-ghost btn-lg">See talk topics</a>
            </x-slot:actions>

            <x-slot:media>
                <figure class="hero-media">
                    <x-picture name="john-tugare-hackthenorth-tcon4-speaker" :widths="[640, 1100]" sizes="(min-width: 1024px) 28rem, 92vw" alt="John Tugare speaking at HackTheNorth.PH TCON4 in Tuguegarao City" width="1100" height="825" :eager="true" img-class="aspect-[4/3] w-full object-cover" />
                    <figcaption class="hero-caption">
                        <span>
                            <span class="block text-sm font-bold text-ink-950">HackTheNorth.PH TCON4</span>
                            <span class="block text-xs text-ink-500">“Web Optimization Essentials” · Tuguegarao City, 2018</span>
                        </span>
                        <span class="icon-badge size-9"><x-icon name="mic" class="size-4" /></span>
                    </figcaption>
                </figure>
            </x-slot:media>
        </x-pillar-hero>

        {{-- ============================================== WHY IT MATTERS --}}
        <section class="section section-alt" aria-labelledby="speak-why-title">
            <div class="container-x">
                <x-section-heading id="speak-why-title" eyebrow="Why it matters" lead="Your audience should leave with something they can use the same week — not just slides they will never open again.">
                    Good talks change <span class="hl-bar">what people do next.</span>
                </x-section-heading>

                <div class="mt-8 grid gap-4 lg:grid-cols-[1.2fr_0.8fr]">
                    <figure class="viz talk-viz p-5 sm:p-6" data-reveal>
                        <div class="talk-slide">
                            <div class="talk-slide-bar"><i></i><i></i><i></i><span>AI for your business</span></div>
                            <div class="talk-slide-body">
                                <span class="talk-line" style="--w: 78%; --d: 0s"></span>
                                <span class="talk-line" style="--w: 62%; --d: .6s"></span>
                                <span class="talk-line" style="--w: 70%; --d: 1.2s"></span>
                                <span class="talk-chart" aria-hidden="true">
                                    @foreach ([35, 55, 45, 75, 92] as $bar)
                                        <i style="--h: {{ $bar }}%; --d: {{ 1.6 + $loop->index * 0.15 }}s"></i>
                                    @endforeach
                                </span>
                            </div>
                        </div>
                        <div class="talk-audience" aria-hidden="true">
                            @for ($i = 0; $i < 7; $i++)
                                <span class="talk-seat" style="--d: {{ 2.4 + $i * 0.18 }}s"><x-icon name="users" class="size-4" /></span>
                            @endfor
                        </div>
                        <p class="talk-question">“Can we start this on Monday?”</p>
                        <figcaption class="mt-3 text-center text-xs text-ink-500">Idea → example → something the room can act on.</figcaption>
                    </figure>

                    <ul class="grid gap-3">
                        @foreach ([
                            ['spark', 'Practical, not theoretical', 'Real projects, real numbers and demos from my own work.'],
                            ['map-pin', 'Made for Filipino audiences', 'Local examples, plain language, English or Filipino.'],
                            ['message', 'Interactive', 'Questions, live examples and take-home next steps.'],
                        ] as [$icon, $title, $text])
                            <li class="group card card-hover flex gap-3 p-4" data-reveal style="--d: {{ $loop->index * 80 }}ms">
                                <span class="icon-badge"><x-icon :name="$icon" class="size-5" /></span>
                                <span>
                                    <span class="block font-bold text-ink-950">{{ $title }}</span>
                                    <span class="mt-0.5 block text-sm leading-relaxed text-ink-600">{{ $text }}</span>
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </section>

        {{-- ========================================================= TOPICS --}}
        <section id="topics" class="section" aria-labelledby="topics-title">
            <div class="container-x">
                <x-section-heading id="topics-title" eyebrow="Talk topics" lead="Every topic comes from work I do myself — tailored to your audience, from students to business owners.">
                    What I <span class="hl-bar">speak about</span>
                </x-section-heading>
                <div class="mt-7 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($topics as [$icon, $title, $text])
                        <article class="group card card-hover flex gap-4 p-5" data-reveal style="--d: {{ ($loop->index % 3) * 70 }}ms">
                            <span class="icon-badge"><x-icon :name="$icon" class="size-5" /></span>
                            <div>
                                <h3 class="h-card">{{ $title }}</h3>
                                <p class="mt-1.5 text-sm leading-relaxed text-ink-600">{{ $text }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ======================================================== FORMATS --}}
        <section class="section section-alt" aria-labelledby="formats-title">
            <div class="container-x">
                <x-section-heading id="formats-title" eyebrow="Formats" lead="On site anywhere in the Philippines, or online.">
                    Talks, workshops <span class="hl-bar">and training</span>
                </x-section-heading>
                <div class="mt-7 grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
                    @foreach ($formats as [$icon, $title, $text])
                        <div class="group card card-hover p-4" data-reveal style="--d: {{ $loop->index * 60 }}ms">
                            <span class="icon-badge"><x-icon :name="$icon" class="size-5" /></span>
                            <span class="mt-3 block font-bold text-ink-950">{{ $title }}</span>
                            <span class="mt-1 block text-sm leading-relaxed text-ink-600">{{ $text }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ======================================================= ON STAGE --}}
        <section class="section" aria-labelledby="stage-title">
            <div class="container-x grid items-start gap-8 lg:grid-cols-[1.05fr_0.95fr]">
                <div>
                    <x-section-heading id="stage-title" eyebrow="On stage" lead="Conferences, universities and a weekly community of technologists.">
                        Where I’ve <span class="hl-bar">spoken</span>
                    </x-section-heading>
                    <ul class="mt-6 grid gap-3">
                        @foreach ($talks->concat($community) as $talk)
                            <li class="card flex gap-4 p-5" data-reveal style="--d: {{ $loop->index * 70 }}ms">
                                <span class="icon-badge"><x-icon :name="$talk->type === 'community' ? 'users' : 'mic'" class="size-5" /></span>
                                <span>
                                    <span class="text-accent block text-xs font-bold uppercase tracking-[0.14em]">{{ $talk->period }}</span>
                                    <span class="mt-1 block font-bold text-ink-950">{{ $talk->title }}</span>
                                    @if ($talk->organization)
                                        <span class="block text-sm font-semibold text-ink-700">{{ $talk->organization }}</span>
                                    @endif
                                    <span class="mt-1.5 block text-sm leading-relaxed text-ink-600">{{ $talk->description }}</span>
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div class="grid grid-cols-2 gap-3" data-reveal style="--d: 120ms">
                    <figure class="card col-span-2 overflow-hidden">
                        <x-picture name="john-tugare-speaker-web-optimization" :widths="[640, 1100]" sizes="(min-width: 1024px) 34vw, 92vw" alt="John Tugare presenting on web optimization" width="1100" height="733" img-class="aspect-[16/10] w-full object-cover" />
                    </figure>
                    <figure class="card col-span-2 overflow-hidden sm:col-span-1">
                        <x-picture name="john-tugare-pangasinan-tech-talks" :widths="[480, 760]" sizes="(min-width: 1024px) 17vw, 92vw" alt="John Tugare co-hosting the Pangasinan Friday Tech Talks" width="760" height="978" img-class="aspect-square w-full object-cover object-[50%_40%]" />
                    </figure>
                    <div class="card col-span-2 flex flex-col justify-center p-5 sm:col-span-1">
                        <p class="text-accent text-xs font-bold uppercase tracking-[0.14em]">Every Friday</p>
                        <p class="mt-1 font-bold text-ink-950">Pangasinan Friday Tech Talks</p>
                        <p class="mt-1 text-sm leading-relaxed text-ink-600">Co-hosted with the BetterGov.ph community — AI, agriculture and civic tech, 10:00 PM Philippine time.</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- =========================================================== FAQ --}}
        @if ($faqs->isNotEmpty())
            <section class="section section-alt" aria-labelledby="speak-faq-title">
                <div class="container-x grid gap-8 lg:grid-cols-[0.75fr_1.25fr] lg:gap-12">
                    <x-section-heading id="speak-faq-title" eyebrow="FAQ" lead="Booking John as a resource speaker or trainer.">
                        Speaking, <span class="hl-bar">answered</span>
                    </x-section-heading>
                    <x-faq-list :faqs="$faqs" />
                </div>
            </section>
        @endif

        <x-cta-band title="Looking for a resource speaker?" action="Invite me to speak" lead="Tell me about your audience, date and topic — on site in the Philippines or online — and I’ll shape a talk or workshop around it." />
    </div>
</x-layouts.app>
