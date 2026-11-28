@php
    use App\Support\Schema;

    $profile = config('profile');
    $pageTitle = 'About John Tugare — AI Solutions Architect & Custom AI Developer, Philippines';
    $pageDescription = 'Meet John Tugare: Filipino AI solutions architect, custom AI developer, coach and speaker from Pangasinan building custom AI innovation for businesses across Southeast Asia since 2013.';

    $schema = [
        Schema::page('ProfilePage', $pageTitle, $pageDescription, route('about'), ['dateCreated' => '2026-11-28']),
        Schema::breadcrumbs([['About', route('about')]]),
    ];

    if ($faqs->isNotEmpty()) {
        $schema[] = Schema::faqPage($faqs, route('about'));
    }

    $timeline = $work->concat($agriculture)->concat($community)->sortBy('sort_order')->values();
@endphp

<x-layouts.app :title="$pageTitle" :description="$pageDescription" type="profile" :schema="$schema">
    <x-page-hero eyebrow="About John Tugare" :crumbs="[['About', null]]" lead="AI developer, game developer and farmer from Pangasinan, Philippines — building custom AI for businesses, games for players and Anee.io for Filipino farmers.">
        I build <span class="text-sun-500">AI</span>, <span class="text-ember-400">games</span> &amp; <span class="text-leaf-400">farm tech</span>
    </x-page-hero>

    {{-- Bio --}}
    <section class="relative pb-12" aria-labelledby="bio-title">
        <div class="container-x grid gap-8 lg:grid-cols-[0.85fr_1.15fr] lg:gap-10">
            <div class="relative" data-reveal="left">
                <div class="relative lg:sticky lg:top-24">
                    <span class="stripe left-[62%] w-[18%] bg-sun-500" aria-hidden="true"></span>
                    <span class="stripe left-[85%] w-[5%] bg-white/90" aria-hidden="true"></span>
                    <figure class="relative overflow-hidden rounded-2xl border-[3px] border-sun-500 shadow-2xl">
                        <x-picture name="john-tugare-ai-developer-philippines" :widths="[480, 760, 1080]" sizes="(min-width: 1024px) 38vw, 92vw" alt="Portrait of John Tugare in a Pangasinan rice field, where he runs AgTech field trials" width="1080" height="1080" img-class="w-full" />
                    </figure>
                    <div class="card mt-4 p-6">
                        <p class="text-xs font-extrabold uppercase tracking-[0.22em] text-leaf-400">In one sentence</p>
                        <p class="mt-3 text-lg font-semibold leading-relaxed text-white">“I build custom AI, games and farm technology — for businesses, players and Filipino farmers.”</p>
                    </div>
                </div>
            </div>

            <div>
                <h2 id="bio-title" class="h-section" data-reveal>Hi, I’m <span class="hl-bar">John</span>.</h2>
                <div class="prose-jt mt-5" data-reveal style="--d: 120ms">
                    <p><strong>John Tugare</strong> is a Filipino <strong>AI solutions architect, custom AI developer and AI business developer</strong> from Pangasinan, Philippines — and also an <strong>indie game developer</strong> and a <strong>hands-on farmer</strong>. He helps businesses across the Philippines and Southeast Asia design, build and launch custom AI, makes games at <strong>Dragon Scale Games</strong>, and built <strong>Anee.io</strong>, an AI farm app for Filipino farmers.</p>
                    <p>My story started with websites. Since 2013 I’ve worked as a freelance website developer and strategist, founded <strong>Dragon Scale Web Development Services</strong>, consulted as an I.T. specialist, and built and maintained full-stack systems, Infusionsoft (Keap) funnels and data analytics for a specialist veterinary dentistry practice.</p>
                    <p>Along the way I fell in love with the business side. As a Google Certified Partner, DigitalMarketer Certified Partner and certified Meta Ads specialist and media buyer, I helped clients <strong>reach more people, convert faster and get more bookings</strong> — contributing to more than <strong>$6M in client results</strong> through funnels, paid media, SEO and automation.</p>
                    <p>Today those worlds meet in AI. I build custom AI that is grounded in real business numbers: AI agents that follow up leads in seconds, assistants that answer from your own documents, automations that remove hours of manual work, and AI-powered products that open new revenue lines. I also help brands get found on Google <em>and</em> in AI answers through <strong>SEO, GEO and AIO</strong> — this website is built as the live example.</p>
                    <p><strong>I also make games.</strong> Dragon Scale began as my web studio and is now also an indie game studio — “games made to be played together.” Our first game, <strong>Salpakan Tactics!</strong>, rebuilds the Filipino battlefield classic as a free 3D board game you can play in the browser against the AI or anyone online, with Android and Steam versions on the way.</p>
                    <p><strong>And I farm.</strong> I combine <strong>agronomy, experimentation and technology</strong> in field trials in Pangasinan. Seeing how farms really run — schedules in notebooks, costs guessed, decisions made without data — is why I built <strong>Anee.io</strong>: plan the season by day count, track every peso and worker, and ask Anee, an AI farm technician, what to do next. I also co-host the weekly <strong>Pangasinan Friday Tech Talks</strong> with the BetterGov.ph community.</p>
                    <p>I studied at <strong>Pangasinan State University</strong>, I’ve spoken at <strong>HackTheNorth.PH TCON4</strong> and <strong>St. Paul University Philippines</strong>, and I founded the <strong>I.T. Master’s Guild</strong>, a united I.T. advocacy organization.</p>
                </div>

                <div class="mt-8 grid gap-4 sm:grid-cols-2" data-reveal style="--d: 200ms">
                    @foreach ($profile['job_titles'] as $role)
                        <div class="flex items-center gap-3 rounded-xl border border-white/[0.08] bg-white/[0.03] px-4 py-3.5 font-bold text-white">
                            <x-icon name="check" class="size-4 text-leaf-400" stroke="2.6" /> {{ $role }}
                        </div>
                    @endforeach
                </div>

                <div class="mt-6 flex flex-wrap gap-4" data-reveal style="--d: 260ms">
                    <a href="{{ route('contact') }}" class="btn btn-primary">Work with John <x-icon name="arrow-up-right" /></a>
                    <a href="{{ $profile['social']['linkedin'] }}" class="btn btn-ghost" target="_blank" rel="noopener me"><x-icon name="linkedin" /> LinkedIn</a>
                </div>
            </div>
        </div>
    </section>

    {{-- Timeline --}}
    <section class="relative border-y border-white/[0.06] bg-ink-950/60 py-12 sm:py-16" aria-labelledby="timeline-title">
        <div class="container-x">
            <x-section-heading id="timeline-title" eyebrow="Career & community" lead="Web developer, studio founder, growth marketer, AgTech builder and AI solutions architect — each chapter feeds the next.">
                The road to <span class="hl-bar">custom AI</span>
            </x-section-heading>

            <div class="relative mt-8" data-progress>
            <span class="absolute -left-px top-0 h-full w-0.5 origin-top bg-gradient-to-b from-sun-500 to-leaf-500" style="transform: scaleY(var(--p, 0))" aria-hidden="true"></span>
            <ol class="border-l border-white/10 pl-8 sm:pl-12">
                @foreach ($timeline as $item)
                    <li class="group relative pb-8 last:pb-0" data-reveal style="--d: {{ min($loop->index, 4) * 60 }}ms">
                        <span class="absolute -left-[2.6rem] top-1 grid size-5 place-items-center rounded-full border-2 border-leaf-400 bg-ink-950 sm:-left-[3.6rem]" aria-hidden="true"><span class="size-1.5 rounded-full bg-leaf-400 transition-transform group-hover:scale-150"></span></span>
                        <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-sun-500">{{ $item->period }}</p>
                        <h3 class="mt-2 text-lg font-extrabold sm:text-2xl">{{ $item->title }}</h3>
                        @if ($item->organization)
                            <p class="mt-1 font-bold text-ink-300">{{ $item->organization }}</p>
                        @endif
                        <p class="mt-3 max-w-2xl leading-relaxed text-ink-400">{{ $item->description }}</p>
                    </li>
                @endforeach
            </ol>
            </div>
        </div>
    </section>

    {{-- Speaking + credentials --}}
    <section class="relative py-12 sm:py-16" aria-labelledby="speaking-title">
        <div class="container-x grid gap-10 lg:grid-cols-2">
            <div>
                <x-section-heading id="speaking-title" eyebrow="Speaking">On stage</x-section-heading>
                <div class="mt-6 space-y-3">
                    @foreach ($speaking as $talk)
                        <article class="group card card-hover p-5" data-reveal style="--d: {{ $loop->index * 90 }}ms" data-spotlight>
                            <div class="flex items-start gap-5">
                                <span class="icon-badge shrink-0"><x-icon name="mic" class="size-6" /></span>
                                <div>
                                    <p class="text-xs font-extrabold uppercase tracking-[0.18em] text-ink-400">{{ $talk->period }}</p>
                                    <h3 class="mt-1 text-lg font-extrabold">{{ $talk->title }}</h3>
                                    <p class="mt-1 text-sm font-bold text-sun-500">{{ $talk->organization }}</p>
                                    <p class="mt-3 leading-relaxed text-ink-300">{{ $talk->description }}</p>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
                <figure class="mt-5 overflow-hidden rounded-2xl border border-white/10" data-reveal>
                    <x-picture name="john-tugare-speaker-web-optimization" :widths="[640, 1100]" sizes="(min-width: 1024px) 45vw, 92vw" alt="John Tugare presenting his speaker credentials during Web Optimization Essentials" width="1100" height="639" img-class="w-full" />
                </figure>
            </div>

            <div>
                <x-section-heading eyebrow="Credentials">Certified &amp; trusted</x-section-heading>
                <div class="mt-6 grid gap-5 sm:grid-cols-2">
                    @foreach ($credentials as $credential)
                        <article class="group card card-hover p-6" data-reveal style="--d: {{ $loop->index * 80 }}ms" data-spotlight>
                            <span class="icon-badge icon-badge-leaf"><x-icon name="award" class="size-5" /></span>
                            <h3 class="mt-3 font-extrabold leading-snug">{{ $credential->title }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-ink-400">{{ $credential->description }}</p>
                        </article>
                    @endforeach
                    <article class="group card card-hover p-6" data-reveal data-spotlight>
                        <span class="icon-badge"><x-icon name="book" class="size-6" /></span>
                        <h3 class="mt-3 font-extrabold leading-snug">{{ $profile['alumni_of'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-ink-400">Home-province university in Pangasinan, Philippines.</p>
                    </article>
                </div>

                <div class="card mt-5 overflow-hidden" data-reveal>
                    <x-picture name="john-tugare-agritech-field-pangasinan" :widths="[640, 1200]" sizes="(min-width: 1024px) 45vw, 92vw" alt="John Tugare during an AgTech rice field trial in Pangasinan, Philippines" width="1200" height="750" img-class="w-full" />
                    <div class="p-6">
                        <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-sun-500">Agronomy + Experimentation + Technology</p>
                        <p class="mt-2 leading-relaxed text-ink-300">Field trials in Pangasinan keep my technology honest: if it doesn’t work in a rice field at noon, it doesn’t ship.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if ($faqs->isNotEmpty())
        <section class="relative pb-8" aria-labelledby="about-faq-title">
            <div class="container-x grid gap-8 lg:grid-cols-[0.8fr_1.2fr]">
                <x-section-heading id="about-faq-title" eyebrow="FAQ">About John, <span class="hl-bar">answered</span></x-section-heading>
                <x-faq-list :faqs="$faqs" />
            </div>
        </section>
    @endif

    <x-cta-band />
</x-layouts.app>
