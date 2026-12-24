@props(['eyebrow' => null, 'lead' => null, 'crumbs' => []])
{{-- Hero for inner pages. $crumbs: array of [label, url|null]. --}}
<section class="facet-stage overflow-hidden pb-8 pt-24 sm:pb-10 sm:pt-28">
    <x-facet-bits preset="page" />
    <x-facets corner="tr" class="page-facets" />

    <div class="container-x relative">
        @if (count($crumbs))
            <nav aria-label="Breadcrumb" class="hero-fade mb-5" style="--d: .05s">
                <ol class="flex flex-wrap items-center gap-2 text-xs font-semibold text-ink-500">
                    <li><a href="{{ route('home') }}" class="transition-colors hover:text-sun-700">Home</a></li>
                    @foreach ($crumbs as [$label, $url])
                        <li aria-hidden="true" class="text-ink-300">/</li>
                        <li>
                            @if ($url && ! $loop->last)
                                <a href="{{ $url }}" class="transition-colors hover:text-sun-700">{{ $label }}</a>
                            @else
                                <span class="text-ink-800" aria-current="page">{{ $label }}</span>
                            @endif
                        </li>
                    @endforeach
                </ol>
            </nav>
        @endif

        @if ($eyebrow)
            <p class="eyebrow hero-fade" style="--d: .1s">{{ $eyebrow }}</p>
        @endif
        <h1 class="hero-fade mt-3 max-w-4xl text-[clamp(1.85rem,3.8vw,2.9rem)] font-extrabold leading-[1.1] tracking-tight" style="--d: .16s">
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
