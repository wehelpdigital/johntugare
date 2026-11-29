@props(['videos' => config('profile.video_testimonials', [])])
{{-- Carousel of client video testimonials. Renders nothing until at least one video is configured. --}}
@if (count($videos))
    @php
        // Every card keeps a portrait frame; landscape videos are letterboxed inside it.
        $videos = collect($videos)->values()->map(function (array $video): array {
            [$width, $height] = array_map('floatval', explode('/', $video['aspect'] ?? '9/16') + [1 => 1]);

            return $video + ['fit' => $width > $height ? 'contain' : 'cover'];
        })->all();

        $videoSchema = collect($videos)->values()->map(fn (array $video, int $i) => [
            '@context' => 'https://schema.org',
            '@type' => 'VideoObject',
            'name' => 'Client testimonial for John Tugare #'.($i + 1),
            'description' => 'A client of John Tugare talks about working with him on AI, web development and digital marketing.',
            'thumbnailUrl' => asset($video['poster']),
            'contentUrl' => asset($video['src']),
            'uploadDate' => $video['uploaded'] ?? config('profile.content_updated_at'),
            'duration' => $video['duration'] ?? null,
        ])->map(fn (array $item) => array_filter($item))->all();
    @endphp
    <section id="testimonials" {{ $attributes->class(['section']) }} aria-labelledby="testimonials-title" data-video-carousel>
        <div class="container-x">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <x-section-heading id="testimonials-title" eyebrow="Testimonials" lead="Clients and partners on what it was like to work together — in their own words.">
                    Hear it from <span class="hl-bar">the people I’ve worked with</span>
                </x-section-heading>
                @if (count($videos) > 1)
                    <div class="flex shrink-0 gap-2" data-reveal>
                        <button type="button" class="vt-nav" data-vt-prev aria-label="Previous testimonial"><x-icon name="arrow-left" class="size-5" /></button>
                        <button type="button" class="vt-nav" data-vt-next aria-label="Next testimonial"><x-icon name="arrow-right" class="size-5" /></button>
                    </div>
                @endif
            </div>

            <ul class="vt-track mt-7" data-vt-track aria-label="Video testimonials">
                @foreach ($videos as $video)
                    <li class="vt-card" style="--fit: {{ $video['fit'] }}; --d: {{ $loop->index * 70 }}ms" data-reveal>
                        <video class="vt-video" preload="none" playsinline poster="{{ asset($video['poster']) }}" aria-label="Client testimonial {{ $loop->iteration }} of {{ $loop->count }}">
                            <source src="{{ asset($video['src']) }}" type="video/mp4">
                        </video>
                        <button type="button" class="vt-play" data-vt-play aria-label="Play testimonial {{ $loop->iteration }}">
                            <x-icon name="play" class="size-6" />
                        </button>
                    </li>
                @endforeach
            </ul>

            @if (count($videos) > 1)
                <div class="vt-dots" data-vt-dots aria-hidden="true">
                    @foreach ($videos as $video)
                        <span @class(['is-active' => $loop->first])></span>
                    @endforeach
                </div>
            @endif
        </div>
        <script type="application/ld+json">{!! json_encode($videoSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    </section>
@endif
