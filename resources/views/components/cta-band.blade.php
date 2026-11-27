@props([
    'title' => 'Ready to build custom AI for your business?',
    'lead' => 'Tell me where your team loses the most time or where revenue slips through the cracks. I’ll show you what custom AI can do about it — faster, better, higher revenue.',
])
<section class="py-10 sm:py-14" aria-labelledby="cta-title">
    <div class="container-x">
        <div class="cta-band px-6 py-9 sm:px-10 sm:py-11" data-reveal="scale">
            <div class="relative grid items-center gap-6 lg:grid-cols-[1.5fr_1fr]">
                <div>
                    <p class="text-[0.68rem] font-extrabold uppercase tracking-[0.22em] text-leaf-800">Let’s work together</p>
                    <h2 id="cta-title" class="mt-2 text-[clamp(1.6rem,3.4vw,2.5rem)] font-black uppercase leading-[1.02] tracking-tight">{{ $title }}</h2>
                    <p class="mt-3 max-w-xl font-medium leading-relaxed text-ink-950/75">{{ $lead }}</p>
                </div>
                <div class="flex flex-col gap-3 sm:flex-row lg:flex-col lg:items-end">
                    <a href="{{ route('contact') }}" class="btn btn-dark btn-lg" data-magnetic>DM me, let’s talk <x-icon name="arrow-up-right" /></a>
                    <a href="{{ config('profile.social.linkedin') }}" class="btn btn-leaf btn-lg" target="_blank" rel="noopener me">
                        <x-icon name="linkedin" /> Connect on LinkedIn
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
