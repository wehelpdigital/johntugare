@props([
    'id' => 'hero-title',
    'kicker' => null,
    'badge' => null,
    'badgeIcon' => 'spark',
    'lead' => null,
    'facts' => [],
])
{{--
    Shared semi-formal hero for the four pillar pages.
    $facts: array of [value (trusted HTML, may contain a data-count span), label].
--}}
<section {{ $attributes->class(['relative py-10 sm:py-12 lg:py-14']) }} aria-labelledby="{{ $id }}">
    <div class="container-x grid items-center gap-10 lg:grid-cols-[1.12fr_0.88fr] lg:gap-14">
        <div>
            @if ($badge && ! isset($media))
                <p class="badge-accent hero-fade mb-5" style="--d: .05s"><x-icon :name="$badgeIcon" /> {{ $badge }}</p>
            @endif

            <div @class(['flex items-center gap-3 sm:gap-5' => isset($mark)])>
                @isset($mark)
                    <div class="hero-fade w-14 shrink-0 sm:w-20 lg:w-24" style="--d: .1s">{{ $mark }}</div>
                @endisset
                <h1 id="{{ $id }}" class="min-w-0">
                    @if ($kicker)
                        <span class="hero-fade block text-xs font-bold uppercase tracking-[0.16em] text-ink-500" style="--d: .1s">{{ $kicker }}</span>
                    @endif
                    <span class="h-display hero-fade mt-3 block" style="--d: .18s">{{ $slot }}</span>
                </h1>
            </div>

            @if ($lead)
                <p class="text-lead hero-fade mt-4 max-w-xl" style="--d: .3s">{{ $lead }}</p>
            @endif

            @isset($actions)
                <div class="hero-fade mt-6 flex flex-wrap gap-3" style="--d: .4s">{{ $actions }}</div>
            @endisset

            @if (count($facts))
                <dl class="fact-strip hero-fade mt-7 max-w-xl" style="--d: .5s">
                    @foreach ($facts as [$value, $label])
                        <div class="flex flex-col-reverse">
                            <dt class="fact-label">{{ $label }}</dt>
                            <dd class="fact-value">{!! $value !!}</dd>
                        </div>
                    @endforeach
                </dl>
            @endif
        </div>

        @isset($media)
            <div class="hero-fade relative mx-auto w-full max-w-md lg:mr-0" style="--d: .2s">
                @if ($badge)
                    <p class="badge-accent hero-badge-float"><x-icon :name="$badgeIcon" /> {{ $badge }}</p>
                @endif
                {{ $media }}
            </div>
        @endisset
    </div>
</section>
