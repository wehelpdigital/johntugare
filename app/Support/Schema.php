<?php

namespace App\Support;

use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Support\Str;

/**
 * Builds the schema.org JSON-LD graph that describes John Tugare as an entity to
 * Google, Bing and AI answer engines. Every page shares the Person, WebSite and
 * ProfessionalService nodes and adds its own page-level nodes.
 */
class Schema
{
    public static function id(string $fragment): string
    {
        return rtrim(url('/'), '/').'/#'.$fragment;
    }

    /**
     * The nodes shared by every page.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function base(): array
    {
        return [static::person(), static::website(), static::business(), static::gameStudio(), static::aneeApp()];
    }

    /**
     * Dragon Scale Games, John's indie game studio.
     *
     * @return array<string, mixed>
     */
    public static function gameStudio(): array
    {
        $studio = config('profile.ventures.games');

        return [
            '@type' => 'Organization',
            '@id' => static::id('dragon-scale-games'),
            'name' => $studio['name'],
            'alternateName' => 'DragonScaleGames',
            'url' => $studio['url'],
            'slogan' => 'Games made to be played together.',
            'description' => 'An indie game studio from the Philippines making bright, friendly games to play together.',
            'founder' => ['@id' => static::id('person')],
            'location' => ['@type' => 'Country', 'name' => 'Philippines'],
        ];
    }

    /**
     * Salpakan Tactics!, the first Dragon Scale Games title.
     *
     * @return array<string, mixed>
     */
    public static function videoGame(): array
    {
        $game = config('profile.game');

        return [
            '@type' => 'VideoGame',
            '@id' => static::id('salpakan-tactics'),
            'name' => $game['name'],
            'url' => $game['url'],
            'description' => $game['description'],
            'image' => asset('images/salpakan-tactics-filipino-3d-board-game-1200.jpg'),
            'genre' => ['Strategy', 'Board game'],
            'gamePlatform' => ['Web browser'],
            'applicationCategory' => 'Game',
            'operatingSystem' => 'Any (web browser)',
            'playMode' => ['SinglePlayer', 'MultiPlayer'],
            'numberOfPlayers' => ['@type' => 'QuantitativeValue', 'minValue' => 1, 'maxValue' => 2],
            'author' => ['@id' => static::id('person')],
            'creator' => ['@id' => static::id('person')],
            'publisher' => ['@id' => static::id('dragon-scale-games')],
            'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'PHP', 'availability' => 'https://schema.org/InStock', 'url' => $game['play_url']],
        ];
    }

