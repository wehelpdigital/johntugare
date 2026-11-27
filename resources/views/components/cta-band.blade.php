@props([
    'title' => 'Ready to build custom AI for your business?',
    'lead' => 'Tell me where your team loses the most time or where revenue slips through the cracks. I’ll show you what custom AI can do about it — faster, better, higher revenue.',
])
<section class="py-20 sm:py-28" aria-labelledby="cta-title">
    <div class="container-x">
        <div class="cta-band px-6 py-14 sm:px-12 sm:py-20 lg:px-20" data-reveal="scale">
            <div class="absolute -right-10 -top-24 hidden text-[18rem] font-black leading-none text-ink-950/[0.06] lg:block" aria-hidden="true">AI</div>
            <div class="relative grid items-center gap-10 lg:grid-cols-[1.4fr_1fr]">
                <div>
                    <p class="text-xs font-extrabold uppercase tracking-[0.22em] text-ink-950/70">Let’s work together</p>
                    <h2 id="cta-title" class="mt-4 text-[clamp(2rem,4.6vw,3.6rem)] font-black uppercase leading-[1] tracking-tight">{{ $title }}</h2>
                    <p class="mt-6 max-w-xl text-lg font-medium leading-relaxed text-ink-950/75">{{ $lead }}</p>
                </div>
                <div class="flex flex-col gap-4 sm:flex-row lg:flex-col lg:items-end">
                    <a href="{{ route('contact') }}" class="btn btn-dark btn-lg" data-magnetic>DM me, let’s talk <x-icon name="arrow-up-right" /></a>
                    <a href="{{ config('profile.social.linkedin') }}" class="btn btn-lg border-2 border-ink-950/80 text-ink-950 hover:bg-ink-950 hover:text-sun-500" target="_blank" rel="noopener me">
                        <x-icon name="linkedin" /> Connect on LinkedIn
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
