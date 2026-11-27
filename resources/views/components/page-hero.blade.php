@props(['eyebrow' => null, 'lead' => null, 'crumbs' => []])
{{-- Hero for inner pages. $crumbs: array of [label, url|null]. --}}
<section class="relative overflow-hidden pb-8 pt-24 sm:pb-10 sm:pt-28">
    <div class="absolute inset-0 bg-dots bg-dots-fade opacity-60" aria-hidden="true"></div>
    <div class="glow -right-40 -top-40 size-[28rem] bg-sun-500/10" aria-hidden="true"></div>
    <div class="glow -left-40 top-10 size-[24rem] bg-leaf-500/[0.12]" aria-hidden="true"></div>
    <svg class="pointer-events-none absolute -right-24 bottom-0 hidden w-[30rem] lg:block" viewBox="0 0 600 200" fill="none" aria-hidden="true">
        <path class="brush-stroke" style="--len: 700; --d: .3s" d="M10 170C120 120 240 150 330 90S520 30 590 20" stroke="#ee8a1c" stroke-opacity=".5" stroke-width="12" stroke-linecap="round"/>
        <path class="brush-stroke" style="--len: 600; --d: .5s" d="M60 190C170 160 280 175 380 120S520 80 570 70" stroke="#6b9f3d" stroke-opacity=".7" stroke-width="5" stroke-linecap="round"/>
    </svg>

    <div class="container-x relative">
        @if (count($crumbs))
            <nav aria-label="Breadcrumb" class="hero-fade mb-5" style="--d: .05s">
                <ol class="flex flex-wrap items-center gap-2 text-[0.68rem] font-bold uppercase tracking-[0.14em] text-ink-400">
                    <li><a href="{{ route('home') }}" class="transition-colors hover:text-sun-500">Home</a></li>
                    @foreach ($crumbs as [$label, $url])
                        <li aria-hidden="true" class="text-leaf-500">/</li>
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
        <h1 class="hero-fade mt-3 max-w-4xl text-[clamp(1.9rem,4.4vw,3.3rem)] font-black uppercase leading-[1.02] tracking-tight" style="--d: .16s">
            {{ $slot }}
        </h1>
        @if ($lead)
            <p class="text-lead hero-fade mt-4 max-w-2xl" style="--d: .35s">{{ $lead }}</p>
        @endif
        @isset($actions)
            <div class="hero-fade mt-6 flex flex-wrap gap-3" style="--d: .5s">{{ $actions }}</div>
        @endisset
    </div>
</section>
