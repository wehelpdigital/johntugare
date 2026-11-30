@php
    use App\Support\Schema;

    $pageTitle = 'FAQ — John Tugare, Custom AI Developer & AI Business Developer in the Philippines';
    $pageDescription = 'Answers about John Tugare and custom AI development: who he is, what a custom AI developer does, cost, timelines, data privacy and working with clients across Southeast Asia.';

    $labels = [
        'about' => 'About John Tugare',
        'services' => 'Services & technology',
        'working-together' => 'Working together',
        'speaking' => 'Speaking & training',
    ];

    $schema = [
        Schema::page('WebPage', $pageTitle, $pageDescription, route('faq')),
        Schema::faqPage($faqs, route('faq')),
        Schema::breadcrumbs([['FAQ', route('faq')]]),
    ];
@endphp

<x-layouts.app :title="$pageTitle" :description="$pageDescription" :schema="$schema">
    <x-page-hero eyebrow="Frequently asked questions" :crumbs="[['FAQ', null]]" lead="Direct answers about John Tugare, custom AI development and AI business development in the Philippines and Southeast Asia.">
        Questions, <span class="hl-bar">answered</span>
    </x-page-hero>

    <section class="relative pb-12" aria-label="FAQ">
        <div class="container-x grid gap-8 lg:grid-cols-[16rem_1fr] lg:gap-10">
            <nav class="hidden lg:block" aria-label="FAQ topics">
                <ul class="sticky top-24 space-y-2">
                    @foreach ($groups as $group => $items)
                        <li><a href="#{{ $group }}" class="flex items-center justify-between rounded-xl border border-ink-950/[0.07] px-4 py-3 text-sm font-bold text-ink-600 transition-colors hover:border-sun-500/50 hover:text-sun-700">{{ $labels[$group] ?? \Illuminate\Support\Str::headline($group) }} <span class="text-ink-400">{{ $items->count() }}</span></a></li>
                    @endforeach
                </ul>
            </nav>

            <div class="space-y-10">
                @foreach ($groups as $group => $items)
                    <div id="{{ $group }}">
                        <h2 class="text-lg font-extrabold sm:text-2xl" data-reveal>{{ $labels[$group] ?? \Illuminate\Support\Str::headline($group) }}</h2>
                        <x-faq-list :faqs="$items" :open-first="$loop->first" class="mt-4" />
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <x-cta-band title="Still have a question?" lead="Send it over. I read every message and reply personally — usually with a few ideas on how AI could help your business." />
</x-layouts.app>
