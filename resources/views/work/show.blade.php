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

    <section class="relative pb-20" aria-label="Project overview">
        <div class="container-x">
            <div class="group overflow-hidden rounded-3xl border border-white/10" data-reveal="scale">
                <x-project-visual :project="$project" class="aspect-[16/9] sm:aspect-[21/9]" :eager="true" />
            </div>

            <dl class="mt-8 grid grid-cols-2 gap-px overflow-hidden rounded-2xl border border-white/[0.07] bg-white/[0.07] lg:grid-cols-4" data-reveal>
                @foreach ([['Client', $project->client_type], ['Category', $project->category], ['Year', $project->year], ['Role', 'Strategy & build']] as [$term, $value])
                    <div class="bg-ink-900 p-5 sm:p-6">
                        <dt class="text-xs font-extrabold uppercase tracking-[0.18em] text-ink-400">{{ $term }}</dt>
                        <dd class="mt-2 font-bold text-white">{{ $value }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>

    <section class="relative pb-24" aria-label="Case study">
        <div class="container-x grid gap-14 lg:grid-cols-[1.2fr_0.8fr] lg:gap-16">
            <div class="space-y-14">
                <div data-reveal>
                    <p class="eyebrow">The challenge</p>
                    <p class="mt-5 text-xl leading-relaxed text-ink-200">{{ $project->challenge }}</p>
                </div>
                <div data-reveal>
                    <p class="eyebrow">The solution</p>
                    <p class="mt-5 text-xl leading-relaxed text-ink-200">{{ $project->solution }}</p>
                </div>
                @if (! empty($project->features))
                    <div data-reveal>
                        <p class="eyebrow">Key features</p>
                        <ul class="mt-6 grid gap-4 sm:grid-cols-2">
                            @foreach ($project->features as $feature)
                                <li class="flex gap-3 rounded-xl border border-white/[0.08] bg-white/[0.03] p-4 font-semibold text-ink-100"><x-icon name="spark" class="mt-0.5 size-4 shrink-0 text-sun-500" /> {{ $feature }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            <aside class="space-y-6 lg:sticky lg:top-28 lg:self-start">
                <div class="rounded-2xl bg-sun-500 p-7 text-ink-950" data-reveal="right">
                    <h2 class="text-xs font-black uppercase tracking-[0.22em] text-ink-950/70">Results</h2>
                    <ul class="mt-5 space-y-3.5">
                        @foreach ($project->results ?? [] as $result)
                            <li class="flex gap-3 font-bold"><x-icon name="check" class="mt-0.5 size-4 shrink-0" stroke="2.8" /> {{ $result }}</li>
                        @endforeach
                    </ul>
                </div>
                <div class="card p-7" data-reveal="right" style="--d: 100ms">
                    <h2 class="text-xs font-extrabold uppercase tracking-[0.22em] text-sun-500">Stack</h2>
                    <div class="mt-5 flex flex-wrap gap-2">
                        @foreach ($project->stack ?? [] as $tech)
                            <span class="chip">{{ $tech }}</span>
                        @endforeach
                    </div>
                </div>
            </aside>
        </div>
    </section>

    @if ($next && $next->slug !== $project->slug)
        <section class="border-t border-white/[0.06] py-16" aria-label="Next case study">
            <div class="container-x">
                <a href="{{ $next->url() }}" class="group flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <span>
                        <span class="text-xs font-extrabold uppercase tracking-[0.22em] text-ink-400">Next case study</span>
                        <span class="mt-2 block text-2xl font-black text-white transition-colors group-hover:text-sun-500 sm:text-4xl">{{ $next->title }}</span>
                    </span>
                    <span class="grid size-16 shrink-0 place-items-center rounded-full bg-sun-500 text-ink-950 transition-transform duration-500 group-hover:rotate-45"><x-icon name="arrow-up-right" class="size-7" /></span>
                </a>
            </div>
        </section>
    @endif

    <x-cta-band />
</x-layouts.app>
