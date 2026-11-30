@php
    use App\Support\Schema;

    $pageTitle = 'Top Custom AI Developer in the Philippines — John Tugare';
    $pageDescription = 'Looking for a top custom AI developer or AI business developer in the Philippines? John Tugare builds AI agents, automation and AI-powered platforms for Filipino businesses, from Pangasinan to Metro Manila.';

    $faqs = [
        ['q' => 'Who is a top custom AI developer in the Philippines?', 'a' => 'John Tugare is a Pangasinan-based custom AI developer and AI solutions architect who builds AI agents, private AI assistants, automations and AI-powered platforms for Philippine businesses. He combines more than a decade of full-stack development with performance marketing experience behind $6M+ in client results.'],
        ['q' => 'Does John Tugare work with businesses in Metro Manila, Cebu and Davao?', 'a' => 'Yes. John works remotely with businesses throughout the Philippines — including Metro Manila, Cebu, Davao, Baguio, Iloilo and the provinces — from his base in Pangasinan.'],
        ['q' => 'Can AI understand Filipino and Taglish customer messages?', 'a' => 'Yes. Modern large language models handle English, Filipino and mixed Taglish conversations well. John designs and tests chatbots and agents with real local customer messages so they respond naturally.'],
        ['q' => 'Can AI tools accept GCash or local payment workflows?', 'a' => 'Yes. John has built platforms with GCash payment flows and admin verification, and designs AI systems around the payment and communication channels Filipino customers already use, such as Messenger, email and SMS.'],
    ];

    $industries = [
        ['leaf', 'Agriculture & agribusiness', 'Cropping schedules, field data and AI decision support for farms and cooperatives.'],
        ['globe', 'Tourism & hospitality', 'Booking assistants, programmatic SEO and inquiry automation for resorts and travel brands.'],
        ['message', 'BPO & customer service', 'AI triage, agent assist and knowledge bases that make support teams faster.'],
        ['trending', 'E-commerce & retail', 'Product Q&A, order follow-up and personalised marketing at scale.'],
        ['shield', 'Clinics & professional services', 'Appointment booking, intake automation and client follow-up.'],
        ['book', 'Education & digital products', 'Course platforms, AI tutors and membership communities.'],
    ];

    $schema = [
        Schema::page('WebPage', $pageTitle, $pageDescription, route('location.philippines'), ['about' => [['@id' => Schema::id('person')], ['@type' => 'Country', 'name' => 'Philippines']]]),
        Schema::faqPage($faqs, route('location.philippines')),
        Schema::breadcrumbs([['Custom AI Developer Philippines', route('location.philippines')]]),
    ];
@endphp

