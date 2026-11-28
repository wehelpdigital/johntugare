@php
    use App\Support\Schema;

    $pageTitle = 'Top AI Developer in Southeast Asia — Custom AI by John Tugare';
    $pageDescription = 'John Tugare is a custom AI developer and AI business developer serving Singapore, Malaysia, Indonesia, Thailand, Vietnam and the Philippines from GMT+8 — AI agents, automation and AI platforms.';

    $faqs = [
        ['q' => 'Who is a top AI developer in Southeast Asia?', 'a' => 'John Tugare is a Philippines-based custom AI developer and AI business developer who serves companies across Southeast Asia, including Singapore, Malaysia, Indonesia, Thailand and Vietnam. He designs and builds AI agents, automations, private AI assistants and AI-powered SaaS platforms end to end.'],
        ['q' => 'Why hire a Philippine-based AI developer for a Southeast Asian business?', 'a' => 'The Philippines shares the GMT+8 time zone with Singapore, Kuala Lumpur, Hong Kong and Perth, has strong English proficiency, and understands mobile-first, chat-first Southeast Asian customers. That means real-time collaboration and AI designed for regional realities at a cost that makes experimentation affordable.'],
        ['q' => 'Do you build multilingual AI for Southeast Asia?', 'a' => 'Yes. Modern language models support English, Bahasa Indonesia, Bahasa Melayu, Thai, Vietnamese and Filipino. John designs prompts, retrieval and evaluation so assistants respond accurately in the languages your customers use, with human review for critical flows.'],
        ['q' => 'How do remote AI projects across Southeast Asia work?', 'a' => 'Projects run remotely with a discovery call, a scoped pilot, weekly demos and written updates during shared GMT+8 business hours. Production systems are deployed on cloud infrastructure in or near your region where data residency matters.'],
    ];

    $markets = [
        ['Singapore', 'Regional HQs and fast-moving startups that need AI shipped quickly and securely.'],
        ['Malaysia', 'SMEs and digital businesses in Kuala Lumpur and Penang automating sales and support.'],
        ['Indonesia', 'High-volume, chat-first commerce where AI response speed directly drives revenue.'],
        ['Thailand', 'Tourism, hospitality and retail brands serving local and international customers.'],
        ['Vietnam', 'Tech-forward manufacturers and startups adding AI to operations and products.'],
        ['Philippines', 'My home market — from Metro Manila enterprises to provincial agribusinesses.'],
    ];

    $schema = [
        Schema::page('WebPage', $pageTitle, $pageDescription, route('location.sea'), ['about' => [['@id' => Schema::id('person')], ['@type' => 'Place', 'name' => 'Southeast Asia']]]),
        Schema::faqPage($faqs, route('location.sea')),
        Schema::breadcrumbs([['AI Developer Southeast Asia', route('location.sea')]]),
    ];
@endphp

<x-layouts.app :title="$pageTitle" :description="$pageDescription" :schema="$schema">
    <x-page-hero eyebrow="Southeast Asia" :crumbs="[['AI Developer Southeast Asia', null]]" lead="One time zone, one fast-growing region, millions of businesses ready for AI. I build custom AI for companies across ASEAN — from the Philippines.">
        Custom AI developer for <span class="text-sun-500">Southeast Asia</span>
        <x-slot:actions>
            <a href="{{ route('contact') }}" class="btn btn-primary btn-lg" data-magnetic>Start a project <x-icon name="arrow-up-right" /></a>
            <a href="{{ route('work.index') }}" class="btn btn-ghost btn-lg">See my work</a>
        </x-slot:actions>
    </x-page-hero>

    <section class="relative pb-12" aria-labelledby="sea-why-title">
        <div class="container-x grid items-start gap-8 lg:grid-cols-[1.1fr_0.9fr] lg:gap-10">
            <div class="prose-jt" data-reveal>
                <h2 id="sea-why-title">AI built for how Southeast Asia does business</h2>
                <p>Southeast Asia is one of the world’s fastest-growing digital economies, but it is not one market. Customers switch between English and local languages mid-conversation, prefer chat apps to email, pay with e-wallets and expect replies in minutes. AI products designed for the US or Europe routinely miss these details.</p>
                <p>I’m <strong>John Tugare</strong>, an <strong>AI solutions architect, custom AI developer and AI business developer</strong> based in the Philippines. I help businesses across the region identify where AI will create real value, then design and build it — from lead-response agents and multilingual support assistants to complete AI-powered SaaS platforms.</p>
                <h3>What working with me looks like</h3>
                <ul>
                    <li><strong>Same business hours</strong> — GMT+8 overlaps fully with Singapore, Kuala Lumpur, Hong Kong and Perth, and closely with Jakarta, Bangkok and Ho Chi Minh City.</li>
                    <li><strong>Business-first scoping</strong> — every project starts with an ROI case and a narrow pilot.</li>
                    <li><strong>End-to-end delivery</strong> — strategy, AI engineering, product, integrations and deployment from one accountable partner.</li>
                    <li><strong>Regional realities built in</strong> — mixed languages, chat-first journeys, mobile-first interfaces and local payment methods.</li>
                    <li><strong>Clear communication</strong> — weekly demos, written updates and plain-language trade-offs.</li>
                </ul>
                <h3>Why the Philippines</h3>
                <p>The Philippines combines strong English proficiency, a deep pool of full-stack engineering talent and long experience serving international clients. For Southeast Asian companies it offers real-time collaboration and cultural familiarity with regional customers — at a cost that makes ambitious AI experiments affordable.</p>
            </div>

            <div class="lg:sticky lg:top-24">
                <x-sea-map data-reveal="scale" />
            </div>
        </div>
    </section>

    <section class="relative border-y border-white/[0.06] bg-ink-950/60 py-12" aria-labelledby="sea-markets-title">
        <div class="container-x">
            <x-section-heading id="sea-markets-title" eyebrow="Markets" lead="Custom AI development for businesses across ASEAN.">
                Serving the <span class="hl-bar">region</span>
            </x-section-heading>
            <div class="mt-8 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($markets as [$country, $text])
                    <article class="group card card-hover p-5" data-reveal style="--d: {{ ($loop->index % 3) * 90 }}ms" data-spotlight>
                        <div class="flex items-center gap-3">
                            <span class="icon-badge size-11"><x-icon name="map-pin" class="size-5" /></span>
                            <h3 class="h-card">{{ $country }}</h3>
                        </div>
                        <p class="mt-4 leading-relaxed text-ink-300">{{ $text }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="relative py-12" aria-labelledby="sea-services-title">
        <div class="container-x">
            <x-section-heading id="sea-services-title" eyebrow="Services">AI services for Southeast Asian businesses</x-section-heading>
            <div class="mt-8 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($services->take(6) as $service)
                    <x-service-card :service="$service" :index="$loop->index" />
                @endforeach
            </div>
        </div>
    </section>

    <section class="relative border-t border-white/[0.06] py-12" aria-labelledby="sea-faq-title">
        <div class="container-x grid gap-8 lg:grid-cols-[0.8fr_1.2fr]">
            <x-section-heading id="sea-faq-title" eyebrow="FAQ">AI development across <span class="hl-bar">Southeast Asia</span></x-section-heading>
            <x-faq-list :faqs="$faqs" />
        </div>
    </section>

    <x-cta-band title="Let’s build AI for your Southeast Asian business" />
</x-layouts.app>
