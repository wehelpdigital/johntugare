@php
    use App\Support\Schema;

    $pageTitle = 'Work & Case Studies — AI, SaaS and AgTech Projects by John Tugare';
    $pageDescription = 'Case studies from John Tugare: AgTech SaaS for Filipino farmers, white-label AI membership platforms, programmatic SEO directories, personalised funnels and $6M+ in growth results.';

    $schema = [
        Schema::page('CollectionPage', $pageTitle, $pageDescription, route('work.index')),
        Schema::breadcrumbs([['Work', route('work.index')]]),
        Schema::itemList('Case studies by John Tugare', $projects->map(fn ($p) => ['name' => $p->title, 'url' => $p->url()])->values()->all(), route('work.index')),
    ];
@endphp

<x-layouts.app :title="$pageTitle" :description="$pageDescription" :schema="$schema">
    <x-page-hero eyebrow="Selected work" :crumbs="[['Work', null]]" lead="Products and systems I’ve designed, built and shipped — from rice fields in Pangasinan to platforms serving customers worldwide.">
        Proof over <span class="text-sun-700">promises</span>
    </x-page-hero>

    <section class="relative pb-12" aria-label="Case studies">
        <div class="container-x grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($projects as $project)
                <x-project-card :project="$project" :index="$loop->index" />
            @endforeach
        </div>
    </section>

    <section id="websites" class="section section-alt" aria-labelledby="work-web-title">
        <div class="container-x">
            <x-section-heading id="work-web-title" eyebrow="Web development" lead="Websites and online stores I’ve designed and developed for brands in hospitality, events, fashion and veterinary care.">
                Websites I’ve <span class="hl-bar">built</span>
            </x-section-heading>
            <x-web-showcase class="mt-7" tone="sun" />
        </div>
    </section>

    <x-cta-band title="Want results like these?" />
</x-layouts.app>
