@props(['post', 'index' => 0])
<article class="group card card-hover h-full" data-spotlight data-reveal style="--d: {{ ($index % 3) * 90 }}ms">
    <a href="{{ $post->url() }}" class="flex h-full flex-col p-7 sm:p-8">
        <div class="flex flex-wrap items-center gap-3 text-xs font-bold text-ink-400">
            @if ($post->published_at)
                <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->format('M j, Y') }}</time>
                <span class="size-1 rounded-full bg-ink-500"></span>
            @endif
            <span>{{ $post->reading_minutes }} min read</span>
        </div>
        <h3 class="h-card mt-4 transition-colors group-hover:text-sun-500">{{ $post->title }}</h3>
        <p class="mt-4 flex-1 leading-relaxed text-ink-300">{{ $post->excerpt }}</p>
        <div class="mt-6 flex flex-wrap gap-2">
            @foreach ($post->tags ?? [] as $tag)
                <span class="chip">{{ $tag }}</span>
            @endforeach
        </div>
        <span class="link-arrow mt-7">Read insight <x-icon name="arrow-right" /></span>
    </a>
</article>
