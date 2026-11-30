@php
    $services = \App\Support\Content::services();
    $ventures = config('profile.ventures');
    $game = config('profile.game');
@endphp
<footer class="relative overflow-hidden border-t border-ink-950/8 bg-mist pt-12">

    <div class="container-x relative">
        <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-[1.35fr_0.8fr_1fr_1fr]">
            <div>
                <a href="{{ route('home') }}" class="logo group" aria-label="John Tugare — home">
                    <x-logo-mark class="size-11" />
                    <span class="leading-none">
                        <span class="logo-word block">John Tugare</span>
                        <span class="mt-1.5 block text-[0.62rem] font-semibold uppercase tracking-[0.18em] text-ink-500">AI · Marketing · Games · AgTech · Speaking</span>
                    </span>
                </a>
                <p class="mt-4 max-w-sm text-sm leading-relaxed text-ink-500">{{ config('profile.short_bio') }}</p>
                <div class="mt-4 flex flex-wrap gap-1.5">
                    <a href="{{ route('home') }}" class="chip chip-sun">AI</a>
                    <a href="{{ route('marketing') }}" class="chip chip-ember">Marketing</a>
                    <a href="{{ route('games') }}" class="chip border-[#ff4f86]/30 bg-[#ff4f86]/10 text-[#c2185b]">Games</a>
                    <a href="{{ route('agriculture') }}" class="chip chip-leaf">AgTech</a>
                    <a href="{{ route('speaking') }}" class="chip border-[#7c5cff]/30 bg-[#7c5cff]/10 text-[#5b3fd0]">Speaking</a>
                </div>
                <div class="mt-4 flex flex-wrap items-center gap-3 text-xs font-semibold text-ink-600">
                    <span class="inline-flex items-center gap-2"><x-icon name="map-pin" class="size-4 text-leaf-700" /> Pangasinan, Philippines</span>
                    <span class="inline-flex items-center gap-2"><x-icon name="clock" class="size-4 text-sun-700" /> <span data-clock>GMT+8</span> PHT</span>
                </div>
                <div class="mt-5 flex flex-wrap gap-2">
                    <a href="{{ config('profile.social.linkedin') }}" class="btn btn-ghost btn-sm" target="_blank" rel="noopener me"><x-icon name="linkedin" /> LinkedIn</a>
                    <a href="{{ config('profile.social.facebook') }}" class="btn btn-ghost btn-sm" target="_blank" rel="noopener me">Facebook</a>
                </div>
            </div>

            <nav aria-label="Footer — explore">
                <h2 class="text-xs font-extrabold uppercase tracking-[0.2em] text-sun-700">Explore</h2>
                <ul class="mt-4 space-y-2 text-sm font-semibold">
                    @foreach ([['AI Development', route('home')], ['Digital Marketing', route('marketing')], ['Game Development', route('games')], ['Agricultural Technology', route('agriculture')], ['Resource Speaker', route('speaking')], ['Work with John', route('work-with-me')], ['About John', route('about')], ['Work', route('work.index')], ['Insights', route('insights.index')], ['FAQ', route('faq')], ['Contact', route('contact')]] as [$label, $url])
                        <li><a href="{{ $url }}" class="text-ink-600 transition-colors hover:text-sun-700">{{ $label }}</a></li>
                    @endforeach
                </ul>
            </nav>

            <nav aria-label="Footer — AI services" class="max-sm:hidden">
                <h2 class="text-xs font-extrabold uppercase tracking-[0.2em] text-sun-700">Services</h2>
                <ul class="mt-4 space-y-2 text-sm font-semibold">
                    @foreach ($services as $service)
                        <li><a href="{{ $service->url() }}" class="text-ink-600 transition-colors hover:text-sun-700">{{ $service->title }}</a></li>
                    @endforeach
                    <li><a href="{{ route('location.philippines') }}" class="text-ink-600 transition-colors hover:text-sun-700">Custom AI Developer Philippines</a></li>
                    <li><a href="{{ route('location.sea') }}" class="text-ink-600 transition-colors hover:text-sun-700">AI Developer Southeast Asia</a></li>
                </ul>
            </nav>

            <nav aria-label="Footer — ventures">
                <h2 class="text-xs font-extrabold uppercase tracking-[0.2em] text-leaf-700">Ventures</h2>
                <ul class="mt-4 space-y-3 text-sm font-semibold">
                    <li>
                        <a href="{{ $ventures['games']['url'] }}" class="group inline-flex items-center gap-1.5 text-ink-800 transition-colors hover:text-ember-700" target="_blank" rel="noopener">{{ $ventures['games']['name'] }} <x-icon name="arrow-up-right" class="size-3.5 text-ember-700" /></a>
                        <span class="block text-xs font-medium text-ink-400">Indie game studio</span>
                    </li>
                    <li>
                        <a href="{{ $game['url'] }}" class="inline-flex items-center gap-1.5 text-ink-800 transition-colors hover:text-ember-700" target="_blank" rel="noopener">{{ $game['name'] }} <x-icon name="arrow-up-right" class="size-3.5 text-ember-700" /></a>
                        <span class="block text-xs font-medium text-ink-400">Free 3D board game</span>
                    </li>
                    <li>
                        <a href="{{ $ventures['anee']['url'] }}" class="inline-flex items-center gap-1.5 text-ink-800 transition-colors hover:text-leaf-700" target="_blank" rel="noopener">{{ $ventures['anee']['name'] }} <x-icon name="arrow-up-right" class="size-3.5 text-leaf-700" /></a>
                        <span class="block text-xs font-medium text-ink-400">AI farm app for Filipino farmers</span>
                    </li>
                </ul>
            </nav>
        </div>


        <div class="flex flex-col gap-4 border-t border-ink-950/6 py-6 text-xs text-ink-400 sm:flex-row sm:items-center sm:justify-between">
            <p>© {{ now()->year }} John Tugare. AI, games and farm tech from Pangasinan, Philippines.</p>
            <p class="flex flex-wrap gap-5">
                <a href="{{ route('sitemap') }}" class="transition-colors hover:text-sun-700">Sitemap</a>
                <a href="{{ route('llms') }}" class="transition-colors hover:text-sun-700">llms.txt</a>
                <a href="#main" class="inline-flex items-center gap-1 transition-colors hover:text-sun-700">Back to top <x-icon name="arrow-up-right" class="size-3.5 -rotate-45" /></a>
            </p>
        </div>
    </div>
</footer>
