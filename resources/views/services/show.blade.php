@php
    use App\Support\Schema;

    $pageTitle = $service->seo_title ?: $service->title.' in the Philippines';
    $pageDescription = $service->seo_description ?: $service->summary;

    $schema = [
        Schema::page('WebPage', $pageTitle, $pageDescription, $service->url(), ['mainEntity' => ['@id' => $service->url().'#service']]),
        Schema::service($service),
        Schema::breadcrumbs([['Services', route('services.index')], [$service->title, $service->url()]]),
    ];

    if (! empty($service->faqs)) {
        $schema[] = Schema::faqPage($service->faqs, $service->url());
    }
@endphp

<x-layouts.app :title="$pageTitle" :description="$pageDescription" :schema="$schema">
    <x-page-hero :eyebrow="$service->short_title" :crumbs="[['Services', route('services.index')], [$service->title, null]]" :lead="$service->summary">
        {{ $service->title }}
        <x-slot:actions>
            <a href="{{ route('contact', ['service' => $service->title]) }}" class="btn btn-primary btn-lg" data-magnetic>Talk about {{ $service->short_title }} <x-icon name="arrow-up-right" /></a>
            <a href="{{ route('work.index') }}" class="btn btn-ghost btn-lg">See related work</a>
        </x-slot:actions>
    </x-page-hero>

    <section class="relative pb-24" aria-label="{{ $service->title }} details">
        <div class="container-x grid gap-14 lg:grid-cols-[1.25fr_0.75fr] lg:gap-16">
            <article>
                <p class="text-2xl font-extrabold leading-snug text-white sm:text-3xl" data-reveal>{{ $service->tagline }}</p>
                <div class="prose-jt mt-8" data-reveal style="--d: 100ms">{!! $service->bodyHtml() !!}</div>
            </article>

            <aside class="space-y-6 lg:sticky lg:top-28 lg:self-start">
                <div class="card p-7" data-reveal="right" data-spotlight>
                    <h2 class="text-xs font-extrabold uppercase tracking-[0.22em] text-sun-500">What you get</h2>
                    <ul class="mt-5 space-y-3.5">
                        @foreach ($service->deliverables ?? [] as $item)
                            <li class="flex gap-3 text-[0.95rem] font-semibold text-ink-100"><x-icon name="check" class="mt-0.5 size-4 shrink-0 text-sun-500" stroke="2.6" /> {{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
                <div class="card p-7" data-reveal="right" style="--d: 100ms" data-spotlight>
                    <h2 class="text-xs font-extrabold uppercase tracking-[0.22em] text-sun-500">Outcomes</h2>
                    <ul class="mt-5 space-y-3.5">
                        @foreach ($service->outcomes ?? [] as $item)
                            <li class="flex gap-3 text-[0.95rem] text-ink-200"><x-icon name="trending" class="mt-0.5 size-4 shrink-0 text-sun-500" /> {{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
                @if (! empty($service->use_cases))
                    <div class="card p-7" data-reveal="right" style="--d: 200ms">
                        <h2 class="text-xs font-extrabold uppercase tracking-[0.22em] text-sun-500">Popular use cases</h2>
                        <div class="mt-5 flex flex-wrap gap-2">
                            @foreach ($service->use_cases as $case)
                                <span class="chip">{{ $case }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif
                <div class="rounded-2xl bg-sun-500 p-7 text-ink-950" data-reveal="right" style="--d: 300ms">
                    <p class="text-lg font-black uppercase leading-tight">Serving the Philippines &amp; Southeast Asia</p>
                    <p class="mt-2 text-sm font-semibold text-ink-950/75">Based in Pangasinan · GMT+8 · English &amp; Filipino</p>
                    <a href="{{ route('contact', ['service' => $service->title]) }}" class="btn btn-dark btn-sm mt-5">DM me, let’s talk <x-icon name="arrow-up-right" /></a>
                </div>
            </aside>
        </div>
    </section>

    @if (! empty($service->faqs))
        <section class="relative border-t border-white/[0.06] py-24" aria-labelledby="service-faq-title">
            <div class="container-x grid gap-14 lg:grid-cols-[0.8fr_1.2fr]">
                <x-section-heading id="service-faq-title" eyebrow="FAQ">{{ $service->short_title }} questions</x-section-heading>
                <x-faq-list :faqs="$service->faqs" />
            </div>
        </section>
    @endif

    @if ($projects->isNotEmpty())
        <section class="relative py-24" aria-labelledby="service-work-title">
            <div class="container-x">
                <x-section-heading id="service-work-title" eyebrow="Proof">Recent work</x-section-heading>
                <div class="mt-12 grid gap-6 md:grid-cols-2">
                    @foreach ($projects as $project)
                        <x-project-card :project="$project" :index="$loop->index" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="relative py-16" aria-labelledby="related-title">
        <div class="container-x">
            <x-section-heading id="related-title" eyebrow="Keep exploring">Related services</x-section-heading>
            <div class="mt-12 grid gap-6 md:grid-cols-3">
                @foreach ($related as $item)
                    <x-service-card :service="$item" :index="$loop->index" />
                @endforeach
            </div>
        </div>
    </section>

    <x-cta-band :title="'Ready to start with '.$service->short_title.'?'" />
</x-layouts.app>
