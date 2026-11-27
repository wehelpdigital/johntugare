@props(['post', 'index' => 0])
<article class="group card card-hover h-full" data-spotlight data-reveal style="--d: {{ ($index % 3) * 70 }}ms">
    <a href="{{ $post->url() }}" class="flex h-full flex-col p-5 sm:p-6">
        <div class="flex flex-wrap items-center gap-2 text-xs font-bold text-ink-400">
            @if ($post->published_at)
                <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->format('M j, Y') }}</time>
                <span class="size-1 rounded-full bg-leaf-400"></span>
            @endif
            <span>{{ $post->reading_minutes }} min read</span>
        </div>
        <h3 class="h-card mt-3 transition-colors group-hover:text-sun-500">{{ $post->title }}</h3>
        <p class="mt-2 flex-1 text-sm leading-relaxed text-ink-300">{{ $post->excerpt }}</p>
        <div class="mt-4 flex flex-wrap gap-1.5">
            @foreach ($post->tags ?? [] as $tag)
                <span class="chip {{ $loop->first ? 'chip-leaf' : '' }}">{{ $tag }}</span>
            @endforeach
        </div>
        <span class="link-arrow mt-4">Read <x-icon name="arrow-right" /></span>
    </a>
</article>
