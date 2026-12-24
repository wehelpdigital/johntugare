@php
    use App\Support\Schema;

    $pageTitle = $project->title.' — Case Study';
    $pageDescription = \Illuminate\Support\Str::limit($project->summary, 158);

    $schema = [
        Schema::page('WebPage', $pageTitle, $pageDescription, $project->url(), ['mainEntity' => ['@id' => $project->url().'#work']]),
        Schema::project($project),
        Schema::breadcrumbs([['Work', route('work.index')], [$project->title, $project->url()]]),
    ];
@endphp

<x-layouts.app :title="$pageTitle" :description="$pageDescription" :schema="$schema">
    <x-page-hero :eyebrow="$project->category" :crumbs="[['Work', route('work.index')], [$project->title, null]]" :lead="$project->summary">
        {{ $project->title }}
    </x-page-hero>

    <section class="relative pb-10" aria-label="Project overview">
        <div class="container-x">
            <div class="group overflow-hidden rounded-3xl border border-ink-950/10" data-reveal="scale">
                <x-project-visual :project="$project" class="aspect-[16/9] sm:aspect-[21/9]" :eager="true" />
            </div>

            <dl class="mt-5 grid grid-cols-2 gap-px overflow-hidden rounded-2xl border border-ink-950/[0.07] bg-ink-950/[0.07] lg:grid-cols-4" data-reveal>
                @foreach ([['Client', $project->client_type], ['Category', $project->category], ['Year', $project->year], ['Role', 'Strategy & build']] as [$term, $value])
                    <div class="bg-paper p-5 sm:p-6">
                        <dt class="text-xs font-extrabold uppercase tracking-[0.18em] text-ink-500">{{ $term }}</dt>
                        <dd class="mt-2 font-bold text-ink-950">{{ $value }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>

    <section class="relative pb-12" aria-label="Case study">
        <div class="container-x grid gap-8 lg:grid-cols-[1.2fr_0.8fr] lg:gap-10">
            <div class="space-y-8">
                <div data-reveal>
                    <p class="eyebrow">The challenge</p>
                    <p class="mt-3 text-lg leading-relaxed text-ink-800">{{ $project->challenge }}</p>
                </div>
                <div data-reveal>
                    <p class="eyebrow">The solution</p>
                    <p class="mt-3 text-lg leading-relaxed text-ink-800">{{ $project->solution }}</p>
                </div>
                @if (! empty($project->features))
                    <div data-reveal>
                        <p class="eyebrow">Key features</p>
                        <ul class="mt-4 grid gap-4 sm:grid-cols-2">
                            @foreach ($project->features as $feature)
                                <li class="flex gap-3 rounded-xl border border-ink-950/[0.08] bg-ink-950/[0.03] p-4 font-semibold text-ink-900"><x-icon name="spark" class="mt-0.5 size-4 shrink-0 text-sun-700" /> {{ $feature }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            <aside class="space-y-4 lg:sticky lg:top-24 lg:self-start">
                <div class="rounded-2xl bg-sun-500 p-5 text-night-900" data-reveal="right">
                    <h2 class="text-xs font-black uppercase tracking-[0.22em] text-night-900/70">Results</h2>
                    <ul class="mt-3 space-y-3.5">
                        @foreach ($project->results ?? [] as $result)
                            <li class="flex gap-3 font-bold"><x-icon name="check" class="mt-0.5 size-4 shrink-0" stroke="2.8" /> {{ $result }}</li>
                        @endforeach
                    </ul>
                </div>
                @if ($project->external_url)
                    <a href="{{ $project->external_url }}" class="btn {{ $project->icon === 'gamepad' ? 'btn-ember' : ($project->icon === 'leaf' ? 'btn-leaf' : 'btn-primary') }} w-full" target="_blank" rel="noopener" data-reveal="right">
                        {{ $project->icon === 'gamepad' ? 'Play free in your browser' : 'Visit '.parse_url($project->external_url, PHP_URL_HOST) }} <x-icon name="external" />
                    </a>
                @endif
                <div class="card p-5" data-reveal="right" style="--d: 100ms">
                    <h2 class="text-xs font-extrabold uppercase tracking-[0.22em] text-sun-700">Stack</h2>
                    <div class="mt-3 flex flex-wrap gap-2">
                        @foreach ($project->stack ?? [] as $tech)
                            <span class="chip">{{ $tech }}</span>
                        @endforeach
                    </div>
                </div>
            </aside>
        </div>
    </section>

    @if ($next && $next->slug !== $project->slug)
        <section class="border-t border-ink-950/[0.06] py-10" aria-label="Next case study">
            <div class="container-x">
                <a href="{{ $next->url() }}" class="group flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <span>
                        <span class="text-xs font-extrabold uppercase tracking-[0.22em] text-ink-500">Next case study</span>
                        <span class="mt-2 block text-lg font-black text-ink-950 transition-colors group-hover:text-sun-700 sm:text-2xl">{{ $next->title }}</span>
                    </span>
                    <span class="grid size-16 shrink-0 place-items-center rounded-full bg-sun-500 text-night-900 transition-transform duration-500 group-hover:rotate-45"><x-icon name="arrow-up-right" class="size-7" /></span>
                </a>
            </div>
        </section>
    @endif

    <x-cta-band />
</x-layouts.app>
