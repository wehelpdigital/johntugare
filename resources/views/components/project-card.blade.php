@props(['project', 'index' => 0])
<article class="group card card-hover flex h-full flex-col" data-spotlight data-reveal style="--d: {{ ($index % 3) * 70 }}ms">
    <a href="{{ $project->url() }}" class="flex h-full flex-col">
        <x-project-visual :project="$project" :index="$index" class="aspect-[16/9]" />
        <div class="flex flex-1 flex-col p-5">
            <p class="text-[0.65rem] font-extrabold uppercase tracking-[0.16em] text-ink-500">{{ $project->client_type }} · {{ $project->year }}</p>
            <h3 class="h-card mt-2 transition-colors group-hover:text-sun-700">{{ $project->title }}</h3>
            <p class="mt-2 flex-1 text-sm leading-relaxed text-ink-600 max-sm:line-clamp-3">{{ $project->summary }}</p>
            <div class="mt-4 flex flex-wrap gap-1.5 max-sm:hidden">
                @foreach (array_slice($project->stack ?? [], 0, 4) as $tech)
                    <span class="chip">{{ $tech }}</span>
                @endforeach
            </div>
            <span class="link-arrow mt-4">Case study <x-icon name="arrow-right" /></span>
        </div>
    </a>
</article>
