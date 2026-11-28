{{-- Anee.io card styled after anee.io (field photo with green shade, Instrument Sans + Nunito Sans, gold shimmer, phone). --}}
@php
    $aneeUrl = config('profile.ventures.anee.url');
@endphp
<article {{ $attributes->class(['anee-card']) }} aria-labelledby="anee-card-title">
    <x-picture name="anee-io-farmers-planting-rice" :widths="[800, 1200]" sizes="(min-width: 1024px) 1180px, 100vw" alt="" width="1200" height="896" class="contents" img-class="anee-bg" />
    <div class="anee-shade" aria-hidden="true"></div>
    <div class="anee-glow" aria-hidden="true"></div>

    <div class="grid items-center gap-10 p-6 pb-10 sm:p-10 lg:grid-cols-[1.15fr_0.85fr]">
        <div>
            <span class="anee-chip">
                <svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 2a1 1 0 011 1v1.07A6 6 0 0116 10c0 4-3 6-6 8-3-2-6-4-6-8a6 6 0 015-5.93V3a1 1 0 011-1z"/></svg>
                anee.io · For Palay, Mais, and more
            </span>
            <h3 id="anee-card-title" class="mt-4">
                Everything Your Farm Needs for a
                <span class="anee-mark"><span class="anee-shimmer">Higher</span> <span class="anee-shimmer">Yield.</span><svg class="anee-mark-line" viewBox="0 0 300 24" preserveAspectRatio="none" aria-hidden="true"><path d="M6 13 Q 150 27, 294 5"/></svg></span>
            </h3>
            <p class="anee-lede mt-5">
                The farm app for Filipino farmers who grow palay, mais and gulay. <strong>Anee, your smart farm technician,</strong> watches your field and the weather ahead, and tells you what to do and when. More than 60 tools, all in one app.
            </p>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ $aneeUrl }}" class="anee-btn" target="_blank" rel="noopener">
                    Try Anee.io free
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5-5 5M6 12h12"/></svg>
                </a>
                @unless (request()->routeIs('agriculture'))
                    <a href="{{ route('agriculture') }}" class="anee-btn anee-btn-outline">Why I built it</a>
                @endunless
            </div>
            <ul class="anee-trust mt-5">
                @foreach (['Free forever on Libre', 'No card needed', 'Built by a farmer'] as $item)
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>{{ $item }}</li>
                @endforeach
            </ul>
        </div>

        <figure class="anee-phone mx-auto max-sm:hidden" aria-label="The Anee Auto screen in the Anee.io app">
            <div class="anee-phone-screen">
                <x-picture name="anee-io-app-anee-auto-screen" :widths="[420]" sizes="13rem" alt="Anee Auto planning a wet-season palay crop in the Anee.io app" width="420" height="910" img-class="size-full object-cover object-top" />
            </div>
            <figcaption class="anee-cue">
                <img src="{{ asset('images/anee-io-anee-avatar-80.webp') }}" alt="" width="80" height="80" loading="lazy">
                Anee Auto, your day
            </figcaption>
        </figure>
    </div>
</article>
