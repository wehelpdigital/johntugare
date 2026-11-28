@php
    $services = \App\Support\Content::services();
    $ventures = config('profile.ventures');
    $game = config('profile.game');
@endphp
<footer class="relative overflow-hidden border-t border-white/6 bg-ink-950 pt-12">
    <div class="glow -left-32 top-10 size-80 bg-leaf-500/[0.08]" aria-hidden="true"></div>
    <div class="glow -right-32 bottom-10 size-72 bg-ember-500/[0.06]" aria-hidden="true"></div>

    <div class="container-x relative">
        <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-[1.35fr_0.8fr_1fr_1fr]">
            <div>
                <a href="{{ route('home') }}" class="logo group" aria-label="John Tugare — home">
                    <x-logo-mark class="size-11 transition-transform duration-500 group-hover:-rotate-6" />
                    <span class="leading-none">
                        <span class="logo-word block">JOHN <b>TUGARE</b></span>
                        <span class="mt-1.5 block text-[0.58rem] font-extrabold uppercase tracking-[0.28em] text-ink-400">AI · Marketing · Games · AgTech</span>
                    </span>
                </a>
                <p class="mt-4 max-w-sm text-sm leading-relaxed text-ink-400">{{ config('profile.short_bio') }}</p>
                <div class="mt-4 flex flex-wrap gap-1.5">
                    <a href="{{ route('home') }}" class="chip chip-sun">AI</a>
                    <a href="{{ route('marketing') }}" class="chip chip-ember">Marketing</a>
                    <a href="{{ route('games') }}" class="chip border-[#ff4f86]/30 bg-[#ff4f86]/10 text-[#ff8fb0]">Games</a>
                    <a href="{{ route('agriculture') }}" class="chip chip-leaf">AgTech</a>
                </div>
                <div class="mt-4 flex flex-wrap items-center gap-3 text-xs font-semibold text-ink-300">
                    <span class="inline-flex items-center gap-2"><x-icon name="map-pin" class="size-4 text-leaf-400" /> Pangasinan, Philippines</span>
                    <span class="inline-flex items-center gap-2"><x-icon name="clock" class="size-4 text-sun-500" /> <span data-clock>GMT+8</span> PHT</span>
                </div>
                <div class="mt-5 flex flex-wrap gap-2">
                    <a href="{{ config('profile.social.linkedin') }}" class="btn btn-ghost btn-sm" target="_blank" rel="noopener me"><x-icon name="linkedin" /> LinkedIn</a>
                    <a href="{{ config('profile.social.facebook') }}" class="btn btn-ghost btn-sm" target="_blank" rel="noopener me">Facebook</a>
                </div>
            </div>

            <nav aria-label="Footer — explore">
                <h2 class="text-xs font-extrabold uppercase tracking-[0.2em] text-sun-500">Explore</h2>
                <ul class="mt-4 space-y-2 text-sm font-semibold">
                    @foreach ([['AI Development', route('home')], ['Digital Marketing', route('marketing')], ['Game Development', route('games')], ['Agricultural Technology', route('agriculture')], ['About John', route('about')], ['Work', route('work.index')], ['Insights', route('insights.index')], ['FAQ', route('faq')], ['Contact', route('contact')]] as [$label, $url])
                        <li><a href="{{ $url }}" class="text-ink-300 transition-colors hover:text-sun-500">{{ $label }}</a></li>
                    @endforeach
                </ul>
            </nav>

            <nav aria-label="Footer — AI services" class="max-sm:hidden">
                <h2 class="text-xs font-extrabold uppercase tracking-[0.2em] text-sun-500">Services</h2>
                <ul class="mt-4 space-y-2 text-sm font-semibold">
                    @foreach ($services as $service)
                        <li><a href="{{ $service->url() }}" class="text-ink-300 transition-colors hover:text-sun-500">{{ $service->title }}</a></li>
                    @endforeach
                    <li><a href="{{ route('location.philippines') }}" class="text-ink-300 transition-colors hover:text-sun-500">Custom AI Developer Philippines</a></li>
                    <li><a href="{{ route('location.sea') }}" class="text-ink-300 transition-colors hover:text-sun-500">AI Developer Southeast Asia</a></li>
                </ul>
            </nav>

            <nav aria-label="Footer — ventures">
                <h2 class="text-xs font-extrabold uppercase tracking-[0.2em] text-leaf-400">Ventures</h2>
                <ul class="mt-4 space-y-3 text-sm font-semibold">
                    <li>
                        <a href="{{ $ventures['games']['url'] }}" class="group inline-flex items-center gap-1.5 text-ink-200 transition-colors hover:text-ember-400" target="_blank" rel="noopener">{{ $ventures['games']['name'] }} <x-icon name="arrow-up-right" class="size-3.5 text-ember-400" /></a>
                        <span class="block text-xs font-medium text-ink-500">Indie game studio</span>
                    </li>
                    <li>
                        <a href="{{ $game['url'] }}" class="inline-flex items-center gap-1.5 text-ink-200 transition-colors hover:text-ember-400" target="_blank" rel="noopener">{{ $game['name'] }} <x-icon name="arrow-up-right" class="size-3.5 text-ember-400" /></a>
                        <span class="block text-xs font-medium text-ink-500">Free 3D board game</span>
                    </li>
                    <li>
                        <a href="{{ $ventures['anee']['url'] }}" class="inline-flex items-center gap-1.5 text-ink-200 transition-colors hover:text-leaf-400" target="_blank" rel="noopener">{{ $ventures['anee']['name'] }} <x-icon name="arrow-up-right" class="size-3.5 text-leaf-400" /></a>
                        <span class="block text-xs font-medium text-ink-500">AI farm app for Filipino farmers</span>
                    </li>
                </ul>
            </nav>
        </div>

        <p class="pointer-events-none mt-10 select-none whitespace-nowrap text-center text-[clamp(2rem,9vw,7.5rem)] font-black uppercase leading-[0.8] tracking-tight text-stroke" aria-hidden="true">John Tugare</p>

        <div class="flex flex-col gap-4 border-t border-white/6 py-6 text-xs text-ink-500 sm:flex-row sm:items-center sm:justify-between">
            <p>© {{ now()->year }} John Tugare. AI, games and farm tech from Pangasinan, Philippines.</p>
            <p class="flex flex-wrap gap-5">
                <a href="{{ route('sitemap') }}" class="transition-colors hover:text-sun-500">Sitemap</a>
                <a href="{{ route('llms') }}" class="transition-colors hover:text-sun-500">llms.txt</a>
                <a href="#main" class="inline-flex items-center gap-1 transition-colors hover:text-sun-500">Back to top <x-icon name="arrow-up-right" class="size-3.5 -rotate-45" /></a>
            </p>
        </div>
    </div>
</footer>
