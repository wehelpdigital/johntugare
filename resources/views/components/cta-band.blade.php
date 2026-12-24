@props([
    'title' => 'Ready to build custom AI for your business?',
    'action' => 'Start a project',
    'lead' => 'Tell me where your team loses the most time or where revenue slips through the cracks. I’ll show you what custom AI can do about it — faster, better, higher revenue.',
])
<section class="py-10 sm:py-14" aria-labelledby="cta-title">
    <div class="container-x">
        <div class="cta-band px-6 py-12 sm:px-12 sm:py-16" data-reveal>
            <x-facets corner="tr" />
            <x-facets corner="bl" style="--facet-delay: 220ms" />
            <div class="relative mx-auto flex max-w-2xl flex-col items-center text-center">
                <div>
                    <p class="eyebrow justify-center">Let’s work together</p>
                    <h2 id="cta-title" class="mt-3 text-[clamp(1.5rem,2.8vw,2.1rem)] font-extrabold leading-tight tracking-tight">{{ $title }}</h2>
                    <p class="mx-auto mt-3 max-w-xl leading-relaxed text-ink-600">{{ $lead }}</p>
                </div>
                <div class="mt-7 flex flex-col items-center gap-3 sm:flex-row sm:flex-wrap sm:justify-center">
                    <a href="{{ route('contact') }}" class="btn btn-accent btn-lg">{{ $action }} <x-icon name="arrow-right" /></a>
                    <a href="{{ config('profile.social.linkedin') }}" class="btn btn-ghost btn-lg" target="_blank" rel="noopener me">
                        <x-icon name="linkedin" /> Connect on LinkedIn
                    </a>
                    @unless (request()->routeIs('work-with-me'))
                        <a href="{{ route('work-with-me') }}" class="link-arrow">How I build, grow &amp; teach <x-icon name="arrow-right" /></a>
                    @endunless
                </div>
            </div>
        </div>
    </div>
</section>
