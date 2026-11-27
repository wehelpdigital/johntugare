@php
    use App\Support\Schema;

    $pageTitle = 'Insights — Custom AI & AI Business Development in the Philippines and Southeast Asia';
    $pageDescription = 'Practical guides from John Tugare on hiring a custom AI developer in the Philippines, AI business development in Southeast Asia, build-vs-buy AI decisions and AgTech.';

    $schema = [
        Schema::page('CollectionPage', $pageTitle, $pageDescription, route('insights.index')),
        Schema::breadcrumbs([['Insights', route('insights.index')]]),
        [
            '@type' => 'Blog',
            '@id' => route('insights.index').'#blog',
            'name' => 'John Tugare — Insights',
            'url' => route('insights.index'),
            'author' => ['@id' => Schema::id('person')],
            'blogPost' => $posts->map(fn ($p) => ['@id' => $p->url().'#article'])->values()->all(),
        ],
    ];
@endphp

<x-layouts.app :title="$pageTitle" :description="$pageDescription" :schema="$schema">
    <x-page-hero eyebrow="Insights" :crumbs="[['Insights', null]]" lead="Straight answers on custom AI, AI business development and building technology for the Philippines and Southeast Asia.">
        Notes from the <span class="text-sun-500">field</span>
    </x-page-hero>

    <section class="relative pb-12" aria-label="Articles">
        <div class="container-x grid gap-4 md:grid-cols-2">
            @foreach ($posts as $post)
                <x-post-card :post="$post" :index="$loop->index" />
            @endforeach
        </div>
    </section>

    <x-cta-band />
</x-layouts.app>
