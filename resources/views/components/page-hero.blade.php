@props(['eyebrow' => null, 'lead' => null, 'crumbs' => []])
{{-- Hero for inner pages. $crumbs: array of [label, url|null]. --}}
<section class="relative overflow-hidden pb-16 pt-36 sm:pb-20 sm:pt-44">
    <div class="absolute inset-0 bg-dots bg-dots-fade opacity-70" aria-hidden="true"></div>
    <div class="glow -right-40 -top-40 size-[34rem] bg-sun-500/10" aria-hidden="true"></div>
    <div class="glow -left-40 top-20 size-[26rem] bg-ember-500/10" aria-hidden="true"></div>
    <svg class="pointer-events-none absolute -right-24 bottom-0 hidden w-[38rem] text-ember-500/50 lg:block" viewBox="0 0 600 200" fill="none" aria-hidden="true">
        <path class="brush-stroke" style="--len: 700; --d: .3s" d="M10 170C120 120 240 150 330 90S520 30 590 20" stroke="currentColor" stroke-width="14" stroke-linecap="round"/>
        <path class="brush-stroke" style="--len: 600; --d: .5s" d="M60 190C170 160 280 175 380 120S520 80 570 70" stroke="#f1c40f" stroke-opacity=".6" stroke-width="5" stroke-linecap="round"/>
    </svg>

    <div class="container-x relative">
        @if (count($crumbs))
            <nav aria-label="Breadcrumb" class="hero-fade mb-8" style="--d: .05s">
                <ol class="flex flex-wrap items-center gap-2 text-xs font-bold uppercase tracking-[0.14em] text-ink-400">
                    <li><a href="{{ route('home') }}" class="transition-colors hover:text-sun-500">Home</a></li>
                    @foreach ($crumbs as [$label, $url])
                        <li aria-hidden="true" class="text-ink-600">/</li>
                        <li>
                            @if ($url && ! $loop->last)
                                <a href="{{ $url }}" class="transition-colors hover:text-sun-500">{{ $label }}</a>
                            @else
                                <span class="text-ink-200" aria-current="page">{{ $label }}</span>
                            @endif
                        </li>
                    @endforeach
                </ol>
            </nav>
        @endif

        @if ($eyebrow)
            <p class="eyebrow hero-fade" style="--d: .1s">{{ $eyebrow }}</p>
        @endif
        <h1 class="hero-fade mt-6 max-w-5xl text-[clamp(2.4rem,6vw,4.75rem)] font-black uppercase leading-[1] tracking-tight" style="--d: .18s">
            {{ $slot }}
        </h1>
        @if ($lead)
            <p class="text-lead hero-fade mt-7 max-w-3xl" style="--d: .45s">{{ $lead }}</p>
        @endif
        @isset($actions)
            <div class="hero-fade mt-9 flex flex-wrap gap-4" style="--d: .6s">{{ $actions }}</div>
        @endisset
    </div>
</section>
