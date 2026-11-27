@php
    $services = \App\Support\Content::services();
@endphp
<footer class="relative overflow-hidden border-t border-white/6 bg-ink-950 pt-20">
    <div class="glow -left-32 top-10 size-96 bg-sun-500/[0.06]" aria-hidden="true"></div>

    <div class="container-x relative">
        <div class="grid gap-12 lg:grid-cols-[1.4fr_1fr_1fr_1fr]">
            <div>
                <a href="{{ route('home') }}" class="logo" aria-label="John Tugare — home">
                    <span class="logo-mark" aria-hidden="true">JT</span>
                    <span class="logo-word">JOHN <b>TUGARE</b></span>
                </a>
                <p class="mt-6 max-w-sm leading-relaxed text-ink-400">{{ config('profile.short_bio') }}</p>
                <div class="mt-6 flex flex-wrap items-center gap-3 text-sm font-semibold text-ink-300">
                    <span class="inline-flex items-center gap-2"><x-icon name="map-pin" class="size-4 text-sun-500" /> Pangasinan, Philippines</span>
                    <span class="inline-flex items-center gap-2"><x-icon name="clock" class="size-4 text-sun-500" /> <span data-clock>GMT+8</span> PHT</span>
                </div>
                <a href="{{ config('profile.social.linkedin') }}" class="btn btn-ghost btn-sm mt-7" target="_blank" rel="noopener me"><x-icon name="linkedin" /> Connect on LinkedIn</a>
            </div>

            <nav aria-label="Footer — explore">
                <h2 class="text-xs font-extrabold uppercase tracking-[0.2em] text-sun-500">Explore</h2>
                <ul class="mt-5 space-y-3 text-[0.95rem] font-semibold">
                    @foreach ([['About John', route('about')], ['Services', route('services.index')], ['Work', route('work.index')], ['Insights', route('insights.index')], ['FAQ', route('faq')], ['Contact', route('contact')]] as [$label, $url])
                        <li><a href="{{ $url }}" class="text-ink-300 transition-colors hover:text-sun-500">{{ $label }}</a></li>
                    @endforeach
                </ul>
            </nav>

            <nav aria-label="Footer — services">
                <h2 class="text-xs font-extrabold uppercase tracking-[0.2em] text-sun-500">Services</h2>
                <ul class="mt-5 space-y-3 text-[0.95rem] font-semibold">
                    @foreach ($services as $service)
                        <li><a href="{{ $service->url() }}" class="text-ink-300 transition-colors hover:text-sun-500">{{ $service->title }}</a></li>
                    @endforeach
                </ul>
            </nav>

            <nav aria-label="Footer — regions">
                <h2 class="text-xs font-extrabold uppercase tracking-[0.2em] text-sun-500">Regions</h2>
                <ul class="mt-5 space-y-3 text-[0.95rem] font-semibold">
                    <li><a href="{{ route('location.philippines') }}" class="text-ink-300 transition-colors hover:text-sun-500">Custom AI Developer Philippines</a></li>
                    <li><a href="{{ route('location.sea') }}" class="text-ink-300 transition-colors hover:text-sun-500">AI Developer Southeast Asia</a></li>
                    <li><a href="{{ route('services.show', 'ai-business-development') }}" class="text-ink-300 transition-colors hover:text-sun-500">AI Business Developer Philippines</a></li>
                    <li><a href="{{ route('services.show', 'agritech-ai') }}" class="text-ink-300 transition-colors hover:text-sun-500">AgTech AI, Pangasinan</a></li>
                </ul>
            </nav>
        </div>

        <p class="pointer-events-none mt-20 select-none text-center whitespace-nowrap text-[clamp(2.5rem,11vw,11rem)] font-black uppercase leading-[0.8] tracking-tight text-stroke" aria-hidden="true">John Tugare</p>

        <div class="flex flex-col gap-4 border-t border-white/6 py-8 text-sm text-ink-500 sm:flex-row sm:items-center sm:justify-between">
            <p>© {{ now()->year }} John Tugare. Custom AI innovation from the Philippines for Southeast Asia.</p>
            <p class="flex flex-wrap gap-5">
                <a href="{{ route('sitemap') }}" class="transition-colors hover:text-sun-500">Sitemap</a>
                <a href="{{ route('llms') }}" class="transition-colors hover:text-sun-500">llms.txt</a>
                <a href="#main" class="inline-flex items-center gap-1 transition-colors hover:text-sun-500">Back to top <x-icon name="arrow-up-right" class="size-3.5 -rotate-45" /></a>
            </p>
        </div>
    </div>
</footer>
