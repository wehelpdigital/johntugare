@php
    use App\Support\Schema;

    $pageTitle = 'Contact John Tugare — Hire a Custom AI Developer in the Philippines';
    $pageDescription = 'Start a custom AI project with John Tugare. Tell him about your business and goals — AI agents, automation, AI strategy or an AI-powered platform — and get a reply with next steps.';

    $schema = [
        Schema::page('ContactPage', $pageTitle, $pageDescription, route('contact')),
        Schema::breadcrumbs([['Contact', route('contact')]]),
    ];

    $budgets = ['Not sure yet', 'Pilot / proof of concept', 'Full project build', 'Ongoing partnership'];
    $selectedService = old('service', request('service'));
@endphp

<x-layouts.app :title="$pageTitle" :description="$pageDescription" :schema="$schema">
    <x-page-hero eyebrow="Contact" :crumbs="[['Contact', null]]" lead="Tell me what you want AI to do for your business. I’ll reply personally with honest next steps — including when custom AI isn’t the right move.">
        DM me, <span class="text-sun-500">let’s talk</span>
    </x-page-hero>

    <section class="relative pb-24" aria-label="Contact form">
        <div class="container-x grid gap-12 lg:grid-cols-[1.25fr_0.75fr] lg:gap-16">
            <form method="POST" action="{{ route('contact.store') }}" class="card space-y-6 p-6 sm:p-10" data-contact-form data-reveal novalidate>
                @csrf

                @if (session('contact_success'))
                    <div class="rounded-xl border border-sun-500/30 bg-sun-500/10 p-4 text-sm font-semibold text-sun-300" role="status">{{ session('contact_success') }}</div>
                @endif
                @if (session('contact_error'))
                    <div class="rounded-xl border border-red-400/30 bg-red-400/10 p-4 text-sm font-semibold text-red-200" role="alert">{{ session('contact_error') }}</div>
                @endif
                <div data-form-status role="status" aria-live="polite" hidden></div>

                <div class="grid gap-6 sm:grid-cols-2">
                    <div class="field">
                        <label for="name">Your name *</label>
                        <input id="name" name="name" type="text" class="input" autocomplete="name" required maxlength="120" value="{{ old('name') }}" placeholder="Juan dela Cruz">
                        <p class="field-error" data-error-for="name" @unless ($errors->has('name')) hidden @endunless>{{ $errors->first('name') }}</p>
                    </div>
                    <div class="field">
                        <label for="email">Email *</label>
                        <input id="email" name="email" type="email" class="input" autocomplete="email" required maxlength="190" value="{{ old('email') }}" placeholder="you@company.com">
                        <p class="field-error" data-error-for="email" @unless ($errors->has('email')) hidden @endunless>{{ $errors->first('email') }}</p>
                    </div>
                    <div class="field">
                        <label for="company">Company</label>
                        <input id="company" name="company" type="text" class="input" autocomplete="organization" maxlength="160" value="{{ old('company') }}" placeholder="Company or brand">
                        <p class="field-error" data-error-for="company" hidden></p>
                    </div>
                    <div class="field">
                        <label for="country">Country</label>
                        <input id="country" name="country" type="text" class="input" autocomplete="country-name" maxlength="80" value="{{ old('country') }}" placeholder="Philippines, Singapore, Malaysia…" list="countries">
                        <datalist id="countries">
                            @foreach (config('profile.areas_served') as $country)
                                <option value="{{ $country }}"></option>
                            @endforeach
                        </datalist>
                        <p class="field-error" data-error-for="country" hidden></p>
                    </div>
                    <div class="field">
                        <label for="service">I’m interested in</label>
                        <select id="service" name="service" class="input">
                            <option value="">Choose a service…</option>
                            @foreach ($services as $service)
                                <option value="{{ $service->title }}" @selected($selectedService === $service->title)>{{ $service->title }}</option>
                            @endforeach
                            <option value="Something else" @selected($selectedService === 'Something else')>Something else</option>
                        </select>
                        <p class="field-error" data-error-for="service" hidden></p>
                    </div>
                    <div class="field">
                        <label for="budget">Project size</label>
                        <select id="budget" name="budget" class="input">
                            <option value="">Select a range…</option>
                            @foreach ($budgets as $budget)
                                <option value="{{ $budget }}" @selected(old('budget') === $budget)>{{ $budget }}</option>
                            @endforeach
                        </select>
                        <p class="field-error" data-error-for="budget" hidden></p>
                    </div>
                </div>

                <div class="field">
                    <label for="message">What should AI do for your business? *</label>
                    <textarea id="message" name="message" rows="6" class="input resize-y" required minlength="10" maxlength="5000" placeholder="E.g. We get 200 inquiries a week on Messenger and email and can’t reply fast enough…">{{ old('message') }}</textarea>
                    <p class="field-error" data-error-for="message" @unless ($errors->has('message')) hidden @endunless>{{ $errors->first('message') }}</p>
                </div>

                {{-- Honeypot --}}
                <div class="absolute -left-[9999px] h-px w-px overflow-hidden" aria-hidden="true">
                    <label for="website">Website</label>
                    <input id="website" name="website" type="text" tabindex="-1" autocomplete="off">
                </div>

                <div class="flex flex-col gap-4 pt-2 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-xs leading-relaxed text-ink-500">Your details are only used to reply to your inquiry.</p>
                    <button type="submit" class="btn btn-primary btn-lg" data-magnetic="0.15">Send message <x-icon name="send" /></button>
                </div>
            </form>

            <aside class="space-y-6">
                <div class="card p-7" data-reveal="right" data-spotlight>
                    <span class="icon-badge"><x-icon name="linkedin" class="size-6" /></span>
                    <h2 class="mt-5 text-xl font-extrabold">Prefer LinkedIn?</h2>
                    <p class="mt-2 leading-relaxed text-ink-300">Send me a direct message — it’s where most of my conversations start.</p>
                    <a href="{{ config('profile.social.linkedin') }}" class="link-arrow mt-5" target="_blank" rel="noopener me">linkedin.com/in/johntugare <x-icon name="external" /></a>
                </div>
                <div class="card p-7" data-reveal="right" style="--d: 100ms">
                    <span class="icon-badge"><x-icon name="clock" class="size-6" /></span>
                    <h2 class="mt-5 text-xl font-extrabold">Working hours</h2>
                    <p class="mt-2 leading-relaxed text-ink-300">Based in Pangasinan, Philippines (GMT+8). It’s currently <strong class="text-white" data-clock>GMT+8</strong> here — aligned with Singapore, Kuala Lumpur and Hong Kong.</p>
                </div>
                <div class="card p-7" data-reveal="right" style="--d: 200ms">
                    <h2 class="text-xs font-extrabold uppercase tracking-[0.22em] text-sun-500">What happens next</h2>
                    <ol class="mt-5 space-y-4">
                        @foreach (['I read your message and reply personally.', 'We book a short discovery call about your goals.', 'You get a clear recommendation and a scoped first step.'] as $step)
                            <li class="flex gap-4 text-ink-200"><span class="grid size-7 shrink-0 place-items-center rounded-full bg-sun-500 text-xs font-black text-ink-950">{{ $loop->iteration }}</span> {{ $step }}</li>
                        @endforeach
                    </ol>
                </div>
            </aside>
        </div>
    </section>

    @if ($faqs->isNotEmpty())
        <section class="relative border-t border-white/[0.06] py-24" aria-labelledby="contact-faq-title">
            <div class="container-x grid gap-14 lg:grid-cols-[0.8fr_1.2fr]">
                <x-section-heading id="contact-faq-title" eyebrow="Before you write">Working together</x-section-heading>
                <x-faq-list :faqs="$faqs" />
            </div>
        </section>
    @endif
</x-layouts.app>
