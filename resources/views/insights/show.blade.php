@php
    use App\Support\Schema;

    $pageTitle = $post->seo_title ?: $post->title;
    $published = optional($post->published_at)->toIso8601String();
    $modified = optional($post->updated_at ?? $post->published_at)->toIso8601String();

    $schema = [
        Schema::page('WebPage', $pageTitle, $post->excerpt, $post->url(), ['mainEntity' => ['@id' => $post->url().'#article']]),
        Schema::article($post),
        Schema::breadcrumbs([['Insights', route('insights.index')], [$post->title, $post->url()]]),
    ];
@endphp

<x-layouts.app :title="$pageTitle" :description="$post->excerpt" type="article" :published="$published" :modified="$modified" :schema="$schema">
    <x-page-hero eyebrow="Insight" :crumbs="[['Insights', route('insights.index')], [$post->title, null]]" :lead="$post->excerpt">
        {{ $post->title }}
    </x-page-hero>

    <section class="relative pb-12" aria-label="Article">
        <div class="container-x grid gap-8 lg:grid-cols-[1fr_20rem] lg:gap-10">
            <article class="max-w-3xl">
                <div class="flex flex-wrap items-center gap-4 border-y border-white/[0.07] py-5 text-sm font-semibold text-ink-400" data-reveal>
                    <span class="flex items-center gap-3">
                        <span class="logo-mark size-9 text-xs" aria-hidden="true">JT</span>
                        <span>By <a href="{{ route('about') }}" rel="author" class="font-extrabold text-white hover:text-sun-500">John Tugare</a></span>
                    </span>
                    @if ($post->published_at)
                        <span>·</span>
                        <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->format('F j, Y') }}</time>
                    @endif
                    <span>·</span>
                    <span>{{ $post->reading_minutes }} min read</span>
                </div>

                @if (! empty($post->key_takeaways))
                    <div class="card mt-6 p-5" data-reveal>
                        <h2 class="text-xs font-extrabold uppercase tracking-[0.22em] text-sun-500">Key takeaways</h2>
                        <ul class="mt-3 space-y-3">
                            @foreach ($post->key_takeaways as $takeaway)
                                <li class="flex gap-3 font-semibold text-ink-100"><x-icon name="check" class="mt-1 size-4 shrink-0 text-leaf-400" stroke="2.6" /> {{ $takeaway }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="prose-jt mt-6">{!! $post->bodyHtml() !!}</div>

                <div class="mt-8 flex flex-wrap gap-2">
                    @foreach ($post->tags ?? [] as $tag)
                        <span class="chip">{{ $tag }}</span>
                    @endforeach
                </div>
            </article>

            <aside class="space-y-4 lg:sticky lg:top-24 lg:self-start">
                <div class="card p-5" data-reveal="right">
                    <span class="logo-mark" aria-hidden="true">JT</span>
                    <p class="mt-3 font-extrabold text-white">John Tugare</p>
                    <p class="mt-1 text-sm font-bold text-sun-500">AI Solutions Architect · Philippines</p>
                    <p class="mt-4 text-sm leading-relaxed text-ink-300">{{ config('profile.short_bio') }}</p>
                    <a href="{{ route('contact') }}" class="btn btn-primary btn-sm mt-4">DM me, let’s talk <x-icon name="arrow-up-right" /></a>
                </div>
                @if ($more->isNotEmpty())
                    <div class="card p-5" data-reveal="right" style="--d: 100ms">
                        <h2 class="text-xs font-extrabold uppercase tracking-[0.22em] text-sun-500">Read next</h2>
                        <ul class="mt-3 space-y-3">
                            @foreach ($more as $item)
                                <li><a href="{{ $item->url() }}" class="font-bold leading-snug text-white transition-colors hover:text-sun-500">{{ $item->title }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </aside>
        </div>
    </section>

    <x-cta-band />
</x-layouts.app>