    /**
     * Anee.io, the farm management app John built.
     *
     * @return array<string, mixed>
     */
    public static function aneeApp(): array
    {
        return [
            '@type' => 'SoftwareApplication',
            '@id' => static::id('anee-io'),
            'name' => 'Anee.io',
            'url' => config('profile.ventures.anee.url'),
            'description' => config('profile.anee.description'),
            'applicationCategory' => 'BusinessApplication',
            'operatingSystem' => 'Web, Android, iOS (browser)',
            'audience' => ['@type' => 'Audience', 'audienceType' => 'Filipino farmers growing palay, mais and gulay'],
            'featureList' => config('profile.anee.features'),
            'creator' => ['@id' => static::id('person')],
            'author' => ['@id' => static::id('person')],
            'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'PHP', 'description' => 'Libre plan, free forever'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function person(): array
    {
        $profile = config('profile');

        return [
            '@type' => 'Person',
            '@id' => static::id('person'),
            'name' => $profile['name'],
            'givenName' => $profile['given_name'],
            'familyName' => $profile['family_name'],
            'url' => url('/'),
            'image' => [
                '@type' => 'ImageObject',
                '@id' => static::id('portrait'),
                'url' => asset('images/john-tugare-ai-developer-philippines-1080.jpg'),
                'width' => 1080,
                'height' => 1080,
                'caption' => 'John Tugare, AI developer, game developer and farmer, in a rice field in Pangasinan, Philippines',
            ],
            'jobTitle' => $profile['job_titles'],
            'description' => $profile['entity_summary'],
            'disambiguatingDescription' => 'Filipino '.$profile['identity'],
            'knowsAbout' => $profile['knows_about'],
            'knowsLanguage' => ['English', 'Filipino'],
            'nationality' => ['@type' => 'Country', 'name' => 'Philippines'],
            'homeLocation' => static::place(),
            'workLocation' => static::place(),
            'alumniOf' => ['@type' => 'CollegeOrUniversity', 'name' => $profile['alumni_of'], 'address' => ['@type' => 'PostalAddress', 'addressRegion' => 'Pangasinan', 'addressCountry' => 'PH']],
            'hasOccupation' => [
                [
                    '@type' => 'Occupation',
                    'name' => 'AI Solutions Architect',
                    'alternateName' => ['Custom AI Developer', 'AI Business Developer'],
                    'occupationLocation' => ['@type' => 'Country', 'name' => 'Philippines'],
                    'skills' => 'Custom AI development, AI agents, LLM integration, RAG, workflow automation, full-stack web development',
                ],
                [
                    '@type' => 'Occupation',
                    'name' => 'Digital Marketer',
                    'alternateName' => ['SEO, GEO & AIO Specialist', 'Performance Marketer'],
                    'occupationLocation' => ['@type' => 'Country', 'name' => 'Philippines'],
                    'skills' => 'SEO, generative engine optimization (GEO), AI optimization (AIO), Meta Ads, Google Ads, funnels, marketing automation',
                ],
                [
                    '@type' => 'Occupation',
                    'name' => 'Game Developer',
                    'occupationLocation' => ['@type' => 'Country', 'name' => 'Philippines'],
                    'skills' => '3D browser games, online multiplayer, game AI',
                ],
                [
                    '@type' => 'Occupation',
                    'name' => 'Farmer',
                    'alternateName' => ['AgTech Builder'],
                    'occupationLocation' => ['@type' => 'Place', 'name' => 'Pangasinan, Philippines'],
                    'skills' => 'Rice farming, field trials, agronomy, farm management software',
                ],
                [
                    '@type' => 'Occupation',
                    'name' => 'Resource Speaker',
                    'alternateName' => ['Trainer', 'Tech Talks Co-host'],
                    'occupationLocation' => ['@type' => 'Country', 'name' => 'Philippines'],
                    'skills' => 'Public speaking and training on AI for business, digital marketing, web optimization, game development and agricultural technology',
                ],
            ],
            'hasCredential' => array_map(fn (array $cert) => [
                '@type' => 'EducationalOccupationalCredential',
                'name' => $cert['name'],
                'description' => $cert['description'],
                'credentialCategory' => 'certification',
                'recognizedBy' => ['@type' => 'Organization', 'name' => $cert['issuer']],
            ], $profile['certifications']),
            'worksFor' => ['@id' => static::id('business')],
            'performerIn' => [
                '@type' => 'Event',
                'name' => 'HackTheNorth.PH TCON4',
                'description' => 'John Tugare spoke on web optimization essentials.',
                'startDate' => '2018-11-30',
                'endDate' => '2018-12-02',
                'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
                'eventStatus' => 'https://schema.org/EventScheduled',
                'location' => ['@type' => 'Place', 'name' => 'Tuguegarao City', 'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Tuguegarao City', 'addressRegion' => 'Cagayan', 'addressCountry' => 'PH']],
                'organizer' => ['@type' => 'Organization', 'name' => 'HackTheNorth.PH'],
            ],
            'sameAs' => array_values($profile['social']),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function website(): array
    {
        return [
            '@type' => 'WebSite',
            '@id' => static::id('website'),
            'url' => url('/'),
            'name' => config('profile.name'),
            'alternateName' => ['John Tugare — AI Developer Philippines', 'John Tugare AI'],
            'description' => config('profile.positioning'),
            'inLanguage' => 'en-PH',
            'publisher' => ['@id' => static::id('person')],
            'about' => ['@id' => static::id('person')],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function business(): array
    {
        return [
            '@type' => 'ProfessionalService',
            '@id' => static::id('business'),
            'name' => 'John Tugare — Custom AI Development & AI Business Development',
            'url' => url('/'),
            'image' => asset('images/og-john-tugare.jpg'),
            'logo' => asset('icon-512.png'),
            'description' => 'John Tugare is a top custom AI systems developer for businesses in the Philippines and Southeast Asia: custom AI systems, AI agents, automation, AI strategy and AI-powered platforms, delivered for clients worldwide.',
            'founder' => ['@id' => static::id('person')],
            'employee' => ['@id' => static::id('person')],
            'address' => ['@type' => 'PostalAddress', 'addressRegion' => 'Pangasinan', 'addressCountry' => 'PH'],
            'geo' => ['@type' => 'GeoCoordinates', 'latitude' => config('profile.location.latitude'), 'longitude' => config('profile.location.longitude')],
            'areaServed' => [...array_map(fn (string $country) => ['@type' => 'Country', 'name' => $country], config('profile.areas_served')), ['@type' => 'Place', 'name' => 'Worldwide']],
            'knowsAbout' => array_slice(config('profile.knows_about'), 0, 10),
            'slogan' => config('profile.promise'),
            'sameAs' => array_values(config('profile.social')),
            'hasOfferCatalog' => [
                '@type' => 'OfferCatalog',
                'name' => 'AI services',
                'itemListElement' => Content::services()->map(fn (Service $service) => [
                    '@type' => 'Offer',
                    'itemOffered' => ['@type' => 'Service', '@id' => $service->url().'#service', 'name' => $service->title, 'url' => $service->url()],
                ])->values()->all(),
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function place(): array
    {
        return [
            '@type' => 'Place',
            'name' => 'Pangasinan, Philippines',
            'address' => ['@type' => 'PostalAddress', 'addressRegion' => 'Pangasinan', 'addressCountry' => 'PH'],
            'geo' => ['@type' => 'GeoCoordinates', 'latitude' => config('profile.location.latitude'), 'longitude' => config('profile.location.longitude')],
        ];
    }

    /**
     * @param  array<string, mixed>  $extra
     * @return array<string, mixed>
     */
    public static function page(string $type, string $name, string $description, string $url, array $extra = []): array
    {
        return array_merge([
            '@type' => $type,
            '@id' => $url.'#webpage',
            'url' => $url,
            'name' => $name,
            'description' => $description,
            'inLanguage' => 'en-PH',
            'isPartOf' => ['@id' => static::id('website')],
            'about' => ['@id' => static::id('person')],
            'primaryImageOfPage' => ['@id' => static::id('portrait')],
            'dateModified' => config('profile.content_updated_at'),
        ], $type === 'ProfilePage' ? ['mainEntity' => ['@id' => static::id('person')]] : [], $extra);
    }

    /**
     * @param  array<int, array{0: string, 1: string}>  $items  Pairs of [name, url].
     * @return array<string, mixed>
     */
    public static function breadcrumbs(array $items): array
    {
        $all = array_merge([['Home', url('/')]], $items);

        return [
            '@type' => 'BreadcrumbList',
            '@id' => end($all)[1].'#breadcrumb',
            'itemListElement' => array_map(fn (array $item, int $index) => [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $item[0],
                'item' => $item[1],
            ], $all, array_keys($all)),
        ];
    }

    /**
     * @param  iterable<int, array{q: string, a: string}|object>  $faqs
     * @return array<string, mixed>
     */
    public static function faqPage(iterable $faqs, string $url): array
    {
        $questions = [];

        foreach ($faqs as $faq) {
            $question = is_array($faq) ? $faq['q'] : $faq->question;
            $answer = is_array($faq) ? $faq['a'] : $faq->answer;

            $questions[] = [
                '@type' => 'Question',
                'name' => $question,
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $answer],
            ];
        }

        return [
            '@type' => 'FAQPage',
            '@id' => $url.'#faq',
            'url' => $url,
            'mainEntity' => $questions,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function service(Service $service): array
    {
        return [
            '@type' => 'Service',
            '@id' => $service->url().'#service',
            'name' => $service->title,
            'serviceType' => $service->title,
            'description' => $service->summary,
            'url' => $service->url(),
            'provider' => ['@id' => static::id('person')],
            'brand' => ['@id' => static::id('business')],
            'areaServed' => array_map(fn (string $country) => ['@type' => 'Country', 'name' => $country], config('profile.areas_served')),
            'audience' => ['@type' => 'BusinessAudience', 'audienceType' => 'Businesses in the Philippines and Southeast Asia'],
            'hasOfferCatalog' => [
                '@type' => 'OfferCatalog',
                'name' => $service->title.' deliverables',
                'itemListElement' => array_map(fn (string $item) => ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => $item]], $service->deliverables ?? []),
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function article(Post $post): array
    {
        return [
            '@type' => 'BlogPosting',
            '@id' => $post->url().'#article',
            'headline' => Str::limit($post->title, 110, ''),
            'description' => $post->excerpt,
            'url' => $post->url(),
            'mainEntityOfPage' => ['@id' => $post->url().'#webpage'],
            'image' => asset('images/og-john-tugare.jpg'),
            'datePublished' => optional($post->published_at)->toIso8601String(),
            'dateModified' => optional($post->updated_at ?? $post->published_at)->toIso8601String(),
            'author' => ['@id' => static::id('person')],
            'publisher' => ['@id' => static::id('person')],
            'keywords' => implode(', ', $post->tags ?? []),
            'wordCount' => str_word_count(strip_tags((string) $post->body)),
            'inLanguage' => 'en-PH',
            'isPartOf' => ['@id' => static::id('website')],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function project(Project $project): array
    {
        return [
            '@type' => 'CreativeWork',
            '@id' => $project->url().'#work',
            'name' => $project->title,
            'description' => $project->summary,
            'url' => $project->url(),
            'genre' => $project->category,
            'creator' => ['@id' => static::id('person')],
            'keywords' => implode(', ', $project->stack ?? []),
        ];
    }

    /**
     * @param  array<int, array{name: string, url: string}>  $items
     * @return array<string, mixed>
     */
    public static function itemList(string $name, array $items, string $url): array
    {
        return [
            '@type' => 'ItemList',
            '@id' => $url.'#list',
            'name' => $name,
            'itemListElement' => array_map(fn (array $item, int $index) => [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $item['name'],
                'url' => $item['url'],
            ], $items, array_keys($items)),
        ];
    }

    /**
     * Serialise a set of nodes as a JSON-LD graph that is safe to inline in HTML.
     *
     * @param  array<int, array<string, mixed>>  $nodes
     */
    public static function render(array $nodes): string
    {
        return json_encode(
            ['@context' => 'https://schema.org', '@graph' => array_values(array_filter($nodes))],
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP,
        );
    }
}
