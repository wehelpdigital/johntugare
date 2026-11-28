@props(['tone' => 'ember'])
{{-- Websites John designed and developed, shown in browser frames. Deliberately not linked. --}}
<ul {{ $attributes->class(['web-showcase-list grid gap-4 md:grid-cols-2 lg:grid-cols-6']) }} aria-label="Websites I’ve built">
    @foreach (config('profile.websites') as $site)
        <li @class([
            'web-card group',
            'lg:col-span-3' => $loop->index < 2,
            'lg:col-span-2' => $loop->index >= 2,
            'md:col-span-2' => $loop->last && $loop->count % 2 === 1,
        ]) data-reveal style="--d: {{ ($loop->index % 3) * 80 }}ms">
            <figure class="web-frame">
                <div class="web-bar" aria-hidden="true">
                    <span class="web-dots"><i></i><i></i><i></i></span>
                    <span class="web-url"><x-icon name="globe" class="size-3" />{{ $site['domain'] }}</span>
                </div>
                <div class="web-shot">
                    @if (file_exists(public_path("images/{$site['image']}-640.webp")))
                        <x-picture :name="$site['image']" :widths="[640, 960]" sizes="(min-width: 1024px) 40vw, (min-width: 768px) 50vw, 100vw" :alt="'Homepage of the '.$site['name'].' website, designed and developed by John Tugare'" class="absolute inset-0" img-class="web-shot-img" />
                    @else
                        <span class="web-placeholder" aria-hidden="true">{{ $site['name'] }}</span>
                    @endif
                </div>
                <figcaption class="p-5">
                    <span @class(['block text-[0.65rem] font-extrabold uppercase tracking-[0.18em]', 'text-ember-700' => $tone === 'ember', 'text-sun-700' => $tone !== 'ember'])>{{ $site['industry'] }}</span>
                    <span class="h-card mt-1.5 block">{{ $site['name'] }}</span>
                    <span class="mt-2 block text-sm leading-relaxed text-ink-600">{{ $site['summary'] }}</span>
                    <span class="mt-3 flex flex-wrap gap-1.5">
                        @foreach ($site['tags'] as $tag)
                            <span class="web-tag">{{ $tag }}</span>
                        @endforeach
                    </span>
                </figcaption>
            </figure>
        </li>
    @endforeach
</ul>
