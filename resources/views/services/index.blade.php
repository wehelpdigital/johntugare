@php
    use App\Support\Schema;

    $pageTitle = 'AI Services — Custom AI Development, AI Agents & AI Strategy in the Philippines';
    $pageDescription = 'Custom AI development, AI business strategy, AI agents and automation, AI-powered SaaS, AI marketing and AgTech AI by John Tugare for businesses in the Philippines and Southeast Asia.';

    $schema = [
        Schema::page('CollectionPage', $pageTitle, $pageDescription, route('services.index')),
        Schema::breadcrumbs([['Services', route('services.index')]]),
        Schema::itemList('AI services by John Tugare', $services->map(fn ($s) => ['name' => $s->title, 'url' => $s->url()])->values()->all(), route('services.index')),
    ];
@endphp

<x-layouts.app :title="$pageTitle" :description="$pageDescription" :schema="$schema">
    <x-page-hero eyebrow="Services" :crumbs="[['Services', null]]" lead="Six focused services that take your business from “we should do something with AI” to AI that is live, trusted and paying for itself.">
        Custom AI services built for <span class="text-sun-500">revenue</span>
        <x-slot:actions>
            <a href="{{ route('contact') }}" class="btn btn-primary btn-lg" data-magnetic>Start a project <x-icon name="arrow-up-right" /></a>
            <a href="#all-services" class="btn btn-ghost btn-lg">Browse services</a>
        </x-slot:actions>
    </x-page-hero>

    <section id="all-services" class="relative pb-24" aria-label="All services">
        <div class="container-x space-y-6">
            @foreach ($services as $service)
                <article class="group card card-hover" data-reveal data-spotlight>
                    <a href="{{ $service->url() }}" class="grid gap-8 p-7 sm:p-10 lg:grid-cols-[auto_1fr_1fr] lg:items-start lg:gap-12">
                        <div class="flex items-center gap-5 lg:block">
                            <span class="icon-badge size-16"><x-icon :name="$service->icon" class="size-7" /></span>
                            <span class="text-stroke text-6xl font-black leading-none lg:mt-6 lg:block">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        </div>
                        <div>
                            <h2 class="text-2xl font-extrabold transition-colors group-hover:text-sun-500 sm:text-3xl">{{ $service->title }}</h2>
                            <p class="mt-2 font-bold text-sun-500">{{ $service->tagline }}</p>
                            <p class="mt-4 leading-relaxed text-ink-300">{{ $service->summary }}</p>
                            <span class="link-arrow mt-6">Explore {{ $service->short_title }} <x-icon name="arrow-right" /></span>
                        </div>
                        <ul class="grid gap-3 sm:grid-cols-2 lg:grid-cols-1">
                            @foreach (array_slice($service->deliverables ?? [], 0, 4) as $item)
                                <li class="flex gap-3 text-[0.95rem] text-ink-200"><x-icon name="check" class="mt-0.5 size-4 shrink-0 text-sun-500" stroke="2.6" /> {{ $item }}</li>
                            @endforeach
                        </ul>
                    </a>
                </article>
            @endforeach
        </div>
    </section>

    <x-cta-band title="Not sure which service you need?" lead="Most clients start with a short AI opportunity call. Tell me about your business and I’ll point you to the highest-ROI starting point — even if it’s not custom AI." />
</x-layouts.app>
