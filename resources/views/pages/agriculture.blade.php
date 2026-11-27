@php
    use App\Support\Schema;

    $anee = config('profile.anee');
    $aneeUrl = config('profile.ventures.anee.url');
    $pageTitle = 'Farmer & AgTech Builder — John Tugare and Anee.io, Pangasinan';
    $pageDescription = 'John Tugare farms in Pangasinan, runs field trials that combine agronomy, experimentation and technology, and built Anee.io — the AI farm management app for Filipino farmers.';

    $schema = [
        Schema::page('WebPage', $pageTitle, $pageDescription, route('agriculture'), ['about' => [['@id' => Schema::id('person')], ['@id' => Schema::id('anee-io')]]]),
        Schema::breadcrumbs([['Agriculture', route('agriculture')]]),
    ];

    if ($faqs->isNotEmpty()) {
        $schema[] = Schema::faqPage($faqs, route('agriculture'));
    }

    $lessons = [
        ['sprout', 'Start with the protocol', 'A proven cropping protocol, mapped by days after sowing, comes before any algorithm.'],
        ['map-pin', 'Design for the field', 'Big buttons, offline-friendly printouts, Taglish and GCash — built for farmers, not boardrooms.'],
        ['chart', 'Measure everything', 'Field trials turn opinions into evidence that neighbouring farmers can see for themselves.'],
        ['spark', 'Then add AI', 'Once activities, inputs and results are recorded, AI can advise on timing, pests and weather.'],
    ];
@endphp