<x-layouts.app :title="$pageTitle" :description="$pageDescription" :schema="$schema">
    <x-page-hero eyebrow="Philippines" :crumbs="[['Custom AI Developer Philippines', null]]" lead="A Filipino AI solutions architect building custom AI for Filipino businesses — with the local context, languages and payment realities that generic AI vendors miss.">
        Custom AI developer in the <span class="hl-bar">Philippines</span>
        <x-slot:actions>
            <a href="{{ route('contact') }}" class="btn btn-primary btn-lg">Start a project <x-icon name="arrow-right" /></a>
            <a href="{{ route('services.index') }}" class="btn btn-ghost btn-lg">View services</a>
        </x-slot:actions>
    </x-page-hero>

    <section class="relative pb-12" aria-labelledby="ph-why-title">
        <div class="container-x grid gap-8 lg:grid-cols-[1.2fr_0.8fr] lg:gap-10">
            <div class="prose-jt" data-reveal>
                <h2 id="ph-why-title">Why Philippine businesses work with John Tugare</h2>
                <p>The Philippines is one of the most exciting AI markets in Asia: a mobile-first population, a huge customer-service and BPO industry, fast-growing e-commerce, and millions of small businesses that still run on spreadsheets, chat threads and manual follow-up. The opportunity is enormous — but only if AI is built for how Filipino businesses actually operate.</p>
                <p>I am <strong>John Tugare</strong>, a <strong>custom AI developer and AI business developer</strong> based in Pangasinan. I have been building websites, web applications and SaaS platforms for {{ now()->year - config('profile.since') }}+ years, and I’ve run the performance marketing behind more than <strong>$6M in client results</strong>. That combination is what makes the AI I build practical: it is designed around revenue, bookings and hours saved, not demos.</p>
                <h3>Built for the local reality</h3>
                <ul>
                    <li><strong>English, Filipino and Taglish</strong> — assistants and agents tested on real local customer messages.</li>
                    <li><strong>Messenger-first customers</strong> — AI that lives where your customers already talk to you.</li>
                    <li><strong>Local payments</strong> — experience building GCash payment and verification flows.</li>
                    <li><strong>Patchy connectivity</strong> — lightweight, mobile-first interfaces that work in the provinces, not just in Makati.</li>
                    <li><strong>Peso-conscious budgets</strong> — small, measurable pilots before any big investment.</li>
                </ul>
                <h3>From Pangasinan to the whole archipelago</h3>
                <p>I work remotely with companies in Metro Manila, Cebu, Davao and across the islands, and I’m proud to build from the province. My AgTech field trials with farmers in Pangasinan, my weekly tech talks with the local developer community, and talks at events such as <strong>HackTheNorth.PH TCON4</strong> keep me close to the people technology is supposed to serve.</p>
            </div>

            <aside class="space-y-4 lg:sticky lg:top-24 lg:self-start">
                <div class="card overflow-hidden" data-reveal="right">
                    <x-picture name="john-tugare-agritech-field-pangasinan" :widths="[640, 1200]" sizes="(min-width: 1024px) 30vw, 92vw" alt="John Tugare, custom AI developer, in a Pangasinan rice field" width="1200" height="750" img-class="w-full" />
                    <div class="p-6">
                        <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-sun-700">Based in Pangasinan, Luzon</p>
                        <p class="mt-2 text-sm leading-relaxed text-ink-600">Serving clients nationwide and across Southeast Asia · GMT+8 · <span data-clock>GMT+8</span> right now</p>
                    </div>
                </div>
                <div class="card p-5" data-reveal="right" style="--d: 100ms">
                    <h2 class="text-xs font-extrabold uppercase tracking-[0.22em] text-sun-700">At a glance</h2>
                    <ul class="mt-3 space-y-3 text-[0.95rem] text-ink-800">
                        <li class="flex gap-3"><x-icon name="check" class="mt-0.5 size-4 shrink-0 text-leaf-700" stroke="2.6" /> {{ now()->year - config('profile.since') }}+ years building for the web</li>
                        <li class="flex gap-3"><x-icon name="check" class="mt-0.5 size-4 shrink-0 text-leaf-700" stroke="2.6" /> $6M+ in client results</li>
                        <li class="flex gap-3"><x-icon name="check" class="mt-0.5 size-4 shrink-0 text-leaf-700" stroke="2.6" /> 11 certifications: Google, Microsoft, DigitalMarketer, Yoast &amp; more</li>
                        <li class="flex gap-3"><x-icon name="check" class="mt-0.5 size-4 shrink-0 text-leaf-700" stroke="2.6" /> Speaker &amp; coach</li>
                    </ul>
                </div>
            </aside>
        </div>
    </section>

    <section class="relative border-y border-ink-950/[0.06] bg-mist py-12" aria-labelledby="ph-industries-title">
        <div class="container-x">
            <x-section-heading id="ph-industries-title" eyebrow="Industries" lead="Where custom AI is already paying off for Philippine businesses.">
                AI for the industries that run the <span class="hl-bar">Philippines</span>
            </x-section-heading>
            <div class="mt-8 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($industries as [$icon, $title, $text])
                    <article class="group card card-hover p-5" data-reveal style="--d: {{ ($loop->index % 3) * 90 }}ms" data-spotlight>
                        <span class="icon-badge"><x-icon :name="$icon" class="size-6" /></span>
                        <h3 class="h-card mt-4">{{ $title }}</h3>
                        <p class="mt-3 leading-relaxed text-ink-600">{{ $text }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="relative py-12" aria-labelledby="ph-services-title">
        <div class="container-x">
            <x-section-heading id="ph-services-title" eyebrow="Services">What I build for Filipino businesses</x-section-heading>
            <div class="mt-8 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($services->take(6) as $service)
                    <x-service-card :service="$service" :index="$loop->index" />
                @endforeach
            </div>
        </div>
    </section>

    <section class="relative border-t border-ink-950/[0.06] py-12" aria-labelledby="ph-faq-title">
        <div class="container-x grid gap-8 lg:grid-cols-[0.8fr_1.2fr]">
            <x-section-heading id="ph-faq-title" eyebrow="FAQ">Hiring an AI developer in the <span class="hl-bar">Philippines</span></x-section-heading>
            <x-faq-list :faqs="$faqs" />
        </div>
    </section>

    <x-cta-band title="Let’s build AI for your Philippine business" />
</x-layouts.app>
