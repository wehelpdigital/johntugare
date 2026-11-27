@props(['service', 'index' => 0])
<article class="group card card-hover h-full" data-spotlight data-reveal style="--d: {{ ($index % 3) * 90 }}ms">
    <a href="{{ $service->url() }}" class="flex h-full flex-col p-7 sm:p-8">
        <div class="flex items-start justify-between gap-4">
            <span class="icon-badge"><x-icon :name="$service->icon" class="size-6" /></span>
            <span class="text-stroke text-5xl font-black leading-none">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
        </div>
        <h3 class="h-card mt-7">{{ $service->title }}</h3>
        <p class="mt-2 text-sm font-bold text-sun-500">{{ $service->tagline }}</p>
        <p class="mt-4 flex-1 leading-relaxed text-ink-300">{{ $service->summary }}</p>
        <span class="link-arrow mt-7">Explore service <x-icon name="arrow-right" /></span>
    </a>
</article>
