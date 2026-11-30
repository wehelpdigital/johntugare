@props([
    'title' => 'Ready to build custom AI for your business?',
    'action' => 'Start a project',
    'lead' => 'Tell me where your team loses the most time or where revenue slips through the cracks. I’ll show you what custom AI can do about it — faster, better, higher revenue.',
])
<section class="py-10 sm:py-14" aria-labelledby="cta-title">
    <div class="container-x">
        <div class="cta-band px-6 py-8 sm:px-10 sm:py-10" data-reveal>
            <div class="relative grid items-center gap-6 lg:grid-cols-[1.5fr_1fr]">
                <div>
                    <p class="eyebrow">Let’s work together</p>
                    <h2 id="cta-title" class="mt-3 text-[clamp(1.5rem,2.8vw,2.1rem)] font-extrabold leading-tight tracking-tight">{{ $title }}</h2>
                    <p class="mt-3 max-w-xl leading-relaxed text-ink-600">{{ $lead }}</p>
                </div>
                <div class="flex flex-col gap-3 sm:flex-row lg:flex-col lg:items-end">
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
