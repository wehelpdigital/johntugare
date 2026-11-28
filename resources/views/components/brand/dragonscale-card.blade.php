{{-- Salpakan Tactics! card styled after dragonscalegames.digital (colours, Lilita One + Fredoka, ledge buttons). --}}
@php
    $game = config('profile.game');
    $studio = config('profile.ventures.games');
@endphp
<article {{ $attributes->class(['dsg-card']) }} aria-labelledby="dsg-card-title">
    <div class="grid items-center gap-6 lg:grid-cols-[1.05fr_1fr] lg:gap-10">
        <div>
            <div class="flex flex-wrap items-center gap-2">
                <span class="dsg-studio">DragonScaleGames</span>
                <span class="dsg-chip dsg-chip-live">Out now</span>
                <span class="dsg-chip max-sm:hidden">Free to play</span>
            </div>
            <picture class="mt-4 block">
                <source type="image/webp" srcset="{{ asset('images/salpakan-tactics-logo-320.webp') }} 320w, {{ asset('images/salpakan-tactics-logo-640.webp') }} 640w" sizes="260px">
                <img src="{{ asset('images/salpakan-tactics-logo-320.png') }}" alt="{{ $game['name'] }}" width="320" height="237" loading="lazy" decoding="async" class="dsg-logo">
            </picture>
            <h3 id="dsg-card-title" class="mt-3">Hidden ranks. Bold bluffs. One flag to capture.</h3>
            <p class="dsg-lead mt-2">{{ $game['description'] }}</p>
            <div class="mt-4 flex flex-wrap gap-2">
                <a class="dsg-platform is-live" href="{{ $game['play_url'] }}" target="_blank" rel="noopener">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.6 2.6 3.9 5.6 3.9 9s-1.3 6.4-3.9 9c-2.6-2.6-3.9-5.6-3.9-9S9.4 5.6 12 3z"/></svg>
                    Web browser <em>Play now</em>
                </a>
                <span class="dsg-platform">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="6" y="2.5" width="12" height="19" rx="2.5"/><path d="M10.5 18.5h3"/></svg>
                    Android <em>Soon</em>
                </span>
                <span class="dsg-platform">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2.5" y="4" width="19" height="13" rx="2"/><path d="M8 21h8M12 17v4"/></svg>
                    Steam <em>Soon</em>
                </span>
            </div>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ $game['play_url'] }}" class="dsg-btn dsg-btn-gold" target="_blank" rel="noopener">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 4.5v15a1 1 0 0 0 1.5.86l12.4-7.5a1 1 0 0 0 0-1.72L8.5 3.64A1 1 0 0 0 7 4.5z"/></svg>
                    Play now
                </a>
                <a href="{{ $game['url'] }}" class="dsg-btn dsg-btn-ghost" target="_blank" rel="noopener">
                    More about it
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg>
                </a>
            </div>
        </div>
        <figure class="dsg-shot max-sm:hidden">
            <x-picture name="salpakan-tactics-gameplay-match" :widths="[640, 960]" sizes="(min-width: 1024px) 34vw, 90vw" alt="A Salpakan Tactics! match against the AI General, with power-up cards and a 30-second clock" width="960" height="540" img-class="w-full" />
        </figure>
    </div>
    <p class="dsg-foot mt-6">Made in the Philippines by <a href="{{ $studio['url'] }}" target="_blank" rel="noopener">Dragon Scale Games</a> — John Tugare’s indie studio.</p>
</article>
