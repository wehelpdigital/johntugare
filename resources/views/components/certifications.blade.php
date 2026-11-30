@props(['compact' => false, 'cols' => 4])
{{-- John's professional certifications. --}}
<ul {{ $attributes->class(['grid gap-3 sm:grid-cols-2', 'lg:grid-cols-4' => $cols === 4, 'lg:grid-cols-2 xl:grid-cols-3' => $cols === 3, 'lg:grid-cols-2' => $cols === 2, 'lg:grid-cols-1' => $cols === 1]) }} aria-label="Certifications">
    @foreach (config('profile.certifications') as $cert)
        <li class="cert-card" data-reveal style="--d: {{ $loop->index * 70 }}ms">
            <span class="cert-logo"><img src="{{ asset($cert['logo']) }}" alt="{{ $cert['issuer'] }} logo" width="40" height="40" loading="lazy" decoding="async"></span>
            <span class="min-w-0">
                <span class="block text-[0.65rem] font-extrabold uppercase tracking-[0.18em] text-ember-700">{{ $cert['issuer'] }}</span>
                <span class="mt-1 block text-sm font-extrabold leading-snug text-ink-950">{{ $cert['name'] }}</span>
                @unless ($compact)
                    <span class="mt-1 block text-xs leading-relaxed text-ink-500">{{ $cert['description'] }}</span>
                @endunless
            </span>
        </li>
    @endforeach
</ul>
