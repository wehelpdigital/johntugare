@props(['service', 'index' => 0])
@php($isLeaf = $index % 2 === 1)
<article class="group card card-hover h-full" data-spotlight data-reveal style="--d: {{ ($index % 3) * 70 }}ms">
    <a href="{{ $service->url() }}" class="flex h-full flex-col p-5 sm:p-6">
        <div class="flex items-center gap-3">
            <span @class(['icon-badge', 'icon-badge-leaf' => $isLeaf])><x-icon :name="$service->icon" class="size-5" /></span>
            <h3 class="h-card">{{ $service->title }}</h3>
        </div>
        <p @class(['mt-3 text-xs font-bold', 'text-leaf-300' => $isLeaf, 'text-sun-500' => ! $isLeaf])>{{ $service->tagline }}</p>
        <p class="mt-2 flex-1 text-sm leading-relaxed text-ink-300">{{ $service->summary }}</p>
        <span class="link-arrow mt-4">Explore <x-icon name="arrow-right" /></span>
    </a>
</article>