<x-layouts.app :title="$pageTitle" :description="$pageDescription" :schema="$schema">
    <x-page-hero eyebrow="Farmer · AgTech builder" :crumbs="[['Agriculture', null]]" lead="I don’t just write software for farmers — I farm. My work in Pangasinan combines agronomy, experimentation and technology, and it’s the reason I built Anee.io.">
        I farm. That’s why I built <span class="text-leaf-400">Anee.io</span>
        <x-slot:actions>
            <a href="{{ $aneeUrl }}" class="btn btn-leaf btn-lg" target="_blank" rel="noopener" data-magnetic>Visit Anee.io <x-icon name="external" /></a>
            <a href="{{ route('services.show', 'agritech-ai') }}" class="btn btn-ghost btn-lg">AgTech services</a>
        </x-slot:actions>
    </x-page-hero>

    {{-- In the field --}}
    <section class="relative pb-12" aria-labelledby="field-title">
        <div class="container-x grid items-center gap-8 lg:grid-cols-2">
            <div class="grid grid-cols-2 gap-3" data-reveal="left">
                <figure class="card card-leaf self-start overflow-hidden">
                    <x-picture name="john-tugare-ai-developer-philippines" :widths="[480, 760]" sizes="(min-width: 1024px) 24vw, 46vw" alt="John Tugare in his rice field in Pangasinan" width="760" height="760" :eager="true" img-class="aspect-square w-full object-cover" />
                </figure>
                <figure class="card card-leaf mt-8 self-start overflow-hidden">
                    <x-picture name="john-tugare-farm-irrigation-pangasinan" :widths="[640, 960]" sizes="(min-width: 1024px) 24vw, 46vw" alt="Irrigation pump and water barrel beside a harvested rice field in Pangasinan" width="960" height="960" img-class="aspect-square w-full object-cover" />
                </figure>
            </div>
            <div data-reveal="right">
                <p class="eyebrow eyebrow-leaf">Agronomy + Experimentation + Technology</p>
                <h2 id="field-title" class="h-section mt-3">Out in the <span class="hl-leaf">rice fields</span> of Pangasinan</h2>
                <div class="mt-4 space-y-3 text-[0.95rem] leading-relaxed text-ink-300">
                    <p>Pangasinan is one of the Philippines’ major rice-growing provinces, and farming is close to home for me. I run field trials that compare technology-supported cropping protocols with traditional practice — the kind of trials where a structured protocol produces denser stands and plants that stay upright when neighbouring fields lodge after strong winds.</p>
                    <p>Those seasons taught me how farms really run: schedules kept in notebooks, workers coordinated by text, costs guessed instead of tracked, and decisions made without data. Anee.io is my answer.</p>
                </div>
                <ul class="mt-5 flex flex-wrap gap-2">
                    @foreach (['Rice (palay)', 'Field trials', 'Irrigation', 'Farm labour', 'Typhoon resilience'] as $tag)
                        <li class="chip chip-leaf">{{ $tag }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- Anee.io --}}
    <section class="section section-alt" aria-labelledby="anee-title">
        <div class="container-x">
            <div class="card card-leaf grid gap-8 p-6 sm:p-8 lg:grid-cols-[1.1fr_0.9fr] lg:items-center" data-reveal>
                <div>
                    <span class="chip chip-leaf"><span class="dot-live"></span> Live at anee.io</span>
                    <h2 id="anee-title" class="h-section mt-3">Anee.io — {{ $anee['tagline'] }}</h2>
                    <p class="text-lead mt-3">{{ $anee['description'] }}</p>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ $aneeUrl }}" class="btn btn-leaf" target="_blank" rel="noopener">Try Anee.io free <x-icon name="external" /></a>
                        @if ($project)
                            <a href="{{ $project->url() }}" class="btn btn-ghost">Read the case study <x-icon name="arrow-right" /></a>
                        @endif
                    </div>
                </div>
                <ul class="grid gap-3 sm:grid-cols-2">
                    @foreach ($anee['features'] as $feature)
                        <li class="flex gap-3 rounded-xl border border-leaf-400/20 bg-ink-950/40 p-3.5 text-sm font-semibold text-ink-100"><x-icon name="check" class="mt-0.5 size-4 shrink-0 text-leaf-400" stroke="2.6" /> {{ $feature }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- Lessons --}}
    <section class="section" aria-labelledby="lessons-title">
        <div class="container-x">
            <x-section-heading id="lessons-title" eyebrow="What farming taught me about technology" :leaf="true" lead="The same rules now shape every AI system I build for businesses.">
                Lessons from the <span class="hl-leaf">field</span>
            </x-section-heading>
            <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($lessons as [$icon, $title, $text])
                    <article class="group card card-hover p-5" data-reveal style="--d: {{ $loop->index * 70 }}ms" data-spotlight>
                        <span class="icon-badge icon-badge-leaf"><x-icon :name="$icon" class="size-5" /></span>
                        <h3 class="h-card mt-4">{{ $title }}</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-ink-300">{{ $text }}</p>
                    </article>
                @endforeach
            </div>

            <div class="mt-6 grid gap-4 md:grid-cols-2">
                @if ($service)
                    <a href="{{ $service->url() }}" class="group card card-hover flex items-center gap-4 p-5" data-reveal data-spotlight>
                        <span class="icon-badge icon-badge-leaf"><x-icon name="leaf" class="size-5" /></span>
                        <span class="flex-1">
                            <span class="block text-[0.68rem] font-extrabold uppercase tracking-[0.18em] text-ink-400">Service</span>
                            <span class="block font-extrabold text-white">{{ $service->title }}</span>
                        </span>
                        <x-icon name="arrow-right" class="size-5 text-leaf-400" />
                    </a>
                @endif
                @if ($post)
                    <a href="{{ $post->url() }}" class="group card card-hover flex items-center gap-4 p-5" data-reveal style="--d: 70ms" data-spotlight>
                        <span class="icon-badge icon-badge-leaf"><x-icon name="book" class="size-5" /></span>
                        <span class="flex-1">
                            <span class="block text-[0.68rem] font-extrabold uppercase tracking-[0.18em] text-ink-400">Insight</span>
                            <span class="block font-extrabold text-white">{{ $post->title }}</span>
                        </span>
                        <x-icon name="arrow-right" class="size-5 text-leaf-400" />
                    </a>
                @endif
            </div>
        </div>
    </section>

    @if ($faqs->isNotEmpty())
        <section class="section section-alt" aria-labelledby="agri-faq-title">
            <div class="container-x grid gap-8 lg:grid-cols-[0.75fr_1.25fr] lg:gap-12">
                <x-section-heading id="agri-faq-title" eyebrow="FAQ" :leaf="true">Farming &amp; Anee.io, <span class="hl-leaf">answered</span></x-section-heading>
                <x-faq-list :faqs="$faqs" />
            </div>
        </section>
    @endif

    <x-cta-band title="Building for agriculture?" lead="Farms, cooperatives and agribusinesses: let’s digitise your best protocol, capture field data and add AI that farmers will actually use." />
</x-layouts.app>
