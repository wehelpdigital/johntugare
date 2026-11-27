@props(['project', 'index' => 0])
<article class="group card card-hover flex h-full flex-col" data-spotlight data-reveal style="--d: {{ ($index % 3) * 90 }}ms">
    <a href="{{ $project->url() }}" class="flex h-full flex-col">
        <x-project-visual :project="$project" class="aspect-[16/10]" />
        <div class="flex flex-1 flex-col p-7">
            <p class="text-xs font-extrabold uppercase tracking-[0.18em] text-ink-400">{{ $project->client_type }} · {{ $project->year }}</p>
            <h3 class="h-card mt-3 transition-colors group-hover:text-sun-500">{{ $project->title }}</h3>
            <p class="mt-3 flex-1 leading-relaxed text-ink-300">{{ $project->summary }}</p>
            <div class="mt-6 flex flex-wrap gap-2">
                @foreach (array_slice($project->stack ?? [], 0, 4) as $tech)
                    <span class="chip">{{ $tech }}</span>
                @endforeach
            </div>
            <span class="link-arrow mt-7">Read case study <x-icon name="arrow-right" /></span>
        </div>
    </a>
</article>
